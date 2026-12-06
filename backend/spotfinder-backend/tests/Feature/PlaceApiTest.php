<?php

namespace Tests\Feature;

use App\Models\Place;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesTestData;
use Tests\TestCase;

class PlaceApiTest extends TestCase
{
    use CreatesTestData;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedAspects();
    }

    public function test_index_only_returns_active_places(): void
    {
        $this->makePlace(['name' => 'Tempat Aktif', 'slug' => 'tempat-aktif']);
        $this->makePlace(['name' => 'Tempat Nonaktif', 'slug' => 'tempat-nonaktif', 'status' => Place::STATUS_INACTIVE]);

        $response = $this->getJson('/api/v1/places');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonFragment(['name' => 'Tempat Aktif'])
            ->assertJsonMissing(['name' => 'Tempat Nonaktif']);
    }

    public function test_places_with_rating_are_sorted_before_places_without_rating(): void
    {
        $noRating = $this->makePlace(['name' => 'Tanpa Rating', 'slug' => 'tanpa-rating']);
        $rated = $this->makePlace(['name' => 'Dengan Rating', 'slug' => 'dengan-rating']);

        $this->makeReview($this->makeUser(), $rated, ['wifi' => 5]);

        $names = collect($this->getJson('/api/v1/places')->json('data'))->pluck('name')->all();

        $this->assertSame('Dengan Rating', $names[0]);
        $this->assertSame('Tanpa Rating', $names[1]);
    }

    public function test_search_matches_name_and_address(): void
    {
        $this->makePlace(['name' => 'Kopi Senja', 'slug' => 'kopi-senja']);
        $this->makePlace(['name' => 'Bakso Pak Slamet', 'slug' => 'bakso-pak-slamet']);

        $this->getJson('/api/v1/places?q=Kopi')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Kopi Senja'])
            ->assertJsonMissing(['name' => 'Bakso Pak Slamet']);

        $this->getJson('/api/v1/places?q=Slamet')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Bakso Pak Slamet']);
    }

    public function test_filter_by_category_slug(): void
    {
        $cafe = $this->makePlace(['name' => 'Cafe A']);
        $warung = $this->makePlace(['name' => 'Warung B']);

        $this->getJson('/api/v1/places?category=' . $cafe->category->slug)
            ->assertOk()
            ->assertJsonFragment(['name' => 'Cafe A'])
            ->assertJsonMissing(['name' => 'Warung B']);
    }

    public function test_filter_by_price_range(): void
    {
        $this->makePlace(['name' => 'Murah', 'price_min' => 5000, 'price_max' => 15000]);
        $this->makePlace(['name' => 'Mahal', 'price_min' => 50000, 'price_max' => 90000]);

        $this->getJson('/api/v1/places?price_max=20000')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Murah'])
            ->assertJsonMissing(['name' => 'Mahal']);
    }

    public function test_filter_by_facility_only_matches_available_status(): void
    {
        $this->makePlace(['name' => 'Ada WiFi'], ['WiFi' => 'available']);
        $this->makePlace(['name' => 'WiFi Tidak Ada'], ['WiFi' => 'unavailable']);
        $this->makePlace(['name' => 'WiFi Belum Tahu'], ['WiFi' => 'unknown']);

        $response = $this->getJson('/api/v1/places?facilities[]=wifi');

        $response->assertOk()
            ->assertJsonFragment(['name' => 'Ada WiFi'])
            ->assertJsonMissing(['name' => 'WiFi Tidak Ada'])
            ->assertJsonMissing(['name' => 'WiFi Belum Tahu']);
    }

    public function test_empty_result_returns_empty_data_array(): void
    {
        $this->makePlace(['name' => 'Kopi Senja']);

        $this->getJson('/api/v1/places?q=tidak-ada-yang-cocok')
            ->assertOk()
            ->assertJsonPath('data', [])
            ->assertJsonPath('meta.total', 0);
    }

    public function test_detail_returns_aspect_scores_and_facility_status(): void
    {
        $place = $this->makePlace(['name' => 'Kopi Senja', 'slug' => 'kopi-senja'], [
            'WiFi' => 'available',
            'Toilet' => 'unknown',
        ]);

        $this->makeReview($this->makeUser(), $place, ['wifi' => 5, 'price' => 4]);

        $response = $this->getJson('/api/v1/places/kopi-senja');

        $response->assertOk()
            ->assertJsonPath('data.name', 'Kopi Senja')
            ->assertJsonPath('data.rating_average', 4.5)
            ->assertJsonPath('data.reviews_count', 1);

        $aspects = collect($response->json('data.aspect_scores'))->keyBy('key');
        $this->assertEquals(5.0, $aspects['wifi']['score']);
        $this->assertEquals(4.0, $aspects['price']['score']);
        // Aspek yang belum dinilai harus null, bukan 0.
        $this->assertNull($aspects['cleanliness']['score']);

        $facilities = collect($response->json('data.facilities'))->keyBy('key');
        $this->assertSame('available', $facilities['wifi']['status']);
        $this->assertSame('unknown', $facilities['toilet']['status']);
    }

    public function test_detail_reports_favorite_state_for_authenticated_user(): void
    {
        $user = $this->makeUser();
        $place = $this->makePlace(['slug' => 'kopi-senja']);

        \App\Models\Favorite::create(['user_id' => $user->id, 'place_id' => $place->id]);

        $this->assertFalse($this->getJson('/api/v1/places/kopi-senja')->json('data.is_favorite'));

        \Laravel\Sanctum\Sanctum::actingAs($user);

        $this->getJson('/api/v1/places/kopi-senja')
            ->assertOk()
            ->assertJsonPath('data.is_favorite', true);
    }

    public function test_inactive_place_detail_is_not_found(): void
    {
        $this->makePlace(['slug' => 'tempat-nonaktif', 'status' => Place::STATUS_INACTIVE]);

        $this->getJson('/api/v1/places/tempat-nonaktif')->assertStatus(404);
    }
}
