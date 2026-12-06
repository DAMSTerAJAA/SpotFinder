<?php

namespace Tests\Feature;

use App\Models\Place;
use App\Models\Review;
use App\Services\RatingService;
use App\Services\ReviewService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesTestData;
use Tests\TestCase;

class RatingCalculationTest extends TestCase
{
    use CreatesTestData;
    use RefreshDatabase;

    public function test_overall_rating_is_mean_of_review_means_not_mean_of_all_scores(): void
    {
        $place = $this->makePlace();

        // Review 1: 6 aspek, semua 5 -> mean 5.0
        $this->makeReview($this->makeUser(), $place, [
            'price' => 5, 'wifi' => 5, 'facility' => 5,
            'comfort' => 5, 'cleanliness' => 5, 'atmosphere' => 5,
        ]);

        // Review 2: 1 aspek = 1 -> mean 1.0
        $this->makeReview($this->makeUser(), $place, ['wifi' => 1]);

        // Mean of means = (5.0 + 1.0) / 2 = 3.0
        // (mean seluruh skor mentah akan menghasilkan 31/7 = 4.43)
        $this->assertSame(3.0, $this->ratingService()->overallForPlace($place->id));
        $this->assertSame(3.0, $place->fresh()->rating_average);
        $this->assertSame(2, $place->fresh()->reviews_count);
    }

    public function test_aspect_average_only_uses_reviews_that_rated_that_aspect(): void
    {
        $place = $this->makePlace();

        $this->makeReview($this->makeUser(), $place, ['wifi' => 5]);
        $this->makeReview($this->makeUser(), $place, ['wifi' => 4]);
        $this->makeReview($this->makeUser(), $place, ['price' => 2]);

        $aspects = collect($this->ratingService()->aspectScores($place->id))->keyBy('key');

        $this->assertEquals(4.5, $aspects['wifi']['score']);
        $this->assertSame(2, $aspects['wifi']['ratings_count']);
        $this->assertEquals(2.0, $aspects['price']['score']);
        $this->assertNull($aspects['cleanliness']['score']);
        $this->assertSame(0, $aspects['cleanliness']['ratings_count']);
    }

    public function test_place_without_review_has_null_rating_and_zero_count(): void
    {
        $place = $this->makePlace();

        $this->assertNull($this->ratingService()->overallForPlace($place->id));
        $this->assertNull($place->fresh()->rating_average);
        $this->assertSame(0, $place->fresh()->reviews_count);
    }

    public function test_hidden_review_is_excluded_from_rating(): void
    {
        $place = $this->makePlace();
        $userA = $this->makeUser();
        $userB = $this->makeUser();

        $reviewA = $this->makeReview($userA, $place, ['wifi' => 5]);
        $this->makeReview($userB, $place, ['wifi' => 3]);

        $this->assertSame(4.0, $place->fresh()->rating_average);

        // Sembunyikan review A melalui service (seperti aksi admin).
        app(ReviewService::class)->moderate($reviewA, $this->makeAdmin(), 'hide', 'Konten tidak relevan.');

        $this->assertSame(3.0, $place->fresh()->rating_average);
        $this->assertSame(1, $place->fresh()->reviews_count);
        $this->assertSame(Review::STATUS_HIDDEN, $reviewA->fresh()->status);
    }

    public function test_restoring_review_returns_it_to_the_rating(): void
    {
        $place = $this->makePlace();
        $review = $this->makeReview($this->makeUser(), $place, ['wifi' => 5]);
        $admin = $this->makeAdmin();

        app(ReviewService::class)->moderate($review, $admin, 'hide', 'Cek dulu.');
        $this->assertNull($place->fresh()->rating_average);

        app(ReviewService::class)->moderate($review->fresh(), $admin, 'restore', 'Tidak melanggar.');
        $this->assertSame(5.0, $place->fresh()->rating_average);
    }

    public function test_deleted_review_is_excluded_from_rating(): void
    {
        $place = $this->makePlace();
        $review = $this->makeReview($this->makeUser(), $place, ['wifi' => 4]);

        app(ReviewService::class)->delete($review);

        $this->assertNull($place->fresh()->rating_average);
        $this->assertSame(0, $place->fresh()->reviews_count);
        $this->assertSoftDeleted('reviews', ['id' => $review->id]);
    }
}
