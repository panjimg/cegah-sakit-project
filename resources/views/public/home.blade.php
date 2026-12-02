@extends('layouts.public')

@section('title', 'Cegah Sehat - Informasi Pencegahan Penyakit')
@section('meta_description', 'Cari informasi pencegahan penyakit, langkah praktis, kuis kesehatan, dan panduan edukasi dalam bahasa Indonesia.')

@section('content')
    <section class="grid gap-8 border-b border-slate-200 pb-10 pt-4 lg:grid-cols-[minmax(0,1.55fr)_minmax(18rem,.75fr)] lg:items-end lg:pb-12 dark:border-slate-800">
        <div>
            <p class="text-sm font-bold uppercase tracking-[0.16em] text-teal-700 dark:text-teal-300">Pusat informasi kesehatan</p>
            <h1 class="mt-4 max-w-3xl text-4xl font-extrabold leading-[1.08] tracking-tight text-slate-900 sm:text-5xl lg:text-[3.5rem] dark:text-white">Langkah sederhana untuk mencegah penyakit.</h1>
            <p class="mt-5 max-w-[65ch] text-lg leading-8 text-slate-600 dark:text-slate-300">Temukan gejala, faktor risiko, dan tindakan pencegahan yang dapat diterapkan dalam kehidupan sehari-hari.</p>
            <form action="{{ route('diseases.index') }}" method="GET" class="mt-7 flex max-w-2xl flex-col gap-2 sm:flex-row">
                <label class="sr-only" for="home-search">Cari penyakit, gejala, atau kata kunci</label>
                <input id="home-search" name="q" value="{{ request('q') }}" maxlength="100" class="min-h-12 min-w-0 flex-1 rounded-lg border-slate-300 bg-white px-4 text-slate-900 placeholder:text-slate-400 focus:border-teal-700 focus:ring-teal-700 dark:border-slate-700 dark:bg-slate-900 dark:text-white" placeholder="Cari penyakit atau gejala">
                <button class="min-h-12 rounded-lg bg-teal-700 px-6 font-bold text-white hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-700 focus:ring-offset-2" type="submit">Cari informasi</button>
            </form>
        </div>
        <aside class="border-l-4 border-teal-700 bg-white p-5 dark:border-teal-500 dark:bg-slate-900" aria-label="Akses cepat">
            <p class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500 dark:text-slate-400">Akses cepat</p>
            <div class="mt-3 divide-y divide-slate-200 dark:divide-slate-800">
                <a class="flex min-h-14 items-center justify-between py-3 font-bold text-slate-900 hover:text-teal-700 dark:text-white" href="{{ route('tools.bmi') }}"><span>Kalkulator BMI</span><span aria-hidden="true">→</span></a>
                <a class="flex min-h-14 items-center justify-between py-3 font-bold text-slate-900 hover:text-teal-700 dark:text-white" href="{{ route('tools.immunization') }}"><span>Jadwal Imunisasi</span><span aria-hidden="true">→</span></a>
                <a class="flex min-h-14 items-center justify-between py-3 font-bold text-slate-900 hover:text-teal-700 dark:text-white" href="{{ route('quizzes.index') }}"><span>Kuis Harian</span><span aria-hidden="true">→</span></a>
            </div>
        </aside>
    </section>

    <section class="mt-12">
        <div class="mb-5 flex items-end justify-between gap-4">
            <div><p class="text-sm font-bold uppercase tracking-wider text-teal-700 dark:text-teal-300">Jelajahi topik</p><h2 class="mt-1 text-2xl font-bold">Kategori kesehatan</h2></div>
            <a href="{{ route('diseases.index') }}" class="text-sm font-semibold text-teal-700 dark:text-teal-300">Semua penyakit →</a>
        </div>
        <div class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-2 sm:mx-0 sm:flex-wrap sm:px-0">
            @forelse ($categories as $category)
                <a href="{{ route('diseases.index', ['category' => $category->slug]) }}" class="flex min-h-11 shrink-0 items-center gap-2 rounded-full border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 hover:border-teal-700 hover:text-teal-800 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                    <span>{{ $category->name }}</span>
                    <span class="text-xs text-slate-400">{{ $category->diseases_count }}</span>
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
