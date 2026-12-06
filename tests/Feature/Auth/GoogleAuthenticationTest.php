<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Tests\TestCase;

class GoogleAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_can_register_a_verified_user_without_a_password(): void
    {
        Socialite::fake('google', $this->googleUser());

        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'google@example.com',
            'google_id' => 'google-123',
            'avatar' => 'https://example.com/avatar.jpg',
            'role' => 'user',
            'password' => null,
        ]);
        $this->assertNotNull(User::query()->where('email', 'google@example.com')->firstOrFail()->email_verified_at);
    }

    public function test_google_login_links_an_existing_account_by_verified_email(): void
    {
        $user = User::factory()->create([
            'email' => 'google@example.com',
            'avatar' => null,
            'role' => 'admin',
        ]);
        Socialite::fake('google', $this->googleUser());

        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'google_id' => 'google-123',
            'avatar' => 'https://example.com/avatar.jpg',
        ]);
    }

    public function test_google_login_cancellation_returns_a_friendly_error_to_login(): void
    {
        $this->get(route('auth.google.callback', ['error' => 'access_denied']))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error', 'Login Google dibatalkan. Silakan coba lagi jika Anda ingin melanjutkan.');

        $this->assertGuest();
    }

    public function test_unverified_google_email_cannot_create_or_link_an_account(): void
    {
        Socialite::fake('google', $this->googleUser()->setRaw([
            'id' => 'google-123',
            'verified_email' => false,
        ]));

        $this->get(route('auth.google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error', 'Google tidak memberikan email terverifikasi. Gunakan metode login lain.');

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_login_and_registration_pages_show_google_authentication_buttons(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk dengan Google');

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Daftar dengan Google');
    }

    private function googleUser(): GoogleUser
    {
        return GoogleUser::fake([
            'id' => 'google-123',
            'name' => 'Google User',
            'email' => 'google@example.com',
            'avatar' => 'https://example.com/avatar.jpg',
            'verified_email' => true,
        ]);
    }
}
