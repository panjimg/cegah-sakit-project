@props(['title' => 'Akun'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Akses akun Cegah Sehat untuk menyimpan informasi kesehatan dan melanjutkan aktivitas Anda.">
    <title>{{ $title }} | Cegah Sakit</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-[#FAFAF8] font-sans text-slate-800 antialiased dark:bg-slate-950 dark:text-slate-100">
    <a class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2" href="#konten">Lewati ke konten</a>

    <div class="mx-auto flex min-h-screen max-w-7xl flex-col px-4 sm:px-6 lg:px-8">
        <header class="flex min-h-20 items-center justify-between border-b border-slate-200/90 dark:border-slate-800">
            <a href="{{ route('home') }}" class="flex min-h-11 items-center gap-2.5 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-700 focus:ring-offset-2 dark:focus:ring-offset-slate-950" aria-label="Cegah Sehat, kembali ke beranda">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 dark:bg-teal-950">
                    <x-application-logo class="h-6 w-6 fill-teal-700 dark:fill-teal-300" />
                </span>
                <span class="text-lg font-extrabold tracking-tight text-slate-900 dark:text-white">Cegah<span class="text-teal-700 dark:text-teal-300">Sakit</span></span>
            </a>
            <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center gap-2 rounded-lg px-3 text-sm font-semibold text-slate-600 transition hover:bg-white hover:text-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-700 dark:text-slate-300 dark:hover:bg-slate-900 dark:hover:text-teal-300">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m15 18-6-6 6-6"/><path d="M9 12h12"/></svg>
                <span class="hidden sm:inline">Kembali ke beranda</span>
                <span class="sm:hidden">Beranda</span>
            </a>
        </header>

        <main id="konten" class="flex flex-1 items-center py-8 sm:py-12">
            <div class="mx-auto grid w-full max-w-6xl items-center gap-8 lg:grid-cols-[minmax(0,0.95fr)_minmax(0,1.05fr)] lg:gap-16">
                <aside class="order-2 px-1 pb-2 lg:order-1 lg:px-0 lg:py-10">
                    <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-teal-200 bg-teal-50 px-3.5 py-2 text-xs font-bold uppercase tracking-[0.12em] text-teal-800 dark:border-teal-900 dark:bg-teal-950 dark:text-teal-200">
                        <span class="h-2 w-2 rounded-full bg-teal-600 dark:bg-teal-400" aria-hidden="true"></span>
                        Pusat informasi kesehatan
                    </div>
                    <h1 class="max-w-xl text-3xl font-extrabold leading-tight tracking-tight text-slate-900 dark:text-white sm:text-4xl lg:text-5xl">Langkah sederhana untuk hidup lebih sehat.</h1>
                    <p class="mt-5 max-w-xl text-base leading-7 text-slate-600 dark:text-slate-300 sm:text-lg sm:leading-8">Masuk atau buat akun untuk menyimpan informasi kesehatan yang bermanfaat dan melanjutkan perjalanan pencegahan bersama Cegah Sakit.</p>

                    <div class="mt-8 grid gap-3 sm:grid-cols-2 lg:max-w-xl">
                        <div class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white/80 p-4 dark:border-slate-800 dark:bg-slate-900/80">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-teal-50 text-teal-800 dark:bg-teal-950 dark:text-teal-200" aria-hidden="true">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3 5 6v5c0 4.5 2.9 8.3 7 10 4.1-1.7 7-5.5 7-10V6l-7-3Z"/><path d="m9 12 2 2 4-4"/></svg>
                            </span>
                            <div>
                                <p class="text-sm font-bold text-slate-900 dark:text-white">Akun terlindungi</p>
                                <p class="mt-1 text-xs leading-5 text-slate-600 dark:text-slate-400">Verifikasi email membantu menjaga keamanan akun Anda.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 rounded-xl border border-slate-200 bg-white/80 p-4 dark:border-slate-800 dark:bg-slate-900/80">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-teal-50 text-teal-800 dark:bg-teal-950 dark:text-teal-200" aria-hidden="true">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s-8-4.4-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6.6-8 11-8 11Z"/><path d="M8 12h2l1-2 2 4 1-2h2"/></svg>
                            </span>
                            <div>
                                <p class="text-sm font-bold text-slate-900 dark:text-white">Edukasi tepercaya</p>
                                <p class="mt-1 text-xs leading-5 text-slate-600 dark:text-slate-400">Informasi pencegahan yang mudah dipahami.</p>
                            </div>
                        </div>
                    </div>

                    <p class="mt-6 border-l-4 border-teal-700 pl-4 text-sm leading-6 text-slate-600 dark:border-teal-400 dark:text-slate-400">Informasi di situs ini bersifat edukasi dan bukan pengganti diagnosis tenaga kesehatan.</p>
                </aside>

                <section class="order-1 w-full rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-8 lg:order-2 lg:p-10" aria-label="Formulir akun">
                    {{ $slot }}
                </section>
            </div>
        </main>

        <footer class="border-t border-slate-200/90 py-5 text-center text-xs text-slate-500 dark:border-slate-800 dark:text-slate-400">
            © {{ now()->year }} Cegah Sakit · Informasi kesehatan untuk semua.
        </footer>
    </div>
</body>
</html>
