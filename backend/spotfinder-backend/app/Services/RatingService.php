<?php

namespace App\Services;

use App\Models\Place;
use App\Models\Review;
use App\Models\ReviewRating;
use Illuminate\Support\Facades\DB;

/**
 * Perhitungan rating sesuai AGENTS.md §4:
 *  1. mean aspek di dalam satu review,
 *  2. mean dari mean review untuk rating keseluruhan,
 *  3. mean per aspek hanya dari review yang menilai aspek tersebut.
 * Hanya review berstatus aktif dan tidak terhapus yang dihitung.
 */
class RatingService
{
    /**
     * Hitung ulang cache rating sebuah tempat lalu simpan ke kolom places.*.
     */
    public function refreshPlace(Place $place): void
    {
        $place->forceFill([
            'rating_average' => $this->overallForPlace($place->id),
            'reviews_count' => $this->activeReviewCount($place->id),
            'rating_updated_at' => now(),
        ])->saveQuietly();
    }

    public function activeReviewCount(int $placeId): int
    {
        return Review::query()
            ->where('place_id', $placeId)
            ->active()
            ->count();
    }

    /**
     * Rata-rata dari rata-rata tiap review (bukan rata-rata seluruh skor mentah).
     */
    public function overallForPlace(int $placeId): ?float
    {
        $means = $this->reviewMeans($placeId);

        if ($means->isEmpty()) {
            return null;
        }

        return round((float) $means->avg(), 2);
    }

    /**
     * @return \Illuminate\Support\Collection<int, float>
     */
    public function reviewMeans(int $placeId)
    {
        return ReviewRating::query()
            ->join('reviews', 'reviews.id', '=', 'review_ratings.review_id')
            ->where('reviews.place_id', $placeId)
            ->where('reviews.status', Review::STATUS_ACTIVE)
            ->whereNull('reviews.deleted_at')
            ->groupBy('review_ratings.review_id')
            ->select(DB::raw('AVG(review_ratings.score) as mean'))
            ->pluck('mean');
    }

    /**
     * Skor per aspek. Aspek tanpa penilaian tetap dikembalikan dengan score null,
     * agar UI bisa menampilkan "belum cukup penilaian" (bukan 0).
     *
     * @return array<int, array{key: string, name: string, score: float|null, ratings_count: int}>
     */
    public function aspectScores(int $placeId): array
    {
        $rows = DB::table('rating_aspects')
            ->leftJoin('review_ratings', 'review_ratings.rating_aspect_id', '=', 'rating_aspects.id')
            ->leftJoin('reviews', function ($join) {
                $join->on('reviews.id', '=', 'review_ratings.review_id')
                    ->where('reviews.status', '=', Review::STATUS_ACTIVE)
                    ->whereNull('reviews.deleted_at');
            })
            ->where('rating_aspects.is_active', true)
            ->where(function ($query) use ($placeId) {
                $query->where('reviews.place_id', $placeId)
                    ->orWhereNull('review_ratings.id');
            })
            ->groupBy('rating_aspects.id', 'rating_aspects.key', 'rating_aspects.name', 'rating_aspects.sort_order')
            ->orderBy('rating_aspects.sort_order')
            ->select([
                'rating_aspects.key',
                'rating_aspects.name',
                DB::raw('AVG(review_ratings.score) as score'),
                DB::raw('COUNT(review_ratings.id) as ratings_count'),
            ])
            ->get();

        return $rows->map(fn ($row) => [
            'key' => $row->key,
            'name' => $row->name,
            'score' => $row->score === null ? null : round((float) $row->score, 2),
            'ratings_count' => (int) $row->ratings_count,
        ])->all();
    }

    /**
     * Hitung ulang seluruh tempat (dipakai seeder & command perbaikan).
     */
    public function refreshAll(): int
    {
        $count = 0;
        Place::query()->chunkById(100, function ($places) use (&$count) {
            foreach ($places as $place) {
                $this->refreshPlace($place);
                $count++;
            }
        });

        return $count;
    }
}
