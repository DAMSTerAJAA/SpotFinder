<?php

namespace Tests\Feature;

use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\CreatesTestData;
use Tests\TestCase;

class ReviewApiTest extends TestCase
{
    use CreatesTestData;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedAspects();
    }

    public function test_guest_cannot_create_review(): void
    {
        $place = $this->makePlace();

        $this->postJson("/api/v1/places/{$place->slug}/reviews", [
            'ratings' => ['wifi' => 5],
        ])->assertStatus(401);
    }

    public function test_user_can_create_review_with_selected_aspects_only(): void
    {
        $user = $this->makeUser();
        $place = $this->makePlace();
        Sanctum::actingAs($user);

        $response = $this->postJson("/api/v1/places/{$place->slug}/reviews", [
            'ratings' => ['wifi' => 5, 'price' => 4],
            'comment' => 'WiFi kencang dan harga masuk akal.',
            'pros' => ['WiFi kencang'],
            'cons' => ['Musik agak keras'],
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.rating_average', 4.5)
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('reviews', ['user_id' => $user->id, 'place_id' => $place->id, 'status' => 'active']);
        $this->assertSame(2, Review::first()->ratings()->count());
        $this->assertSame(2, Review::first()->points()->count());
        $this->assertSame(4.5, $place->fresh()->rating_average);
    }

    public function test_review_must_have_at_least_one_aspect(): void
    {
        Sanctum::actingAs($this->makeUser());
        $place = $this->makePlace();

        $this->postJson("/api/v1/places/{$place->slug}/reviews", [
            'ratings' => [],
            'comment' => 'Komentar tanpa rating.',
        ])->assertStatus(422)->assertJsonStructure(['errors' => ['ratings']]);
    }

    public function test_score_outside_one_to_five_is_rejected(): void
    {
        Sanctum::actingAs($this->makeUser());
        $place = $this->makePlace();

        $this->postJson("/api/v1/places/{$place->slug}/reviews", [
            'ratings' => ['wifi' => 6],
        ])->assertStatus(422)->assertJsonStructure(['errors' => ['ratings.wifi']]);

        $this->postJson("/api/v1/places/{$place->slug}/reviews", [
            'ratings' => ['wifi' => 0],
        ])->assertStatus(422);
    }

    public function test_unknown_aspect_key_is_rejected(): void
    {
        Sanctum::actingAs($this->makeUser());
        $place = $this->makePlace();

        $this->postJson("/api/v1/places/{$place->slug}/reviews", [
            'ratings' => ['parking' => 4],
        ])->assertStatus(422);
    }

    public function test_user_cannot_create_two_reviews_for_same_place(): void
    {
        $user = $this->makeUser();
        $place = $this->makePlace();
        Sanctum::actingAs($user);

        $this->postJson("/api/v1/places/{$place->slug}/reviews", ['ratings' => ['wifi' => 5]])->assertCreated();
        $this->postJson("/api/v1/places/{$place->slug}/reviews", ['ratings' => ['wifi' => 4]])->assertStatus(422);

        $this->assertSame(1, Review::count());
    }

    public function test_user_can_update_own_review(): void
    {
        $user = $this->makeUser();
        $place = $this->makePlace();
        $review = $this->makeReview($user, $place, ['wifi' => 5]);
        Sanctum::actingAs($user);

        $this->putJson("/api/v1/reviews/{$review->id}", [
            'ratings' => ['wifi' => 2, 'comfort' => 3],
            'comment' => 'Ternyata WiFi sedang bermasalah saat saya datang.',
        ])->assertOk()->assertJsonPath('data.rating_average', 2.5);

        $this->assertSame(2.5, $place->fresh()->rating_average);
        $this->assertSame(2, $review->fresh()->ratings()->count());
    }

    public function test_user_cannot_update_another_users_review(): void
    {
        $owner = $this->makeUser();
        $other = $this->makeUser();
        $place = $this->makePlace();
        $review = $this->makeReview($owner, $place, ['wifi' => 5]);

        Sanctum::actingAs($other);

        $this->putJson("/api/v1/reviews/{$review->id}", ['ratings' => ['wifi' => 1]])
            ->assertStatus(403);
    }

    public function test_user_can_delete_own_review_and_rating_is_recalculated(): void
    {
        $user = $this->makeUser();
        $place = $this->makePlace();
        $review = $this->makeReview($user, $place, ['wifi' => 5]);
        Sanctum::actingAs($user);

        $this->deleteJson("/api/v1/reviews/{$review->id}")->assertOk();

        $this->assertSoftDeleted('reviews', ['id' => $review->id]);
        $this->assertNull($place->fresh()->rating_average);
    }

    public function test_hidden_review_is_not_visible_on_public_list(): void
    {
        $place = $this->makePlace();
        $author = $this->makeUser();
        $review = $this->makeReview($author, $place, ['wifi' => 5], ['comment' => 'Komentar yang akan disembunyikan.']);

        app(\App\Services\ReviewService::class)->moderate($review, $this->makeAdmin(), 'hide', 'Melanggar pedoman.');

        $this->getJson("/api/v1/places/{$place->slug}/reviews")
            ->assertOk()
            ->assertJsonMissing(['comment' => 'Komentar yang akan disembunyikan.']);
    }

    public function test_public_review_list_marks_own_review_when_token_is_sent(): void
    {
        $author = $this->makeUser();
        $place = $this->makePlace();
        $this->makeReview($author, $place, ['wifi' => 5], ['comment' => 'Review milik saya sendiri.']);

        Sanctum::actingAs($author);

        $response = $this->getJson("/api/v1/places/{$place->slug}/reviews")->assertOk();

        // Endpoint publik, tetapi dengan token pemilik harus ditandai is_mine=true
        // agar aplikasi menampilkan tombol Ubah/Hapus.
        $this->assertTrue($response->json('data.0.is_mine'));
    }

    public function test_my_reviews_endpoint_returns_only_own_reviews(): void
    {
        $user = $this->makeUser();
        $other = $this->makeUser();
        $placeA = $this->makePlace();
        $placeB = $this->makePlace();

        $this->makeReview($user, $placeA, ['wifi' => 5]);
        $this->makeReview($other, $placeB, ['wifi' => 3]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/me/reviews')->assertOk();
        $this->assertSame(1, $response->json('meta.total'));
        $this->assertSame($placeA->name, $response->json('data.0.place_name'));
    }

    public function test_user_can_attach_photo_under_one_megabyte(): void
    {
        Storage::fake('public');
        Sanctum::actingAs($this->makeUser());
        $place = $this->makePlace();

        $bytes = $this->pngBytes(300 * 1024);

        $response = $this->post("/api/v1/places/{$place->slug}/reviews", [
            'ratings' => ['wifi' => 5],
            'comment' => 'Meja luas dan colokan banyak, cocok untuk kerja.',
            'photo' => UploadedFile::fake()->createWithContent('meja.png', $bytes),
        ], ['Accept' => 'application/json']);

        $response->assertCreated();

        $review = Review::first();
        $this->assertNotNull($review->photo_path);
        $this->assertSame(strlen($bytes), $review->photo_size);
        Storage::disk('public')->assertExists($review->photo_path);
        $this->assertNotNull($response->json('data.photo_url'));
        $this->assertSame(strlen($bytes), $response->json('data.photo_size'));
    }

    public function test_photo_larger_than_one_megabyte_is_rejected(): void
    {
        Storage::fake('public');
        Sanctum::actingAs($this->makeUser());
        $place = $this->makePlace();

        $response = $this->post("/api/v1/places/{$place->slug}/reviews", [
            'ratings' => ['wifi' => 5],
            'photo' => UploadedFile::fake()->createWithContent('besar.png', $this->pngBytes(1200 * 1024)),
        ], ['Accept' => 'application/json']);

        $response->assertStatus(422)
            ->assertJsonPath('errors.photo.0', 'Ukuran foto maksimal 1 MB.');

        $this->assertDatabaseCount('reviews', 0);
        $this->assertCount(0, Storage::disk('public')->allFiles());
    }

    public function test_update_without_new_photo_keeps_existing_photo(): void
    {
        Storage::fake('public');
        $user = $this->makeUser();
        Sanctum::actingAs($user);
        $place = $this->makePlace();

        $this->post("/api/v1/places/{$place->slug}/reviews", [
            'ratings' => ['wifi' => 5],
            'photo' => UploadedFile::fake()->createWithContent('awal.png', $this->pngBytes(1024)),
        ], ['Accept' => 'application/json'])->assertCreated();

        $review = Review::first();
        $originalPath = $review->photo_path;

        $this->putJson("/api/v1/reviews/{$review->id}", [
            'ratings' => ['wifi' => 4],
            'comment' => 'Setelah dipakai lagi, koneksi sedikit menurun.',
        ])->assertOk();

        $this->assertSame($originalPath, $review->fresh()->photo_path);
        Storage::disk('public')->assertExists($originalPath);
    }

    public function test_review_stores_visit_time_and_would_return(): void
    {
        Sanctum::actingAs($this->makeUser());
        $place = $this->makePlace();

        $this->postJson("/api/v1/places/{$place->slug}/reviews", [
            'ratings' => ['wifi' => 5],
            'visit_time' => 'malam',
            'would_return' => true,
        ])->assertCreated()
            ->assertJsonPath('data.visit_time', 'malam')
            ->assertJsonPath('data.would_return', true);

        $this->assertDatabaseHas('reviews', ['visit_time' => 'malam', 'would_return' => 1]);

        // Field opsional: review tetap bisa dikirim tanpa keduanya.
        $other = $this->makePlace();
        $this->postJson("/api/v1/places/{$other->slug}/reviews", [
            'ratings' => ['wifi' => 4],
        ])->assertCreated()
            ->assertJsonPath('data.visit_time', null);
    }

    public function test_invalid_visit_time_is_rejected(): void
    {
        Sanctum::actingAs($this->makeUser());
        $place = $this->makePlace();

        $this->postJson("/api/v1/places/{$place->slug}/reviews", [
            'ratings' => ['wifi' => 5],
            'visit_time' => 'tengah malam',
        ])->assertStatus(422);

        $this->assertDatabaseCount('reviews', 0);
    }

    /** PNG 1x1 valid + padding opsional (tanpa butuh ekstensi GD). */
    private function pngBytes(int $padding = 0): string
    {
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8DwHwAFAAH/q842iQAAAABJRU5ErkJggg=='
        );

        return $padding > 0 ? $png . str_repeat("\0", $padding) : $png;
    }
}
