<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ trim($__env->yieldContent('meta_description', 'Informasi pencegahan penyakit dan kesehatan yang mudah dipahami masyarakat Indonesia.')) }}">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ trim($__env->yieldContent('title', config('app.name', 'Cegah Sakit'))) }}">
    <meta property="og:description" content="{{ trim($__env->yieldContent('meta_description', 'Informasi pencegahan penyakit dan kesehatan yang mudah dipahami masyarakat Indonesia.')) }}">
    <title>{{ trim($__env->yieldContent('title', config('app.name', 'Cegah Sakit'))) }}</title>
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
    <header class="sticky top-0 z-40 border-b border-slate-200/90 bg-white/90 backdrop-blur-md dark:border-slate-800 dark:bg-slate-950/90">
        <div x-data="{ mobileOpen: false, toolsOpen: false }" class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex min-h-11 items-center text-xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                <span class="mr-2 flex h-7 w-7 items-center justify-center rounded-md bg-teal-700 text-sm text-white" aria-hidden="true">+</span>
                Cegah<span class="text-teal-700">Sakit</span>
            </a>
            <nav aria-label="Navigasi utama" class="hidden items-center gap-1 lg:flex">
                <a class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100 hover:text-teal-700 dark:text-slate-200" href="{{ route('diseases.index') }}">Penyakit</a>
                <a class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100 hover:text-teal-700 dark:text-slate-200" href="{{ route('articles.index') }}">Artikel</a>
                <a class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100 hover:text-teal-700 dark:text-slate-200" href="{{ route('quizzes.index') }}">Kuis</a>
                <div class="relative">
                    <button @click="toolsOpen = !toolsOpen" @click.outside="toolsOpen = false" type="button" class="flex min-h-11 items-center gap-1 rounded-lg px-3 text-sm font-semibold text-slate-700 hover:bg-slate-100 hover:text-teal-700 dark:text-slate-200" aria-haspopup="true" :aria-expanded="toolsOpen">
                        Alat Kesehatan
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
                    </button>
                    <div x-show="toolsOpen" x-cloak class="absolute right-0 mt-2 w-56 rounded-xl border border-slate-200 bg-white p-2 shadow-lg dark:border-slate-700 dark:bg-slate-900">
                        <a class="block rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-teal-50 hover:text-teal-800 dark:hover:bg-teal-950" href="{{ route('tools.bmi') }}">Kalkulator BMI</a>
                        <a class="block rounded-lg px-3 py-2.5 text-sm font-medium hover:bg-teal-50 hover:text-teal-800 dark:hover:bg-teal-950" href="{{ route('tools.immunization') }}">Jadwal Imunisasi</a>
                    </div>
                </div>
            </nav>
            <div class="hidden items-center gap-2 lg:flex">
                @auth
                    <a class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:text-teal-700 dark:text-slate-200" href="{{ route('favorites.index') }}">Favorit</a>
                    @if (auth()->user()->isAdmin())
                        <a class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:text-teal-700 dark:text-slate-200" href="{{ route('admin.dashboard') }}">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="min-h-11 rounded-lg border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:border-teal-700 hover:text-teal-800 dark:border-slate-700 dark:text-slate-200" type="submit">Keluar</button></form>
                @else
                    <a class="min-h-11 inline-flex items-center rounded-lg border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:border-teal-700 hover:text-teal-800 dark:border-slate-700 dark:text-slate-200" href="{{ route('login') }}">Masuk</a>
                @endauth
                <button id="theme-toggle" type="button" class="flex h-11 w-11 items-center justify-center rounded-lg border border-slate-300 text-slate-600 hover:border-teal-700 hover:text-teal-800 dark:border-slate-700 dark:text-slate-300" aria-label="Ubah tema">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.36-6.36-1.42 1.42M7.06 16.94l-1.42 1.42m12.72 0-1.42-1.42M7.06 7.06 5.64 5.64"/><circle cx="12" cy="12" r="4"/></svg>
                </button>
            </div>
            <button @click="mobileOpen = !mobileOpen" type="button" class="flex h-11 w-11 items-center justify-center rounded-lg border border-slate-300 lg:hidden" :aria-expanded="mobileOpen" aria-label="Buka navigasi">
                <svg x-show="!mobileOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="mobileOpen" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
            <div x-show="mobileOpen" x-cloak class="absolute left-0 right-0 top-16 border-b border-slate-200 bg-white px-4 py-4 shadow-lg lg:hidden dark:border-slate-800 dark:bg-slate-950">
                <nav class="grid gap-1" aria-label="Navigasi seluler">
                    <a class="min-h-11 rounded-lg px-3 py-3 text-sm font-semibold hover:bg-slate-100" href="{{ route('diseases.index') }}">Penyakit</a>
                    <a class="min-h-11 rounded-lg px-3 py-3 text-sm font-semibold hover:bg-slate-100" href="{{ route('articles.index') }}">Artikel</a>
                    <a class="min-h-11 rounded-lg px-3 py-3 text-sm font-semibold hover:bg-slate-100" href="{{ route('quizzes.index') }}">Kuis</a>
                    <a class="min-h-11 rounded-lg px-3 py-3 text-sm font-semibold hover:bg-slate-100" href="{{ route('tools.bmi') }}">Kalkulator BMI</a>
                    <a class="min-h-11 rounded-lg px-3 py-3 text-sm font-semibold hover:bg-slate-100" href="{{ route('tools.immunization') }}">Jadwal Imunisasi</a>
                    @auth
                        <a class="min-h-11 rounded-lg px-3 py-3 text-sm font-semibold hover:bg-slate-100" href="{{ route('favorites.index') }}">Favorit</a>
                    @else
                        <a class="mt-2 inline-flex min-h-11 items-center justify-center rounded-lg bg-teal-700 px-4 text-sm font-bold text-white" href="{{ route('login') }}">Masuk</a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    @if (session('status'))
        <div role="status" class="mx-auto mt-4 max-w-7xl px-4 sm:px-6 lg:px-8">
            <p class="rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-teal-900 dark:border-teal-900 dark:bg-teal-950 dark:text-teal-100">{{ session('status') }}</p>
        </div>
    @endif

    <main id="konten" class="mx-auto min-h-[65vh] max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="mx-auto flex max-w-7xl flex-col gap-5 px-4 py-7 text-sm text-slate-600 dark:text-slate-300 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <p>Informasi di situs ini bersifat edukasi dan bukan pengganti diagnosis tenaga kesehatan.</p>
            <nav aria-label="Informasi situs" class="flex flex-wrap gap-4">
                <a href="{{ route('pages.about') }}">Tentang</a>
                <a href="{{ route('pages.contact') }}">Kontak</a>
                <a href="{{ route('pages.disclaimer') }}">Disclaimer</a>
                <a href="{{ route('sitemap') }}">Sitemap</a>
            </nav>
        </div>
    </footer>
</body>
</html>
