<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - Cegah Sakit</title>
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased dark:bg-slate-950 dark:text-slate-100">
    <header class="bg-slate-900 text-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <a class="text-xl font-extrabold" href="{{ route('admin.dashboard') }}">Cegah Sehat <span class="text-teal-300">/ Admin</span></a>
                <div class="flex items-center gap-4 text-sm">
                    <a class="hover:text-teal-200" href="{{ route('home') }}">Lihat situs</a>
                    <button id="theme-toggle" class="hover:text-teal-200" type="button">Ubah tema</button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="hover:text-teal-200" type="submit">Keluar</button>
                    </form>
                </div>
            </div>
            <nav aria-label="Navigasi admin" class="flex flex-wrap gap-x-5 gap-y-2 text-sm font-medium text-slate-200">
                <a href="{{ route('admin.dashboard') }}">Ringkasan</a>
                <a href="{{ route('admin.diseases.index') }}">Penyakit</a>
                <a href="{{ route('admin.categories.index') }}">Kategori</a>
                <a href="{{ route('admin.prevention-steps.index') }}">Langkah pencegahan</a>
                <a href="{{ route('admin.quizzes.index') }}">Kuis</a>
                <a href="{{ route('admin.articles.index') }}">Artikel</a>
                <a href="{{ route('admin.users.index') }}">Pengguna</a>
            </nav>
        </div>
    </header>
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if (session('status'))
            <p role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-100">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <div role="alert" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-900 dark:border-rose-900 dark:bg-rose-950 dark:text-rose-100">
                <p class="font-bold">Periksa kembali data berikut:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
