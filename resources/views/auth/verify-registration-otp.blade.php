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

<x-guest-layout title="Verifikasi email">
    <div class="mb-6 text-center">
        <span class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-teal-50 text-teal-800 dark:bg-teal-950 dark:text-teal-200" aria-hidden="true">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
        </span>
        <p class="mb-2 text-xs font-bold uppercase tracking-[0.14em] text-teal-700 dark:text-teal-300">Satu langkah lagi</p>
        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">Verifikasi email</h2>
        <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">Masukkan kode 6 digit yang kami kirim ke <strong class="break-all text-slate-800 dark:text-white">{{ $email }}</strong>. Kode berlaku selama 5 menit.</p>
    </div>

    @if (session('status'))
        <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 dark:border-emerald-900 dark:bg-emerald-950">
            <x-auth-session-status :status="session('status')" />
        </div>
    @endif

    <form method="POST" action="{{ route('register.otp.verify') }}" class="space-y-5">
        @csrf
        <div>
            <label for="otp" class="mb-2 block text-center text-sm font-semibold text-slate-800 dark:text-slate-200">Kode OTP</label>
            <input id="otp" name="otp" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" minlength="6" required autofocus aria-describedby="otp-help otp-error" class="min-h-14 w-full rounded-xl border-slate-300 bg-white text-center text-2xl font-extrabold tracking-[0.55em] text-slate-900 placeholder:text-slate-400 focus:border-teal-700 focus:ring-teal-700 dark:border-slate-700 dark:bg-slate-950 dark:text-white sm:text-3xl">
            <p id="otp-help" class="mt-2 text-center text-xs text-slate-500 dark:text-slate-400">Jangan bagikan kode ini kepada siapa pun.</p>
            <x-input-error :messages="$errors->get('otp')" class="mt-2 text-center" />
        </div>
        <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center rounded-lg bg-teal-700 px-5 font-bold text-white transition hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-700 focus:ring-offset-2 dark:focus:ring-offset-slate-900">Verifikasi dan aktifkan akun</button>
    </form>

    <div class="mt-6 border-t border-slate-200 pt-5 text-center dark:border-slate-700">
        <p class="text-sm text-slate-600 dark:text-slate-300">Belum menerima email?</p>
        <p id="resend-countdown" class="mt-1 text-sm font-medium text-slate-500 dark:text-slate-400" data-available-at="{{ $resendAvailableAt->timestamp * 1000 }}"></p>
        <x-input-error :messages="$errors->get('resend')" class="mt-2 text-center" />
        <form method="POST" action="{{ route('register.otp.resend') }}" class="mt-3">
            @csrf
            <button id="resend-button" type="submit" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-teal-700 px-5 text-sm font-bold text-teal-800 transition hover:bg-teal-50 focus:outline-none focus:ring-2 focus:ring-teal-700 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 dark:text-teal-300 dark:hover:bg-teal-950 dark:focus:ring-offset-slate-900">Kirim ulang kode</button>
        </form>
    </div>
</x-guest-layout>
