<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\VerifyRegistrationOtpRequest;
use App\Mail\RegistrationOtpMail;
use App\Models\RegistrationOtp;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegistrationOtpController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $challenge = $this->pendingChallenge($request);

        if (! $challenge || $challenge->verified_at) {
            $request->session()->forget('pending_registration_id');

            return redirect()->route('register')
                ->with('status', 'Silakan mulai proses pendaftaran untuk menerima kode verifikasi.');
        }

        return view('auth.verify-registration-otp', [
            'email' => $challenge->email,
            'resendAvailableAt' => $challenge->last_sent_at->copy()->addSeconds(60),
        ]);
    }

    public function verify(VerifyRegistrationOtpRequest $request): RedirectResponse
    {
        $challengeId = $request->session()->get('pending_registration_id');

        if (! $challengeId) {
            return redirect()->route('register')
                ->with('status', 'Sesi verifikasi berakhir. Silakan mulai pendaftaran kembali.');
        }

        $result = DB::transaction(function () use ($challengeId, $request): array {
            $challenge = RegistrationOtp::query()->lockForUpdate()->find($challengeId);

            if (! $challenge || $challenge->verified_at) {
                return ['error' => 'invalid'];
            }

            if ($challenge->attempts >= 5) {
                return ['error' => 'limit'];
            }

            if ($challenge->expires_at->isPast() || ! $challenge->otp_hash) {
                return ['error' => 'expired'];
            }

            if (! Hash::check($request->validated('otp'), $challenge->otp_hash)) {
                $challenge->increment('attempts');

                return ['error' => $challenge->attempts >= 5 ? 'limit' : 'incorrect'];
            }

            $user = new User([
                'name' => $challenge->name,
                'email' => $challenge->email,
                'password' => $challenge->password,
                'role' => 'user',
            ]);
            $user->email_verified_at = now();
            $user->save();

            $challenge->update([
                'name' => null,
                'password' => null,
                'otp_hash' => null,
                'verified_at' => now(),
            ]);

            return ['user' => $user];
        });

        if (isset($result['error'])) {
            $messages = [
                'invalid' => 'Sesi verifikasi tidak valid. Silakan mulai pendaftaran kembali.',
                'limit' => 'Batas percobaan kode tercapai. Kirim ulang kode untuk mencoba kembali.',
                'expired' => 'Kode OTP sudah kedaluwarsa. Kirim ulang kode untuk melanjutkan.',
                'incorrect' => 'Kode OTP yang Anda masukkan salah.',
            ];

            throw ValidationException::withMessages([
                'otp' => $messages[$result['error']],
            ]);
        }

        event(new Registered($result['user']));
        $request->session()->forget('pending_registration_id');
        $request->session()->regenerate();

        return redirect()->route('login')
            ->with('status', 'Email berhasil diverifikasi. Silakan masuk menggunakan akun Anda.');
    }

    public function resend(Request $request): RedirectResponse
    {
        $challengeId = $request->session()->get('pending_registration_id');

        if (! $challengeId) {
            return redirect()->route('register')
                ->with('status', 'Sesi verifikasi berakhir. Silakan mulai pendaftaran kembali.');
        }

        $result = DB::transaction(function () use ($challengeId): array {
            $challenge = RegistrationOtp::query()->lockForUpdate()->find($challengeId);

            if (! $challenge || $challenge->verified_at) {
                return ['error' => 'invalid'];
            }

            $availableAt = $challenge->last_sent_at->copy()->addSeconds(60);
            if (now()->lt($availableAt)) {
                return ['error' => 'wait', 'seconds' => now()->diffInSeconds($availableAt)];
            }

            $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $challenge->update([
                'otp_hash' => Hash::make($otp),
                'expires_at' => now()->addMinutes(5),
                'attempts' => 0,
                'last_sent_at' => now(),
            ]);

            Mail::to($challenge->email)->send(new RegistrationOtpMail($otp));

            return ['sent' => true];
        });

        if (isset($result['error'])) {
            if ($result['error'] === 'invalid') {
                $request->session()->forget('pending_registration_id');

                return redirect()->route('register')
                    ->with('status', 'Sesi verifikasi tidak valid. Silakan mulai pendaftaran kembali.');
            }

            throw ValidationException::withMessages([
                'resend' => 'Tunggu '.$result['seconds'].' detik sebelum meminta kode baru.',
            ]);
        }

        return redirect()->route('register.otp')
            ->with('status', 'Kode OTP baru telah dikirim ke email Anda.');
    }

    private function pendingChallenge(Request $request): ?RegistrationOtp
    {
        $challengeId = $request->session()->get('pending_registration_id');

        return $challengeId
            ? RegistrationOtp::query()->find($challengeId)
            : null;
    }
}
