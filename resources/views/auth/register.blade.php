<x-guest-layout title="Daftar akun">
    <div class="mb-6">
        <p class="mb-2 text-xs font-bold uppercase tracking-[0.14em] text-teal-700 dark:text-teal-300">Bergabung bersama kami</p>
        <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">Buat akun baru</h2>
        <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">Daftarkan diri Anda. Kami akan mengirim kode verifikasi ke email sebelum akun dibuat.</p>
    </div>

    @if (session('status'))
        <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 dark:border-emerald-900 dark:bg-emerald-950">
            <x-auth-session-status :status="session('status')" />
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-slate-200">Nama lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Nama Anda" required autofocus autocomplete="name" class="min-h-12 w-full rounded-lg border-slate-300 bg-white px-4 text-slate-900 placeholder:text-slate-400 focus:border-teal-700 focus:ring-teal-700 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-slate-200">Alamat email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" required autocomplete="email" class="min-h-12 w-full rounded-lg border-slate-300 bg-white px-4 text-slate-900 placeholder:text-slate-400 focus:border-teal-700 focus:ring-teal-700 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-slate-200">Kata sandi</label>
            <div x-data="{ visible: false }" class="relative">
                <input id="password" name="password" x-bind:type="visible ? 'text' : 'password'" type="password" placeholder="Buat kata sandi" required autocomplete="new-password" class="min-h-12 w-full rounded-lg border-slate-300 bg-white px-4 pr-12 text-slate-900 placeholder:text-slate-400 focus:border-teal-700 focus:ring-teal-700 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500">
                <button type="button" @click="visible = !visible" :aria-label="visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" class="absolute inset-y-0 right-0 inline-flex w-12 items-center justify-center rounded-r-lg text-slate-500 hover:text-teal-800 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-teal-700 dark:text-slate-400 dark:hover:text-teal-300">
                    <svg x-show="!visible" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                    <svg x-show="visible" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.1 0 9.5 6 9.5 6a16 16 0 0 1-3.1 3.5M6.2 6.2C3.8 7.8 2.5 12 2.5 12s3.4 6 9.5 6c1 0 1.9-.2 2.7-.5"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-800 dark:text-slate-200">Konfirmasi kata sandi</label>
            <div x-data="{ visible: false }" class="relative">
                <input id="password_confirmation" name="password_confirmation" x-bind:type="visible ? 'text' : 'password'" type="password" placeholder="Ulangi kata sandi" required autocomplete="new-password" class="min-h-12 w-full rounded-lg border-slate-300 bg-white px-4 pr-12 text-slate-900 placeholder:text-slate-400 focus:border-teal-700 focus:ring-teal-700 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500">
                <button type="button" @click="visible = !visible" :aria-label="visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" class="absolute inset-y-0 right-0 inline-flex w-12 items-center justify-center rounded-r-lg text-slate-500 hover:text-teal-800 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-teal-700 dark:text-slate-400 dark:hover:text-teal-300">
                    <svg x-show="!visible" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                    <svg x-show="visible" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m3 3 18 18M10.6 6.2A10.7 10.7 0 0 1 12 6c6.1 0 9.5 6 9.5 6a16 16 0 0 1-3.1 3.5M6.2 6.2C3.8 7.8 2.5 12 2.5 12s3.4 6 9.5 6c1 0 1.9-.2 2.7-.5"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
                </button>
            </div>
        </div>

        <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center rounded-lg bg-teal-700 px-5 font-bold text-white transition hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-700 focus:ring-offset-2 dark:focus:ring-offset-slate-900">Kirim kode verifikasi</button>
    </form>

    <p class="mt-6 border-t border-slate-200 pt-5 text-center text-sm text-slate-600 dark:border-slate-700 dark:text-slate-300">
        Sudah memiliki akun?
        <a href="{{ route('login') }}" class="font-bold text-teal-800 underline underline-offset-4 hover:text-teal-950 focus:outline-none focus:ring-2 focus:ring-teal-700 dark:text-teal-300 dark:hover:text-teal-200">Masuk</a>
    </p>
</x-guest-layout>
