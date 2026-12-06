<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class SocialiteController extends Controller
{
    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        if ($request->query('error')) {
            return $this->loginError('Login Google dibatalkan. Silakan coba lagi jika Anda ingin melanjutkan.');
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException) {
            return $this->loginError('Sesi login Google berakhir. Silakan coba lagi.');
        }

        $email = $googleUser->getEmail();
        $googleId = $googleUser->getId();

        if (
            ! $email
            || ! $googleId
            || ($googleUser->getRaw()['verified_email'] ?? false) !== true
        ) {
            return $this->loginError('Google tidak memberikan email terverifikasi. Gunakan metode login lain.');
        }

        $user = User::query()->where('google_id', $googleId)->first();

        if (! $user) {
            $user = User::query()->where('email', $email)->first();

            if ($user && $user->google_id && $user->google_id !== $googleId) {
                return $this->loginError('Email ini sudah terhubung ke akun Google lain.');
            }

            if (! $user) {
                $user = new User([
                    'name' => $googleUser->getName() ?: $email,
                    'email' => $email,
                    'google_id' => $googleId,
                    'avatar' => $googleUser->getAvatar(),
                    'password' => null,
                    'role' => 'user',
                ]);
                $user->email_verified_at = now();
                $user->save();
            } else {
                $user->google_id = $googleId;
                $user->avatar = $user->avatar ?: $googleUser->getAvatar();
                $user->email_verified_at = $user->email_verified_at ?: now();
                $user->save();
            }
        } else {
            $user->avatar = $user->avatar ?: $googleUser->getAvatar();
            $user->email_verified_at = $user->email_verified_at ?: now();
            $user->save();
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'dashboard');
    }

    private function loginError(string $message): RedirectResponse
    {
        return redirect()->route('login')->with('error', $message);
    }
}
