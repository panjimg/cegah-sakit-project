@extends('layouts.public')

@section('title', 'Cegah Sehat - Informasi Pencegahan Penyakit')
@section('meta_description', 'Cari informasi pencegahan penyakit, langkah praktis, kuis kesehatan, dan panduan edukasi dalam bahasa Indonesia.')

@section('content')
    <section class="rounded-3xl bg-gradient-to-br from-teal-800 to-emerald-600 px-6 py-12 text-white sm:px-10 sm:py-16">
        <p class="mb-3 text-sm font-semibold uppercase tracking-[0.2em] text-teal-100">Pahami. Cegah. Jaga kesehatan.</p>
        <h1 class="max-w-3xl text-3xl font-extrabold leading-tight sm:text-5xl">Informasi pencegahan penyakit yang mudah dipahami.</h1>
        <p class="mt-4 max-w-2xl text-teal-50">Temukan langkah sehari-hari untuk menjaga diri, keluarga, dan lingkungan.</p>
        <form action="{{ route('diseases.index') }}" method="GET" class="mt-8 flex max-w-2xl flex-col gap-3 sm:flex-row">
            <label class="sr-only" for="home-search">Cari penyakit, gejala, atau kata kunci</label>
            <input id="home-search" name="q" value="{{ request('q') }}" maxlength="100" class="min-w-0 flex-1 rounded-xl border-0 px-4 py-3 text-slate-900 focus:ring-2 focus:ring-teal-200" placeholder="Cari penyakit, gejala, atau kata kunci">
            <button class="rounded-xl bg-white px-6 py-3 font-bold text-teal-900 hover:bg-teal-50" type="submit">Cari informasi</button>
        </form>
    </section>

    <section class="mt-12">
        <div class="mb-5 flex items-end justify-between gap-4">
            <div><p class="text-sm font-bold uppercase tracking-wider text-teal-700 dark:text-teal-300">Jelajahi topik</p><h2 class="mt-1 text-2xl font-bold">Kategori kesehatan</h2></div>
            <a href="{{ route('diseases.index') }}" class="text-sm font-semibold text-teal-700 dark:text-teal-300">Semua penyakit →</a>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($categories as $category)
                <a href="{{ route('diseases.index', ['category' => $category->slug]) }}" class="rounded-2xl border border-slate-200 bg-white p-5 transition hover:-translate-y-0.5 hover:border-teal-300 dark:border-slate-800 dark:bg-slate-900">
                    <span class="text-2xl" aria-hidden="true">{{ $category->icon ?: '✚' }}</span>
                    <h3 class="mt-3 font-bold">{{ $category->name }}</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $category->diseases_count }} informasi</p>
                </a>
            @empty
                <p class="text-slate-600 dark:text-slate-300">Kategori akan ditampilkan setelah konten tersedia.</p>
            @endforelse
        </div>
    </section>

    <section class="mt-12">
        <div class="mb-5 flex items-end justify-between gap-4">
            <div><p class="text-sm font-bold uppercase tracking-wider text-teal-700 dark:text-teal-300">Banyak dicari</p><h2 class="mt-1 text-2xl font-bold">Informasi penyakit populer</h2></div>
            <a href="{{ route('diseases.index') }}" class="text-sm font-semibold text-teal-700 dark:text-teal-300">Lihat semua →</a>
        </div>
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($popularDiseases as $disease)
                @include('public.partials.disease-card', ['disease' => $disease])
            @empty
                <p class="text-slate-600 dark:text-slate-300">Informasi penyakit akan tersedia setelah konten dipublikasikan.</p>
            @endforelse
        </div>
    </section>

    <section class="mt-12 grid gap-5 md:grid-cols-2">
        <a href="{{ route('quizzes.index') }}" class="rounded-2xl bg-indigo-50 p-6 dark:bg-indigo-950">
            <p class="font-bold text-indigo-800 dark:text-indigo-200">Belajar sambil bermain</p><h2 class="mt-2 text-xl font-bold">Coba kuis edukasi</h2><p class="mt-2 text-sm text-indigo-900/80 dark:text-indigo-100/80">Uji pemahaman dan baca pembahasannya.</p>
        </a>
        <a href="{{ route('tools.bmi') }}" class="rounded-2xl bg-amber-50 p-6 dark:bg-amber-950">
            <p class="font-bold text-amber-800 dark:text-amber-200">Alat edukasi</p><h2 class="mt-2 text-xl font-bold">Hitung indeks massa tubuh</h2><p class="mt-2 text-sm text-amber-900/80 dark:text-amber-100/80">BMI hanya gambaran umum, bukan diagnosis kesehatan.</p>
        </a>
    </section>

    <section class="mt-12">
        <div class="mb-5 flex items-end justify-between gap-4">
            <div><p class="text-sm font-bold uppercase tracking-wider text-teal-700 dark:text-teal-300">Baca dan bagikan</p><h2 class="mt-1 text-2xl font-bold">Artikel dan tips terbaru</h2></div>
            <a href="{{ route('articles.index') }}" class="text-sm font-semibold text-teal-700 dark:text-teal-300">Semua artikel →</a>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            @forelse ($latestArticles as $article)
                @include('public.partials.article-card', ['article' => $article])
            @empty
                <p class="text-slate-600 dark:text-slate-300">Artikel edukasi akan segera hadir.</p>
            @endforelse
        </div>
    </section>
@endsection
