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
    <meta property="og:title" content="{{ trim($__env->yieldContent('title', config('app.name', 'Cegah Sehat'))) }}">
    <meta property="og:description" content="{{ trim($__env->yieldContent('meta_description', 'Informasi pencegahan penyakit dan kesehatan yang mudah dipahami masyarakat Indonesia.')) }}">
    <title>{{ trim($__env->yieldContent('title', config('app.name', 'Cegah Sehat'))) }}</title>
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased dark:bg-slate-950 dark:text-slate-100">
    <a class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2" href="#konten">Lewati ke konten</a>
    <header class="border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight text-teal-700 dark:text-teal-300">Cegah Sehat</a>
            <nav aria-label="Navigasi utama" class="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm font-medium">
                <a class="hover:text-teal-700 dark:hover:text-teal-300" href="{{ route('diseases.index') }}">Penyakit</a>
                <a class="hover:text-teal-700 dark:hover:text-teal-300" href="{{ route('articles.index') }}">Artikel</a>
                <a class="hover:text-teal-700 dark:hover:text-teal-300" href="{{ route('quizzes.index') }}">Kuis</a>
                <a class="hover:text-teal-700 dark:hover:text-teal-300" href="{{ route('tools.bmi') }}">Kalkulator BMI</a>
                <a class="hover:text-teal-700 dark:hover:text-teal-300" href="{{ route('tools.immunization') }}">Imunisasi</a>
                @auth
                    <a class="hover:text-teal-700 dark:hover:text-teal-300" href="{{ route('favorites.index') }}">Favorit</a>
                    @if (auth()->user()->isAdmin())
                        <a class="hover:text-teal-700 dark:hover:text-teal-300" href="{{ route('admin.dashboard') }}">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="hover:text-teal-700 dark:hover:text-teal-300" type="submit">Keluar</button>
                    </form>
                @else
                    <a class="hover:text-teal-700 dark:hover:text-teal-300" href="{{ route('login') }}">Masuk</a>
                @endauth
                <button id="theme-toggle" type="button" class="rounded-lg border border-slate-300 px-3 py-1.5 hover:bg-slate-100 dark:border-slate-700 dark:hover:bg-slate-800" aria-label="Ubah tema">Mode gelap</button>
            </nav>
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
