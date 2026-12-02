@extends('layouts.public')

@section('title', 'Daftar Penyakit dan Pencegahannya')
@section('meta_description', 'Cari informasi penyakit berdasarkan nama, gejala, kata kunci, dan kategori. Pelajari langkah pencegahan yang praktis.')

@section('content')
    <div class="max-w-3xl">
        <p class="text-sm font-bold uppercase tracking-wider text-teal-700 dark:text-teal-300">Pusat informasi</p>
        <h1 class="mt-2 text-3xl font-extrabold">Daftar penyakit</h1>
        <p class="mt-3 text-slate-600 dark:text-slate-300">Cari berdasarkan nama, gejala, penyebab, atau kata kunci.</p>
    </div>
    <form method="GET" action="{{ route('diseases.index') }}" class="mt-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-[1fr_16rem_auto] dark:border-slate-800 dark:bg-slate-900">
        <label class="sr-only" for="q">Kata pencarian</label>
        <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" class="rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950" placeholder="Nama penyakit, gejala, kata kunci">
        <label class="sr-only" for="category">Kategori</label>
        <select id="category" name="category" class="rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button class="rounded-xl bg-teal-700 px-5 py-2.5 font-bold text-white hover:bg-teal-800" type="submit">Cari</button>
    </form>
    <p class="mt-5 text-sm text-slate-500 dark:text-slate-400">{{ $diseases->total() }} informasi ditemukan</p>
    <div class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($diseases as $disease)
            @include('public.partials.disease-card', ['disease' => $disease])
        @empty
            <p class="rounded-xl bg-white p-6 text-slate-600 dark:bg-slate-900 dark:text-slate-300">Belum ada hasil. Coba kata kunci atau kategori lain.</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $diseases->links() }}</div>
@endsection
