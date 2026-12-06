<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\CreatesTestData;
use Tests\TestCase;

class FavoriteApiTest extends TestCase
{
    use CreatesTestData;
    use RefreshDatabase;

    public function test_favorites_require_login(): void
    {
        $this->getJson('/api/v1/favorites')->assertStatus(401);
    }

    public function test_user_can_add_and_list_favorites(): void
    {
        $user = $this->makeUser();
        $place = $this->makePlace(['name' => 'Kopi Senja']);
        Sanctum::actingAs($user);

        $this->postJson("/api/v1/favorites/{$place->slug}")->assertCreated();

        $this->getJson('/api/v1/favorites')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Kopi Senja'])
            ->assertJsonPath('meta.total', 1);
    }

    public function test_adding_the_same_favorite_twice_is_idempotent(): void
    {
        $user = $this->makeUser();
        $place = $this->makePlace();
        Sanctum::actingAs($user);

        $this->postJson("/api/v1/favorites/{$place->slug}")->assertCreated();
        $this->postJson("/api/v1/favorites/{$place->slug}")->assertOk();

        $this->assertDatabaseCount('favorites', 1);
    }

    public function test_user_can_remove_favorite(): void
    {
        $user = $this->makeUser();
        $place = $this->makePlace();
        Sanctum::actingAs($user);

        $this->postJson("/api/v1/favorites/{$place->slug}")->assertCreated();
        $this->deleteJson("/api/v1/favorites/{$place->slug}")->assertOk();

        $this->assertDatabaseCount('favorites', 0);
    }
}
