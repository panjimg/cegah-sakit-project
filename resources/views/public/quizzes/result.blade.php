@extends('layouts.public')

@section('title', 'Hasil Kuis '.$category->name)
@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-extrabold">Hasil kuis: {{ $category->name }}</h1>
        <p class="mt-3 rounded-2xl bg-teal-50 p-5 text-xl font-bold text-teal-900 dark:bg-teal-950 dark:text-teal-100">Skor Anda: {{ $score }} dari {{ $total }}</p>
        <div class="mt-6 space-y-4">
            @foreach ($results as $result)
                <section class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="font-bold">{{ $loop->iteration }}. {{ $result['quiz']->question }}</h2>
                    <p class="mt-3 text-sm {{ $result['is_correct'] ? 'text-emerald-700 dark:text-emerald-300' : 'text-rose-700 dark:text-rose-300' }}">Jawaban Anda: {{ $result['selected_option']->option_text }} — {{ $result['is_correct'] ? 'Benar' : 'Belum tepat' }}</p>
                    @unless ($result['is_correct'])
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Jawaban yang benar: {{ $result['correct_option']->option_text }}</p>
                    @endunless
                    <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $result['quiz']->explanation }}</p>
                </section>
            @endforeach
        </div>
        <a class="mt-6 inline-block rounded-xl bg-teal-700 px-5 py-3 font-bold text-white" href="{{ route('quizzes.show', $category) }}">Coba lagi</a>
    </div>
@endsection
