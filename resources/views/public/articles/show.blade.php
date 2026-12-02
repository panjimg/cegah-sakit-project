@extends('layouts.public')

@section('title', $article->title)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($article->content), 155))
@section('content')
    @php
        $wordCount = str_word_count(strip_tags($article->content));
        $readingMinutes = max(1, (int) ceil($wordCount / 200));
        $contentParts = preg_split('/<h3>Sumber\s*&amp;\s*Referensi Medis<\/h3>/i', $article->content, 2);
    @endphp
    <article class="mx-auto max-w-3xl">
        <nav aria-label="Breadcrumb" class="text-sm text-slate-500 dark:text-slate-400">
            <a class="hover:text-teal-800" href="{{ route('home') }}">Beranda</a>
            <span class="px-1" aria-hidden="true">/</span>
            <a class="hover:text-teal-800" href="{{ route('articles.index') }}">Artikel</a>
            <span class="px-1" aria-hidden="true">/</span>
            <span aria-current="page">{{ \Illuminate\Support\Str::limit($article->title, 55) }}</span>
        </nav>

        <header class="mt-5 border-b border-slate-200/80 pb-6 dark:border-slate-800">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-teal-800 dark:text-teal-300">
                {{ str_contains($article->title, ':') ? \Illuminate\Support\Str::before($article->title, ':') : 'Edukasi kesehatan' }}
            </p>
            <h1 class="mt-2 text-3xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-4xl dark:text-white">{{ $article->title }}</h1>
            <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-slate-500 dark:text-slate-400">
                <time datetime="{{ $article->created_at->toDateString() }}">Diterbitkan {{ $article->created_at->translatedFormat('d F Y') }}</time>
                <span>{{ $readingMinutes }} menit baca</span>
                <button type="button" data-copy-article-link data-url="{{ route('articles.show', $article) }}" class="inline-flex min-h-10 items-center rounded-lg border border-slate-300 px-3 font-semibold text-slate-700 hover:border-teal-700 hover:text-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-700 dark:border-slate-700 dark:text-slate-200">
                    Salin tautan
                </button>
                <span data-copy-status role="status" aria-live="polite"></span>
            </div>
        </header>

        <div class="prose prose-slate mt-8 max-w-none text-base leading-relaxed sm:text-lg sm:leading-relaxed dark:prose-invert">
            {!! $contentParts[0] !!}
        </div>

        @if (isset($contentParts[1]))
            <section aria-labelledby="referensi-medis" class="mt-8 rounded-xl border border-slate-200 bg-slate-50 p-5 text-sm text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">
                <h2 id="referensi-medis" class="text-base font-bold text-slate-900 dark:text-white">Sumber &amp; Referensi Medis</h2>
                <div class="prose prose-slate mt-3 max-w-none text-sm prose-a:break-all prose-a:font-medium prose-a:text-teal-800 dark:prose-invert dark:prose-a:text-teal-300">
                    {!! $contentParts[1] !!}
                </div>
            </section>
        @endif
    </article>

    @if ($relatedArticles->isNotEmpty())
        <section class="mx-auto mt-12 max-w-3xl border-t border-slate-200/80 pt-7 dark:border-slate-800" aria-labelledby="artikel-terkait">
            <h2 id="artikel-terkait" class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Baca juga</h2>
            <div class="mt-2 grid gap-5 sm:grid-cols-2">
                @foreach ($relatedArticles as $relatedArticle)
                    @include('public.partials.article-card', ['article' => $relatedArticle])
                @endforeach
            </div>
        </section>
    @endif

    <p class="mx-auto mt-10 max-w-3xl border-l-4 border-slate-300 pl-4 text-sm leading-6 text-slate-600 dark:border-slate-700 dark:text-slate-400">
        Informasi ini untuk edukasi dan bukan pengganti diagnosis atau saran tenaga kesehatan. Untuk kondisi pribadi, konsultasikan dengan fasilitas kesehatan.
    </p>

    <script>
        document.querySelector('[data-copy-article-link]')?.addEventListener('click', async (event) => {
            const button = event.currentTarget;
            const status = document.querySelector('[data-copy-status]');

            try {
                await navigator.clipboard.writeText(button.dataset.url);
                status.textContent = 'Tautan berhasil disalin.';
            } catch {
                window.prompt('Salin tautan artikel ini:', button.dataset.url);
                status.textContent = 'Silakan salin tautan dari kotak dialog.';
            }
        });
    </script>
@endsection
