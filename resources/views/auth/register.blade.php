@extends('layouts.public')

@section('title', 'Daftar Akun | Cegah Sehat')

@section('content')
    <div class="mx-auto max-w-xl">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-8">
            <div class="mb-7">
                <p class="mb-2 text-sm font-bold uppercase tracking-wide text-teal-700 dark:text-teal-300">Bergabung dengan Cegah Sehat</p>
                <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white sm:text-3xl">Buat akun baru</h1>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Kami akan mengirim kode verifikasi ke email Anda sebelum akun dibuat.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="mb-1.5 block text-sm font-semibold">Nama lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" class="min-h-12 w-full rounded-lg border-slate-300 focus:border-teal-700 focus:ring-teal-700 dark:border-slate-700 dark:bg-slate-950">
                    @error('name')<p class="mt-1.5 text-sm text-rose-700 dark:text-rose-300">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold">Alamat email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="min-h-12 w-full rounded-lg border-slate-300 focus:border-teal-700 focus:ring-teal-700 dark:border-slate-700 dark:bg-slate-950">
                    @error('email')<p class="mt-1.5 text-sm text-rose-700 dark:text-rose-300">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold">Kata sandi</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password" class="min-h-12 w-full rounded-lg border-slate-300 focus:border-teal-700 focus:ring-teal-700 dark:border-slate-700 dark:bg-slate-950">
                    @error('password')<p class="mt-1.5 text-sm text-rose-700 dark:text-rose-300">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold">Konfirmasi kata sandi</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="min-h-12 w-full rounded-lg border-slate-300 focus:border-teal-700 focus:ring-teal-700 dark:border-slate-700 dark:bg-slate-950">
                </div>

                <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center rounded-lg bg-teal-700 px-5 font-bold text-white hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-700 focus:ring-offset-2">Kirim kode verifikasi</button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600 dark:text-slate-300">Sudah memiliki akun?
                <a class="font-bold text-teal-800 underline hover:text-teal-950 dark:text-teal-300" href="{{ route('login') }}">Masuk</a>
            </p>
        </div>
    </div>
@endsection
