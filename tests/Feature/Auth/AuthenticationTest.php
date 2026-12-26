<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_login_page_uses_forwarded_https_scheme_behind_vercel_proxy(): void
    {
        $response = $this->get('/login', [
            'X-Forwarded-Host' => 'bookify.test',
            'X-Forwarded-Proto' => 'https',
        ]);

        $response->assertOk()
            ->assertSee('action="https://bookify.test/login"', false)
            ->assertSee('href="https://bookify.test/build/assets/', false);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('home', absolute: false));
    }

    public function test_non_admin_role_is_not_redirected_to_admin_dashboard(): void
    {
        $user = User::factory()->create(['user_type' => 'member']);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('home', absolute: false));
    }

    public function test_admins_are_redirected_to_admin_dashboard(): void
    {
        $admin = User::factory()->create(['user_type' => 'admin']);

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
