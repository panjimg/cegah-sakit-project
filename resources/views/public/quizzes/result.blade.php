@extends('layouts.public')

@section('title', 'Hasil Kuis '.$category->name)
@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-extrabold">Hasil kuis: {{ $category->name }}</h1>
        @php($percentage = $total > 0 ? round(($score / $total) * 100) : 0)
        <section class="mt-6 grid gap-6 rounded-xl border border-slate-200 bg-white p-6 sm:grid-cols-[8rem_1fr] sm:items-center dark:border-slate-800 dark:bg-slate-900">
            <div class="relative flex h-32 w-32 items-center justify-center rounded-full" style="background: conic-gradient(#0f766e {{ $percentage }}%, #e2e8f0 {{ $percentage }}% 100%)">
                <div class="flex h-24 w-24 items-center justify-center rounded-full bg-white text-center dark:bg-slate-900"><div><strong class="text-2xl">{{ $percentage }}%</strong><span class="block text-xs text-slate-500">nilai kuis</span></div></div>
            </div>
            <div><p class="text-sm font-bold uppercase tracking-[0.12em] text-teal-700">Skor Anda</p><p class="mt-1 text-2xl font-extrabold">{{ $score }} dari {{ $total }} jawaban benar</p><p class="mt-1 text-sm font-semibold text-slate-700 dark:text-slate-200">Skor Anda: {{ $score }} dari {{ $total }}</p><p class="mt-2 max-w-[65ch] leading-7 text-slate-600 dark:text-slate-300">{{ $percentage >= 80 ? 'Pemahaman Anda sudah kuat. Tetap terapkan langkah pencegahan dalam kehidupan sehari-hari.' : ($percentage >= 50 ? 'Dasar yang baik sudah ada. Pelajari kembali bagian yang belum tepat sebelum mengambil keputusan kesehatan.' : 'Bacaan tambahan dapat membantu memahami topik ini. Gunakan pembahasan di bawah sebagai panduan belajar.') }}</p></div>
        </section>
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
        <section class="mt-8 border-t border-slate-200 pt-6 dark:border-slate-800">
            <h2 class="text-xl font-bold">Pelajari lagi topik terkait</h2>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                <a class="flex min-h-16 items-center justify-between rounded-lg border border-slate-200 bg-white px-5 font-bold hover:border-teal-400 dark:border-slate-800 dark:bg-slate-900" href="{{ route('diseases.index', ['category' => $category->slug]) }}"><span>Penyakit terkait</span><span aria-hidden="true">→</span></a>
                <a class="flex min-h-16 items-center justify-between rounded-lg border border-slate-200 bg-white px-5 font-bold hover:border-teal-400 dark:border-slate-800 dark:bg-slate-900" href="{{ route('articles.index') }}"><span>Artikel pendukung</span><span aria-hidden="true">→</span></a>
            </div>
        </section>
        <a class="mt-6 inline-flex min-h-12 items-center rounded-lg bg-teal-700 px-5 font-bold text-white" href="{{ route('quizzes.show', $category) }}">Coba lagi</a>
    </div>
@endsection
