@extends('layouts.public')

@section('title', 'Verifikasi Email | Cegah Sehat')

@section('content')
    <div class="mx-auto max-w-lg">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-8">
            <div class="mb-7 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-teal-50 text-teal-800 dark:bg-teal-950 dark:text-teal-200" aria-hidden="true">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                </div>
                <p class="mb-2 text-sm font-bold uppercase tracking-wide text-teal-700 dark:text-teal-300">Satu langkah lagi</p>
                <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white sm:text-3xl">Verifikasi email</h1>
                <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">Masukkan kode 6 digit yang dikirim ke <strong class="break-all text-slate-800 dark:text-white">{{ $email }}</strong>. Kode berlaku selama 5 menit.</p>
            </div>

            <form method="POST" action="{{ route('register.otp.verify') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="otp" class="mb-2 block text-center text-sm font-semibold">Kode OTP</label>
                    <input id="otp" name="otp" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" minlength="6" required autofocus aria-describedby="otp-help otp-error" class="min-h-14 w-full rounded-xl border-slate-300 text-center text-2xl font-extrabold tracking-[0.55em] focus:border-teal-700 focus:ring-teal-700 dark:border-slate-700 dark:bg-slate-950 sm:text-3xl">
                    <p id="otp-help" class="mt-2 text-center text-xs text-slate-500 dark:text-slate-400">Jangan bagikan kode ini kepada siapa pun.</p>
                    @error('otp')<p id="otp-error" role="alert" class="mt-2 text-center text-sm text-rose-700 dark:text-rose-300">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center rounded-lg bg-teal-700 px-5 font-bold text-white hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-700 focus:ring-offset-2">Verifikasi dan aktifkan akun</button>
            </form>

            <div class="mt-6 border-t border-slate-200 pt-5 text-center dark:border-slate-700">
                <p class="text-sm text-slate-600 dark:text-slate-300">Belum menerima email?</p>
                <p id="resend-countdown" class="mt-1 text-sm font-medium text-slate-500 dark:text-slate-400" data-available-at="{{ $resendAvailableAt->timestamp * 1000 }}"></p>
                @error('resend')<p role="alert" class="mt-2 text-sm text-rose-700 dark:text-rose-300">{{ $message }}</p>@enderror
                <form method="POST" action="{{ route('register.otp.resend') }}" class="mt-3">
                    @csrf
                    <button id="resend-button" type="submit" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-teal-700 px-5 text-sm font-bold text-teal-800 hover:bg-teal-50 disabled:cursor-not-allowed disabled:opacity-50 dark:text-teal-300 dark:hover:bg-teal-950">Kirim ulang kode</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('head')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const countdown = document.getElementById('resend-countdown');
            const button = document.getElementById('resend-button');
            const availableAt = Number(countdown.dataset.availableAt);

            function updateCountdown() {
                const seconds = Math.max(0, Math.ceil((availableAt - Date.now()) / 1000));
                button.disabled = seconds > 0;
                countdown.textContent = seconds > 0
                    ? `Anda dapat meminta kode baru dalam ${seconds} detik.`
                    : 'Anda dapat meminta kode baru sekarang.';
            }

            updateCountdown();
            window.setInterval(updateCountdown, 1000);
        });
    </script>
@endpush
