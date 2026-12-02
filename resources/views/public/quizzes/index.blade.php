@extends('layouts.public')

@section('title', 'Kuis Edukasi Kesehatan')
@section('content')
    <header class="max-w-3xl border-b border-slate-200/80 pb-6 dark:border-slate-800">
        <p class="text-sm font-bold uppercase tracking-[0.16em] text-teal-800 dark:text-teal-300">Belajar sambil menguji pemahaman</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">Kuis edukasi kesehatan</h1>
        <p class="mt-3 leading-7 text-slate-600 dark:text-slate-300">Pilih topik, jawab beberapa pertanyaan, lalu baca pembahasan untuk memperkuat pemahaman.</p>
    </header>
    <section class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3" aria-label="Daftar topik kuis">
        @forelse ($categories as $category)
            @php
                $sessionQuestions = min($category->quizzes_count, 5);
            @endphp
            <article class="flex flex-col rounded-xl border border-slate-200/80 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $category->name }}</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $category->quizzes_count }} pertanyaan tersedia</p>
                @if ($sessionQuestions > 0)
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Sekitar {{ max(1, (int) ceil($sessionQuestions * 0.4)) }} menit · hingga {{ $sessionQuestions }} soal per sesi</p>
                    <a class="mt-5 inline-flex min-h-11 items-center justify-center rounded-lg bg-teal-800 px-4 font-bold text-white hover:bg-teal-900 focus:outline-none focus:ring-2 focus:ring-teal-700 focus:ring-offset-2" href="{{ route('quizzes.show', $category) }}">Mulai kuis <span class="ml-2" aria-hidden="true">→</span></a>
                @else
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Pertanyaan untuk topik ini sedang disiapkan.</p>
                @endif
            </article>
        @empty
            <p class="rounded-xl border border-slate-200/80 bg-white p-6 text-slate-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">Kategori kuis akan tersedia setelah konten dipublikasikan.</p>
        @endforelse
    </section>
@endsection
