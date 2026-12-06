<?php

namespace App\Services;

use App\Exceptions\ReviewAlreadyExistsException;
use App\Models\ModerationLog;
use App\Models\Place;
use App\Models\Review;
use App\Models\ReviewPoint;
use App\Models\RatingAspect;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ReviewService
{
    public function __construct(private readonly RatingService $ratingService)
    {
    }

    /**
     * Buat review baru (atomik: review + ratings + points + cache rating).
     *
     * @param  array{ratings: array<string,int>, comment?: string|null, pros?: array<int,string>, cons?: array<int,string>}  $data
     */
    public function create(User $user, Place $place, array $data): Review
    {
        return DB::transaction(function () use ($user, $place, $data) {
            $existing = Review::withTrashed()
                ->where('user_id', $user->id)
                ->where('place_id', $place->id)
                ->first();

            if ($existing && $existing->deleted_at === null) {
                throw new ReviewAlreadyExistsException();
            }

            if ($existing) {
                // Review lama yang dihapus pengguna dipulihkan, bukan diduplikasi
                // (unique(user_id, place_id) tetap berlaku).
                $existing->restore();
                $existing->update([
                    'comment' => $data['comment'] ?? null,
                    'visit_time' => $data['visit_time'] ?? null,
                    'would_return' => $data['would_return'] ?? null,
                    'status' => Review::STATUS_ACTIVE,
                    'moderated_by' => null,
                    'moderation_reason' => null,
                    'moderated_at' => null,
                ]);
                $review = $existing;
                $review->ratings()->delete();
                $review->points()->delete();
            } else {
                $review = Review::create([
                    'user_id' => $user->id,
                    'place_id' => $place->id,
                    'comment' => $data['comment'] ?? null,
                    'visit_time' => $data['visit_time'] ?? null,
                    'would_return' => $data['would_return'] ?? null,
                    'status' => Review::STATUS_ACTIVE,
                ]);
            }

            $this->applyPhoto($review, $data['photo'] ?? null);

            $this->syncRatings($review, $data['ratings']);
            $this->syncPoints($review, $data['pros'] ?? [], $data['cons'] ?? []);

            $this->ratingService->refreshPlace($place);

            return $review->fresh(['ratings.aspect', 'points', 'user']);
        });
    }

    /**
     * @param  array{ratings: array<string,int>, comment?: string|null, pros?: array<int,string>, cons?: array<int,string>}  $data
     */
    public function update(Review $review, array $data): Review
    {
        return DB::transaction(function () use ($review, $data) {
            $fields = ['comment' => $data['comment'] ?? null];

            // Klien lama tidak mengirim field ini: jangan menimpa nilai tersimpan.
            if (array_key_exists('visit_time', $data)) {
                $fields['visit_time'] = $data['visit_time'];
            }
            if (array_key_exists('would_return', $data)) {
                $fields['would_return'] = $data['would_return'];
            }

            $review->update($fields);

            $this->applyPhoto($review, $data['photo'] ?? null);

            $review->ratings()->delete();
            $review->points()->delete();

            $this->syncRatings($review, $data['ratings']);
            $this->syncPoints($review, $data['pros'] ?? [], $data['cons'] ?? []);

            $this->ratingService->refreshPlace($review->place);

            return $review->fresh(['ratings.aspect', 'points', 'user']);
        });
    }

    public function delete(Review $review): void
    {
        DB::transaction(function () use ($review) {
            $place = $review->place;
            $review->delete(); // soft delete; data tetap ada untuk audit
            $this->ratingService->refreshPlace($place);
        });
    }

    /**
     * Aksi moderasi admin: hide / restore / delete.
     */
    public function moderate(Review $review, User $admin, string $action, ?string $reason = null): Review
    {
        return DB::transaction(function () use ($review, $admin, $action, $reason) {
            $place = $review->place;

            switch ($action) {
                case 'hide':
                    $review->update([
                        'status' => Review::STATUS_HIDDEN,
                        'moderated_by' => $admin->id,
                        'moderation_reason' => $reason,
                        'moderated_at' => now(),
                    ]);
                    break;
                case 'restore':
                    $review->update([
                        'status' => Review::STATUS_ACTIVE,
                        'moderated_by' => $admin->id,
                        'moderation_reason' => $reason,
                        'moderated_at' => now(),
                    ]);
                    break;
                case 'delete':
                    $review->update([
                        'moderated_by' => $admin->id,
                        'moderation_reason' => $reason,
                        'moderated_at' => now(),
                    ]);
                    $review->delete();
                    break;
                default:
                    throw new \InvalidArgumentException("Aksi moderasi tidak dikenal: {$action}");
            }

            ModerationLog::create([
                'admin_id' => $admin->id,
                'review_id' => $review->id,
                'action' => $action,
                'reason' => $reason,
            ]);

            $this->ratingService->refreshPlace($place);

            return $review->fresh();
        });
    }

    /**
     * Simpan foto review (validasi maks 1 MB ada di StoreReviewRequest).
     * File lama dihapus hanya setelah file baru berhasil disimpan.
     */
    private function applyPhoto(Review $review, mixed $photo): void
    {
        if (! $photo instanceof UploadedFile) {
            return;
        }

        $oldPath = $review->photo_path;
        $path = $photo->store('reviews', 'public');

        $review->update([
            'photo_path' => $path,
            'photo_size' => $photo->getSize(),
        ]);

        if ($oldPath && $oldPath !== $path) {
            Storage::disk('public')->delete($oldPath);
        }
    }

    /**
     * Hapus foto review dari disk (dipakai admin/test). Review tetap ada.
     */
    public function removePhoto(Review $review): void
    {
        if ($review->photo_path) {
            Storage::disk('public')->delete($review->photo_path);
        }

        $review->update(['photo_path' => null, 'photo_size' => null]);
    }

    /**
     * @param  array<string,int>  $ratings  key aspek => skor
     */
    private function syncRatings(Review $review, array $ratings): void
    {
        // Hanya aspek aktif yang dikenal yang disimpan.
        $aspectIds = RatingAspect::query()
            ->active()
            ->whereIn('key', array_keys($ratings))
            ->pluck('id', 'key');

        $rows = [];
        foreach ($ratings as $key => $score) {
            if (! isset($aspectIds[$key])) {
                continue;
            }
            $rows[] = [
                'review_id' => $review->id,
                'rating_aspect_id' => $aspectIds[$key],
                'score' => (int) $score,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if ($rows === []) {
            throw new \InvalidArgumentException('Review harus memiliki minimal satu aspek rating yang valid.');
        }

        DB::table('review_ratings')->insert($rows);
    }

    /**
     * @param  array<int,string>  $pros
     * @param  array<int,string>  $cons
     */
    private function syncPoints(Review $review, array $pros, array $cons): void
    {
        $rows = [];
        foreach ($pros as $content) {
            $content = trim((string) $content);
            if ($content !== '') {
                $rows[] = ['review_id' => $review->id, 'type' => ReviewPoint::TYPE_PRO, 'content' => $content, 'created_at' => now(), 'updated_at' => now()];
            }
        }
        foreach ($cons as $content) {
            $content = trim((string) $content);
            if ($content !== '') {
                $rows[] = ['review_id' => $review->id, 'type' => ReviewPoint::TYPE_CON, 'content' => $content, 'created_at' => now(), 'updated_at' => now()];
            }
        }

        if ($rows !== []) {
            DB::table('review_points')->insert($rows);
        }
    }
}
