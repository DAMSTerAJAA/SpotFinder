<?php

namespace Tests\Feature;

use App\Models\Favorite;
use App\Models\Place;
use App\Models\Review;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\CreatesTestData;
use Tests\TestCase;

/**
 * Memastikan constraint penting benar-benar ditegakkan database,
 * bukan hanya oleh validasi aplikasi (AGENTS.md §7).
 */
class ConstraintTest extends TestCase
{
    use CreatesTestData;
    use RefreshDatabase;

    public function test_email_must_be_unique(): void
    {
        $this->makeUser(['email' => 'sama@example.test']);

        $this->expectException(QueryException::class);
        $this->makeUser(['email' => 'sama@example.test']);
    }

    public function test_place_slug_must_be_unique(): void
    {
        $this->makePlace(['slug' => 'kopi-senja']);

        $this->expectException(QueryException::class);
        $this->makePlace(['slug' => 'kopi-senja']);
    }

    public function test_review_per_user_per_place_must_be_unique(): void
    {
        $user = $this->makeUser();
        $place = $this->makePlace();

        $this->makeReview($user, $place, ['wifi' => 5]);

        $this->expectException(QueryException::class);
        Review::create([
            'user_id' => $user->id,
            'place_id' => $place->id,
            'comment' => 'Review kedua',
            'status' => Review::STATUS_ACTIVE,
        ]);
    }

    public function test_favorite_must_be_unique(): void
    {
        $user = $this->makeUser();
        $place = $this->makePlace();

        Favorite::create(['user_id' => $user->id, 'place_id' => $place->id]);

        $this->expectException(QueryException::class);
        Favorite::create(['user_id' => $user->id, 'place_id' => $place->id]);
    }

    public function test_database_rejects_rating_score_above_five(): void
    {
        $user = $this->makeUser();
        $place = $this->makePlace();
        $review = $this->makeReview($user, $place, ['wifi' => 5]);
        $aspectId = DB::table('rating_aspects')->where('key', 'price')->value('id');

        $this->expectException(QueryException::class);
        DB::table('review_ratings')->insert([
            'review_id' => $review->id,
            'rating_aspect_id' => $aspectId,
            'score' => 9,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_database_rejects_rating_score_below_one(): void
    {
        $user = $this->makeUser();
        $place = $this->makePlace();
        $review = $this->makeReview($user, $place, ['wifi' => 5]);
        $aspectId = DB::table('rating_aspects')->where('key', 'comfort')->value('id');

        $this->expectException(QueryException::class);
        DB::table('review_ratings')->insert([
            'review_id' => $review->id,
            'rating_aspect_id' => $aspectId,
            'score' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
