@extends('layouts.public')

@section('title', 'Kuis '.$category->name)
@section('content')
    <div class="mx-auto max-w-3xl">
        <a class="text-sm font-semibold text-teal-700 dark:text-teal-300" href="{{ route('quizzes.index') }}">← Semua topik kuis</a>
        <h1 class="mt-3 text-3xl font-extrabold">Kuis: {{ $category->name }}</h1>
        @if ($quizzes->isNotEmpty())
            <p class="mt-2 text-slate-600 dark:text-slate-300">{{ $quizzes->count() }} soal. Pilih satu jawaban terbaik untuk setiap soal.</p>
            <form method="POST" action="{{ route('quizzes.submit', $category) }}" class="mt-6 space-y-5">
                @csrf
                @error('answers')<p class="rounded-lg bg-rose-50 p-3 text-rose-800">{{ $message }}</p>@enderror
                @foreach ($quizzes as $quiz)
                    <fieldset class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                        <legend class="px-1 text-lg font-bold">{{ $loop->iteration }}. {{ $quiz->question }}</legend>
                        <div class="mt-4 space-y-3">
                            @foreach ($quiz->options as $option)
                                <label class="flex cursor-pointer gap-3 rounded-xl border border-slate-200 p-3 hover:border-teal-400 dark:border-slate-700">
                                    <input required type="radio" name="answers[{{ $quiz->id }}]" value="{{ $option->id }}" class="mt-1 text-teal-700 focus:ring-teal-600">
                                    <span>{{ $option->option_text }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
                <button class="rounded-xl bg-teal-700 px-6 py-3 font-bold text-white hover:bg-teal-800" type="submit">Lihat nilai dan pembahasan</button>
            </form>
        @else
            <p class="mt-5 rounded-xl bg-white p-5 text-slate-600 dark:bg-slate-900 dark:text-slate-300">Belum ada soal kuis yang dipublikasikan untuk kategori ini.</p>
        @endif
    </div>
@endsection
