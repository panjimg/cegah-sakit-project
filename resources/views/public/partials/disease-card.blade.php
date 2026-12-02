<article class="group relative flex min-h-[15rem] flex-col rounded-xl border border-slate-200/80 bg-white p-5 transition-colors hover:border-teal-300 dark:border-slate-800 dark:bg-slate-900">
    <p class="text-xs font-bold uppercase tracking-[0.14em] text-teal-700 dark:text-teal-300">{{ $disease->category->name }}</p>
    <h3 class="mt-3 text-xl font-bold leading-snug text-slate-900 dark:text-white">
        <a class="before:absolute before:inset-0" href="{{ route('diseases.show', $disease) }}">{{ $disease->name }}</a>
    </h3>
    <p class="mt-3 line-clamp-2 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $disease->summary }}</p>
    <div class="mt-auto flex items-center justify-between pt-5 text-xs font-medium text-slate-500 dark:text-slate-400">
        <span>{{ $disease->preventionSteps->count() }} langkah pencegahan</span>
        <span class="font-bold text-teal-700 dark:text-teal-300" aria-hidden="true">Baca →</span>
    </div>
</article>
