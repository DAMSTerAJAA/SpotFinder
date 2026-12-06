<?php

namespace Tests\Feature;

use App\Models\Place;
use App\Models\Report;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesTestData;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use CreatesTestData;
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_normal_user_cannot_access_admin_dashboard(): void
    {
        $this->actingAs($this->makeUser())->get('/admin')->assertForbidden();
    }

    public function test_admin_can_login_through_web_form(): void
    {
        $admin = $this->makeAdmin(['email' => 'admin@example.test', 'password' => 'password123']);

        $this->post('/admin/login', [
            'email' => 'admin@example.test',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_non_admin_cannot_login_through_admin_form(): void
    {
        $user = $this->makeUser(['email' => 'user@example.test', 'password' => 'password123']);

        $this->from('/admin/login')->post('/admin/login', [
            'email' => 'user@example.test',
            'password' => 'password123',
        ])->assertRedirect('/admin/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_create_place(): void
    {
        $this->seedAspects();
        $admin = $this->makeAdmin();
        $category = \App\Models\Category::create(['name' => 'Cafe', 'slug' => 'cafe']);

        $this->actingAs($admin)->post('/admin/places', [
            'name' => 'Kopi Baru',
            'category_id' => $category->id,
            'address' => 'Jl. Kampus No. 99',
            'area' => 'Sekitar Kampus',
            'price_min' => 10000,
            'price_max' => 5000, // tidak valid: max < min
            'status' => 'active',
        ])->assertSessionHasErrors('price_max');

        $this->actingAs($admin)->post('/admin/places', [
            'name' => 'Kopi Baru',
            'category_id' => $category->id,
            'address' => 'Jl. Kampus No. 99',
            'area' => 'Sekitar Kampus',
            'price_min' => 10000,
            'price_max' => 50000,
            'status' => 'active',
            'facilities' => [],
        ])->assertRedirect(route('admin.places.index'));

        $this->assertDatabaseHas('places', ['name' => 'Kopi Baru', 'slug' => 'kopi-baru', 'status' => 'active']);
    }

    public function test_admin_can_deactivate_place(): void
    {
        $admin = $this->makeAdmin();
        $place = $this->makePlace();

        $this->actingAs($admin)
            ->patch("/admin/places/{$place->slug}/deactivate")
            ->assertRedirect(route('admin.places.index'));

        $this->assertSame(Place::STATUS_INACTIVE, $place->fresh()->status);
    }

    public function test_admin_can_hide_review_and_rating_is_excluded(): void
    {
        $admin = $this->makeAdmin();
        $place = $this->makePlace();
        $review = $this->makeReview($this->makeUser(), $place, ['wifi' => 5]);

        $this->actingAs($admin)
            ->patch("/admin/reviews/{$review->id}/moderate", [
                'action' => 'hide',
                'reason' => 'Mengandung spam promosi.',
            ])->assertRedirect(route('admin.reviews.index'));

        $this->assertSame(Review::STATUS_HIDDEN, $review->fresh()->status);
        $this->assertNull($place->fresh()->rating_average);
        $this->assertDatabaseHas('moderation_logs', [
            'review_id' => $review->id,
            'admin_id' => $admin->id,
            'action' => 'hide',
        ]);
    }

    public function test_moderation_requires_reason(): void
    {
        $admin = $this->makeAdmin();
        $review = $this->makeReview($this->makeUser(), $this->makePlace(), ['wifi' => 5]);

        $this->actingAs($admin)
            ->patch("/admin/reviews/{$review->id}/moderate", ['action' => 'hide'])
            ->assertSessionHasErrors('reason');

        $this->assertSame(Review::STATUS_ACTIVE, $review->fresh()->status);
    }

    public function test_admin_can_handle_report(): void
    {
        $admin = $this->makeAdmin();
        $review = $this->makeReview($this->makeUser(), $this->makePlace(), ['wifi' => 5]);
        $report = Report::create([
            'review_id' => $review->id,
            'reporter_id' => $this->makeUser()->id,
            'reason' => 'spam',
            'status' => Report::STATUS_OPEN,
        ]);

        $this->actingAs($admin)
            ->patch("/admin/reports/{$report->id}", ['status' => 'reviewed'])
            ->assertRedirect(route('admin.reports.index'));

        $report->refresh();
        $this->assertSame('reviewed', $report->status);
        $this->assertSame($admin->id, $report->handled_by);
    }

    public function test_admin_can_block_user_and_tokens_are_revoked(): void
    {
        $admin = $this->makeAdmin();
        $user = $this->makeUser();
        $user->createToken('android');

        $this->actingAs($admin)
            ->patch("/admin/users/{$user->id}/block")
            ->assertRedirect(route('admin.users.index'));

        $this->assertTrue($user->fresh()->isBlocked());
        $this->assertSame(0, $user->tokens()->count());
    }

    public function test_admin_cannot_block_themselves(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->patch("/admin/users/{$admin->id}/block")
            ->assertSessionHasErrors('user');

        $this->assertFalse($admin->fresh()->isBlocked());
    }
}
