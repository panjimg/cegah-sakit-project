@php
    $contentForText = preg_replace(
        '/<\/(?:p|li|h[1-6]|div|blockquote|section|tr|td|ul|ol)\s*>|<br\b[^>]*>/i',
        ' ',
        $article->content
    ) ?? $article->content;
    $plainText = html_entity_decode(strip_tags($contentForText), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $plainText = trim(preg_replace('/\s+/u', ' ', $plainText) ?? $plainText);
    $wordCount = str_word_count($plainText);
    $readingMinutes = max(1, (int) ceil($wordCount / 200));
    $topic = str_contains($article->title, ':')
        ? \Illuminate\Support\Str::before($article->title, ':')
        : 'Edukasi kesehatan';
    $hasReferences = str_contains($plainText, 'Sumber & Referensi Medis');
@endphp
<article class="flex min-h-[15rem] flex-col border-b border-slate-200/80 py-5 first:pt-0 md:px-4 md:first:pl-0 dark:border-slate-800">
    <p class="text-xs font-bold uppercase tracking-[0.14em] text-teal-800 dark:text-teal-300">{{ $topic }}</p>
    <h3 class="mt-2 text-lg font-bold leading-snug text-slate-900 dark:text-white">
        <a class="hover:text-teal-800 dark:hover:text-teal-300" href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
    </h3>
    <p class="mt-3 line-clamp-3 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ \Illuminate\Support\Str::limit($plainText, 190) }}</p>
    <div class="mt-auto flex flex-wrap items-center gap-x-3 gap-y-2 pt-5 text-xs text-slate-500 dark:text-slate-400">
        <time datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->translatedFormat('d F Y') }}</time>
        <span aria-hidden="true">·</span>
        <span>{{ $readingMinutes }} menit baca</span>
    </div>
    @if ($hasReferences)
        <p class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-teal-800 dark:text-teal-300"><span aria-hidden="true">✓</span> Terverifikasi Referensi Medis</p>
    @endif
    <a class="mt-3 text-sm font-bold text-teal-800 hover:text-teal-950 dark:text-teal-300" href="{{ route('articles.show', $article) }}">Baca artikel <span aria-hidden="true">→</span></a>
</article>
