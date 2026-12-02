<article class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
    <h3 class="text-lg font-bold"><a class="hover:text-teal-700 dark:hover:text-teal-300" href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h3>
    <p class="mt-2 line-clamp-3 whitespace-pre-line text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $article->content }}</p>
    <a class="mt-4 inline-block text-sm font-semibold text-teal-700 dark:text-teal-300" href="{{ route('articles.show', $article) }}">Baca artikel →</a>
</article>
