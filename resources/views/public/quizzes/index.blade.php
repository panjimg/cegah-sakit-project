@extends('layouts.public')

@section('title', 'Kuis Edukasi Kesehatan')
@section('content')
    <h1 class="text-3xl font-extrabold">Kuis edukasi</h1>
    <p class="mt-2 text-slate-600 dark:text-slate-300">Pilih topik untuk menjawab soal dan membaca pembahasannya.</p>
    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($categories as $category)
            <a href="{{ route('quizzes.show', $category) }}" class="rounded-2xl border border-slate-200 bg-white p-5 hover:border-teal-400 dark:border-slate-800 dark:bg-slate-900">
                <h2 class="font-bold">{{ $category->name }}</h2>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ $category->quizzes_count }} soal tersedia; hingga lima soal dipilih tiap sesi.</p>
            </a>
        @empty
            <p class="text-slate-600 dark:text-slate-300">Kategori kuis akan tersedia setelah konten dipublikasikan.</p>
        @endforelse
    </div>
@endsection
