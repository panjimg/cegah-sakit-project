@extends('layouts.admin')

@section('title', 'Ringkasan')
@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><p class="text-sm font-bold uppercase tracking-wider text-teal-700 dark:text-teal-300">Panel pengelola</p><h1 class="mt-1 text-3xl font-extrabold">Ringkasan</h1></div>
        <p class="text-sm text-slate-500 dark:text-slate-400">Pengunjung unik hari ini: {{ number_format($statistics['visitors_today']) }}</p>
    </div>
    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ([
            'Penyakit' => $statistics['diseases'],
            'Kategori' => $statistics['categories'],
            'Artikel' => $statistics['articles'],
            'Kuis' => $statistics['quizzes'],
            'Pengguna' => $statistics['users'],
            'Pengunjung hari ini' => $statistics['visitors_today'],
        ] as $label => $value)
            <section class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">{{ $label }}</p><p class="mt-2 text-3xl font-extrabold">{{ number_format($value) }}</p>
            </section>
        @endforeach
    </div>
    <section class="mt-8 rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-xl font-bold">Penyakit paling sering dilihat</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead><tr class="border-b border-slate-200 dark:border-slate-700"><th class="py-3 pr-4">Penyakit</th><th class="py-3 pr-4">Kategori</th><th class="py-3">Dilihat</th></tr></thead>
                <tbody>
                    @forelse ($popularDiseases as $disease)
                        <tr class="border-b border-slate-100 dark:border-slate-800"><td class="py-3 pr-4">{{ $disease->name }}</td><td class="py-3 pr-4">{{ $disease->category->name }}</td><td class="py-3">{{ number_format($disease->views) }}</td></tr>
                    @empty
                        <tr><td class="py-4 text-slate-500" colspan="3">Belum ada data kunjungan penyakit.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
