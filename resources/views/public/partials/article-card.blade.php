<article class="flex min-h-[13rem] flex-col border-b border-slate-200 py-5 first:pt-0 md:border-b-0 md:border-l md:border-slate-200 md:px-5 md:first:border-l-0 md:first:pl-0 dark:border-slate-800">
    <p class="text-xs font-bold uppercase tracking-[0.14em] text-teal-700 dark:text-teal-300">{{ $article->category->name ?? 'Kesehatan' }}</p>
    <h3 class="mt-2 text-xl font-bold leading-snug text-slate-900 dark:text-white">
        <a class="hover:text-teal-700 dark:hover:text-teal-300" href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
    </h3>
    <p class="mt-3 line-clamp-2 whitespace-pre-line text-sm leading-6 text-slate-600 dark:text-slate-300">{{ strip_tags($article->content) }}</p>
    <a class="mt-auto pt-5 text-sm font-bold text-teal-700 dark:text-teal-300" href="{{ route('articles.show', $article) }}">Baca artikel →</a>
</article>
