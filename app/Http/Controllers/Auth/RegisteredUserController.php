<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterUserRequest;
use App\Mail\RegistrationOtpMail;
use App\Models\RegistrationOtp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(RegisterUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $result = DB::transaction(function () use ($validated): array {
            $challenge = RegistrationOtp::query()
                ->where('email', $validated['email'])
                ->lockForUpdate()
                ->first();

            if ($challenge && ! $challenge->verified_at && $challenge->last_sent_at->gt(now()->subSeconds(60))) {
                return ['challenge' => $challenge, 'sent' => false];
            }

            $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $attributes = [
                'name' => $validated['name'],
                'password' => Hash::make($validated['password']),
                'otp_hash' => Hash::make($otp),
                'expires_at' => now()->addMinutes(5),
                'attempts' => 0,
                'last_sent_at' => now(),
                'verified_at' => null,
            ];

            if ($challenge) {
                $challenge->fill($attributes)->save();
            } else {
                $challenge = RegistrationOtp::query()->create([
                    'email' => $validated['email'],
                    ...$attributes,
                ]);
            }

            Mail::to($challenge->email)->send(new RegistrationOtpMail($otp));

            return ['challenge' => $challenge, 'sent' => true];
        });

        $request->session()->put('pending_registration_id', $result['challenge']->id);
        $request->session()->regenerate();

        return redirect()->route('register.otp')
            ->with('status', $result['sent']
                ? 'Kode verifikasi telah dikirim ke alamat email Anda.'
                : 'Kode verifikasi sudah dikirim. Periksa email Anda atau kirim ulang setelah 60 detik.');
    }
}
