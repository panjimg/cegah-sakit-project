<?php

namespace Tests\Feature\Auth;

use App\Mail\RegistrationOtpMail;
use App\Models\RegistrationOtp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->get('/register')->assertOk();
    }

    public function test_registration_stores_only_hashed_secrets_and_sends_otp_without_creating_user(): void
    {
        Mail::fake();

        $response = $this->post('/register', $this->registrationData());

        $response->assertRedirect(route('register.otp'));
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);

        $challenge = RegistrationOtp::query()->where('email', 'test@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('password', $challenge->password));
        $this->assertNotSame('password', $challenge->password);
        $this->assertNotNull($challenge->otp_hash);
        $this->assertSame(0, $challenge->attempts);
        $this->assertSame(1, Mail::sent(RegistrationOtpMail::class)->count());

        $otp = $this->sentOtp();
        $this->assertMatchesRegularExpression('/^\d{6}$/', $otp);
        $this->get(route('register.otp'))
            ->assertOk()
            ->assertDontSee($otp)
            ->assertSee('DOMContentLoaded')
            ->assertSee('resend-countdown');
    }

    public function test_registration_rejects_an_existing_email(): void
    {
        Mail::fake();
        User::factory()->create(['email' => 'test@example.com']);

        $this->post('/register', $this->registrationData())
            ->assertSessionHasErrors('email');

        $this->assertSame(0, Mail::sent(RegistrationOtpMail::class)->count());
    }

    public function test_correct_otp_creates_a_verified_user_with_the_user_role_without_logging_in(): void
    {
        Mail::fake();
        $this->post('/register', $this->registrationData());
        $otp = $this->sentOtp();

        $response = $this->post(route('register.otp.verify'), ['otp' => $otp]);

        $response->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'role' => 'user',
        ]);

        $user = User::query()->where('email', 'test@example.com')->firstOrFail();
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(Hash::check('password', $user->password));

        $challenge = RegistrationOtp::query()->where('email', $user->email)->firstOrFail();
        $this->assertNotNull($challenge->verified_at);
        $this->assertNull($challenge->otp_hash);
        $this->assertNull($challenge->password);
    }

    public function test_incorrect_otp_is_rejected_and_increments_attempts(): void
    {
        Mail::fake();
        $this->post('/register', $this->registrationData());

        $this->post(route('register.otp.verify'), ['otp' => $this->wrongOtp()])
            ->assertSessionHasErrors('otp');

        $this->assertSame(1, RegistrationOtp::query()->firstOrFail()->attempts);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_expired_otp_is_rejected(): void
    {
        Mail::fake();
        $this->post('/register', $this->registrationData());
        $this->travel(6)->minutes();

        $this->post(route('register.otp.verify'), ['otp' => $this->sentOtp()])
            ->assertSessionHasErrors('otp');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_otp_cannot_be_used_more_than_five_times(): void
    {
        Mail::fake();
        $this->post('/register', $this->registrationData());

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('register.otp.verify'), ['otp' => $this->wrongOtp()])
                ->assertSessionHasErrors('otp');
        }

        $this->assertSame(5, RegistrationOtp::query()->firstOrFail()->attempts);
        $this->post(route('register.otp.verify'), ['otp' => $this->sentOtp()])
            ->assertSessionHasErrors('otp');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_resend_invalidates_the_old_code_and_resets_attempts(): void
    {
        Mail::fake();
        $this->post('/register', $this->registrationData());
        $oldOtp = $this->sentOtp();

        $this->post(route('register.otp.verify'), ['otp' => $this->wrongOtp()])
            ->assertSessionHasErrors('otp');
        $this->travel(61)->seconds();

        $this->post(route('register.otp.resend'))
            ->assertRedirect(route('register.otp'));

        $challenge = RegistrationOtp::query()->firstOrFail();
        $this->assertSame(0, $challenge->attempts);
        $this->assertFalse(Hash::check($oldOtp, $challenge->otp_hash));
        $newOtp = $this->sentOtp(1);

        $this->post(route('register.otp.verify'), ['otp' => $oldOtp])
            ->assertSessionHasErrors('otp');
        $this->post(route('register.otp.verify'), ['otp' => $newOtp])
            ->assertRedirect(route('login'));
    }

    public function test_resend_is_rejected_before_sixty_seconds(): void
    {
        Mail::fake();
        $this->post('/register', $this->registrationData());

        $this->post(route('register.otp.resend'))
            ->assertSessionHasErrors('resend');

        $this->assertSame(1, Mail::sent(RegistrationOtpMail::class)->count());
    }

    public function test_registration_cannot_be_used_to_log_in_before_verification(): void
    {
        Mail::fake();
        $this->post('/register', $this->registrationData());

        $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_verified_otp_cannot_be_reused(): void
    {
        Mail::fake();
        $this->post('/register', $this->registrationData());
        $otp = $this->sentOtp();

        $this->post(route('register.otp.verify'), ['otp' => $otp])
            ->assertRedirect(route('login'));
        $this->post(route('register.otp.verify'), ['otp' => $otp])
            ->assertRedirect(route('register'));

        $this->assertDatabaseCount('users', 1);
    }

    private function registrationData(): array
    {
        return [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ];
    }

    private function sentOtp(int $index = 0): string
    {
        return Mail::sent(RegistrationOtpMail::class)->values()[$index]->otp;
    }

    private function wrongOtp(): string
    {
        return $this->sentOtp() === '000000' ? '000001' : '000000';
    }
}
