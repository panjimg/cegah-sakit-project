@extends('layouts.public')

@section('title', 'Artikel dan Tips Kesehatan')
@section('meta_description', 'Artikel singkat tentang kebiasaan sehat dan pencegahan penyakit.')
@section('content')
    <header class="max-w-3xl border-b border-slate-200/80 pb-6 dark:border-slate-800">
        <p class="text-sm font-bold uppercase tracking-[0.16em] text-teal-800 dark:text-teal-300">Ruang baca CegahSakit</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">Artikel dan tips kesehatan</h1>
        <p class="mt-3 max-w-2xl leading-7 text-slate-600 dark:text-slate-300">Panduan praktis berbasis sumber kesehatan tepercaya untuk membantu Anda membangun kebiasaan sehat.</p>
    </header>

    @php
        $featuredArticle = $articles->first();
    @endphp
    @if ($featuredArticle)
        @php
            $featuredWords = str_word_count(strip_tags($featuredArticle->content));
            $featuredMinutes = max(1, (int) ceil($featuredWords / 200));
            $featuredTopic = str_contains($featuredArticle->title, ':')
                ? \Illuminate\Support\Str::before($featuredArticle->title, ':')
                : 'Edukasi kesehatan';
            $featuredHasReferences = str_contains(
                html_entity_decode(strip_tags($featuredArticle->content), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                'Sumber & Referensi Medis'
            );
        @endphp
        <section class="mt-8 grid overflow-hidden rounded-2xl border border-slate-200/80 bg-white md:grid-cols-2 dark:border-slate-800 dark:bg-slate-900" aria-labelledby="artikel-sorotan">
            <div class="flex flex-col justify-center p-6 sm:p-8">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-teal-800 dark:text-teal-300">Artikel sorotan · {{ $featuredTopic }}</p>
                <h2 id="artikel-sorotan" class="mt-3 text-2xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-3xl dark:text-white">
                    <a class="hover:text-teal-800 dark:hover:text-teal-300" href="{{ route('articles.show', $featuredArticle) }}">{{ $featuredArticle->title }}</a>
                </h2>
                <p class="mt-4 line-clamp-4 leading-7 text-slate-600 dark:text-slate-300">{{ \Illuminate\Support\Str::limit(strip_tags($featuredArticle->content), 280) }}</p>
                <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-slate-500 dark:text-slate-400">
                    <span>{{ $featuredArticle->created_at->translatedFormat('d F Y') }}</span>
                    <span>{{ $featuredMinutes }} menit baca</span>
                    @if ($featuredHasReferences)
                        <span class="inline-flex items-center gap-1.5 font-semibold text-teal-800 dark:text-teal-300">
                            <span aria-hidden="true">✓</span> Terverifikasi Referensi Medis
                        </span>
                    @endif
                </div>
                <a class="mt-6 inline-flex min-h-11 w-fit items-center rounded-lg bg-teal-800 px-5 font-bold text-white hover:bg-teal-900 focus:outline-none focus:ring-2 focus:ring-teal-700 focus:ring-offset-2" href="{{ route('articles.show', $featuredArticle) }}">Baca artikel sorotan <span class="ml-2" aria-hidden="true">→</span></a>
            </div>
            <div class="flex min-h-56 items-end border-t border-slate-200/80 bg-[#F3F4EF] p-6 sm:p-8 md:border-l md:border-t-0 dark:border-slate-800 dark:bg-slate-800/60">
                <div class="max-w-sm">
                    <p class="text-sm font-semibold text-slate-500 dark:text-slate-400">Bacaan kesehatan yang bertanggung jawab</p>
                    <p class="mt-2 text-xl font-bold leading-snug text-slate-900 dark:text-white">Informasi untuk membantu Anda mengambil langkah pencegahan yang lebih terarah.</p>
                </div>
            </div>
        </section>
    @endif

    <section class="mt-10" aria-labelledby="artikel-terbaru">
        <div class="flex items-end justify-between border-b border-slate-200/80 pb-3 dark:border-slate-800">
            <h2 id="artikel-terbaru" class="text-xl font-bold text-slate-900 dark:text-white">Bacaan lainnya</h2>
        </div>
        @if ($articles->count() > 1)
            <div class="mt-2 grid gap-x-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($articles->skip(1) as $article)
                    @include('public.partials.article-card', ['article' => $article])
                @endforeach
            </div>
        @elseif (! $featuredArticle)
            <p class="mt-5 rounded-xl border border-slate-200/80 bg-white p-6 text-slate-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">Belum ada artikel yang dipublikasikan.</p>
        @endif
    </section>
    <div class="mt-8">{{ $articles->links() }}</div>
@endsection
