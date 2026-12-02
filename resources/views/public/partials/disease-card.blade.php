<article class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
    <p class="text-xs font-bold uppercase tracking-wide text-teal-700 dark:text-teal-300">{{ $disease->category->name }}</p>
    <h3 class="mt-2 text-lg font-bold"><a class="hover:text-teal-700 dark:hover:text-teal-300" href="{{ route('diseases.show', $disease) }}">{{ $disease->name }}</a></h3>
    <p class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $disease->summary }}</p>
    <a class="mt-4 inline-block text-sm font-semibold text-teal-700 dark:text-teal-300" href="{{ route('diseases.show', $disease) }}">Baca pencegahan →</a>
</article>
