<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receives_token(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Pengguna Baru',
            'email' => 'baru@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'device_name' => 'pixel',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['user' => ['id', 'name', 'email'], 'token']]);

        $this->assertDatabaseHas('users', ['email' => 'baru@example.test', 'role' => 'user']);
        // Password tidak boleh tersimpan sebagai teks biasa.
        $this->assertNotSame('password123', User::firstWhere('email', 'baru@example.test')->password);
    }

    public function test_duplicate_email_is_rejected(): void
    {
        User::factory()->create(['email' => 'sama@example.test']);

        $this->postJson('/api/v1/auth/register', [
            'name' => 'Lain',
            'email' => 'sama@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertStatus(422)->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['email']]);
    }

    public function test_login_with_wrong_password_fails(): void
    {
        User::factory()->create(['email' => 'user@example.test']);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'user@example.test',
            'password' => 'salah-total',
        ])->assertStatus(401)->assertJsonPath('success', false);
    }

    public function test_login_success_returns_token(): void
    {
        User::factory()->create(['email' => 'user@example.test', 'password' => 'password123']);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'user@example.test',
            'password' => 'password123',
            'device_name' => 'pixel',
        ])->assertOk()->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['token', 'user']]);
    }

    public function test_blocked_user_cannot_login(): void
    {
        User::factory()->create([
            'email' => 'blokir@example.test',
            'password' => 'password123',
            'is_blocked' => true,
            'blocked_at' => now(),
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'blokir@example.test',
            'password' => 'password123',
        ])->assertStatus(403);
    }

    public function test_me_requires_authentication(): void
    {
        $this->getJson('/api/v1/auth/me')->assertStatus(401);
    }

    public function test_logout_revokes_current_token(): void
    {
        $user = User::factory()->create(['password' => 'password123']);

        $token = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password123',
            'device_name' => 'pixel',
        ])->json('data.token');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/auth/me')
            ->assertOk();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/auth/logout')
            ->assertOk();

        $this->assertSame(0, $user->tokens()->count());
    }
}
