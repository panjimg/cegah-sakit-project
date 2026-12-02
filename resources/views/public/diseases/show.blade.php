@extends('layouts.public')

@section('title', $disease->name.' - Pencegahan dan Informasi')
@section('meta_description', \Illuminate\Support\Str::limit($disease->summary, 155))

@section('content')
    <nav aria-label="Breadcrumb" class="text-sm text-slate-500 dark:text-slate-400">
        <a class="hover:text-teal-700" href="{{ route('home') }}">Beranda</a> /
        <a class="hover:text-teal-700" href="{{ route('diseases.index') }}">Penyakit</a> /
        <span>{{ $disease->name }}</span>
    </nav>
    <article class="mt-5">
        <header class="border-b border-slate-200 pb-7 dark:border-slate-800">
            <div class="max-w-[70ch]">
                <p class="text-sm font-bold uppercase tracking-wider text-teal-700 dark:text-teal-300">{{ $disease->category->name }}</p>
                <h1 class="mt-2 text-4xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-5xl dark:text-white">{{ $disease->name }}</h1>
                <p class="mt-4 text-lg leading-8 text-slate-600 dark:text-slate-300">{{ $disease->summary }}</p>
                <p class="mt-4 text-xs text-slate-500 dark:text-slate-400">Diperbarui {{ $disease->updated_at->translatedFormat('d F Y') }} · {{ number_format($disease->views) }} kali dibaca</p>
            </div>
        </header>

        <div class="mt-6 rounded-lg border border-slate-200 bg-white px-5 py-4 dark:border-slate-800 dark:bg-slate-900">
            <span class="text-sm font-semibold">Tingkat urgensi:</span>
            @php($urgencyStyles = ['rendah' => 'bg-emerald-100 text-emerald-900 dark:bg-emerald-950 dark:text-emerald-200', 'sedang' => 'bg-amber-100 text-amber-900 dark:bg-amber-950 dark:text-amber-200', 'tinggi' => 'bg-rose-100 text-rose-900 dark:bg-rose-950 dark:text-rose-200'])
            <span class="ml-2 inline-flex rounded-full px-3 py-1 text-sm font-bold {{ $urgencyStyles[$disease->urgency_level] ?? $urgencyStyles['sedang'] }}">{{ ucfirst($disease->urgency_level) }}</span>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Label ini membantu memahami prioritas membaca informasi, bukan penilaian tingkat keparahan kondisi seseorang.</p>
        </div>

        <div class="mt-8 grid items-start gap-8 lg:grid-cols-[minmax(0,7fr)_minmax(15rem,3fr)]">
            <div class="min-w-0 space-y-10">
                @if ($disease->symptoms)
                    <section id="gejala" data-toc-section class="scroll-mt-24">
                        <h2 class="border-b border-slate-200 pb-3 text-2xl font-bold text-slate-900 dark:border-slate-800 dark:text-white">Gejala</h2>
                        <p class="mt-4 max-w-[65ch] whitespace-pre-line leading-8 text-slate-700 dark:text-slate-300">{{ $disease->symptoms }}</p>
                    </section>
                @endif
                @if ($disease->causes)
                    <section id="penyebab" data-toc-section class="scroll-mt-24">
                        <h2 class="border-b border-slate-200 pb-3 text-2xl font-bold text-slate-900 dark:border-slate-800 dark:text-white">Penyebab</h2>
                        <p class="mt-4 max-w-[65ch] whitespace-pre-line leading-8 text-slate-700 dark:text-slate-300">{{ $disease->causes }}</p>
                    </section>
                @endif
                @if ($disease->transmission)
                    <section class="scroll-mt-24">
                        <h2 class="border-b border-slate-200 pb-3 text-2xl font-bold text-slate-900 dark:border-slate-800 dark:text-white">Penularan atau faktor risiko</h2>
                        <p class="mt-4 max-w-[65ch] whitespace-pre-line leading-8 text-slate-700 dark:text-slate-300">{{ $disease->transmission }}</p>
                    </section>
                @endif
                @if ($disease->risk_groups)
                    <section class="scroll-mt-24">
                        <h2 class="border-b border-slate-200 pb-3 text-2xl font-bold text-slate-900 dark:border-slate-800 dark:text-white">Kelompok yang berisiko</h2>
                        <p class="mt-4 max-w-[65ch] whitespace-pre-line leading-8 text-slate-700 dark:text-slate-300">{{ $disease->risk_groups }}</p>
                    </section>
                @endif
                @if ($disease->when_to_see_doctor)
                    <section id="darurat" data-toc-section class="scroll-mt-24">
                        <div class="border-l-4 border-amber-600 bg-amber-50/70 px-5 py-5 dark:bg-amber-950/50">
                            <h2 class="text-xl font-bold text-amber-950 dark:text-amber-100">Kapan harus ke dokter?</h2>
                            <p class="mt-3 max-w-[65ch] whitespace-pre-line leading-7 text-amber-950/90 dark:text-amber-100">{{ $disease->when_to_see_doctor }}</p>
                        </div>
                    </section>
                @endif
                <section id="pencegahan" data-toc-section class="scroll-mt-24">
                    <h2 class="border-b border-slate-200 pb-3 text-2xl font-bold text-slate-900 dark:border-slate-800 dark:text-white">Langkah pencegahan</h2>
                    <ol class="mt-5 space-y-3">
                        @forelse ($disease->preventionSteps as $step)
                            <li>
                                <label class="prevention-check flex cursor-pointer gap-4 rounded-lg border border-slate-200 bg-white p-4 hover:border-teal-300 dark:border-slate-800 dark:bg-slate-900">
                                    <input type="checkbox" class="mt-0.5 h-5 w-5 rounded border-slate-300 text-teal-700 focus:ring-teal-700">
                                    <span class="min-w-0">
                                        <span class="block font-bold text-slate-900 dark:text-white">{{ $loop->iteration }}. {{ $step->title }}</span>
                                        <span class="mt-1 block whitespace-pre-line text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $step->description }}</span>
                                    </span>
                                </label>
                            </li>
                        @empty
                            <li class="text-sm text-slate-600 dark:text-slate-300">Langkah pencegahan sedang disiapkan.</li>
                        @endforelse
                    </ol>
                </section>
            </div>
            <aside class="lg:sticky lg:top-24">
                <div class="rounded-lg border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-slate-500 dark:text-slate-400">Daftar isi</p>
                    <nav class="mt-3 grid gap-1" aria-label="Daftar isi artikel">
                        @if ($disease->symptoms)<a data-toc-link href="#gejala" class="toc-link block min-h-10 rounded-md px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-teal-50 hover:text-teal-800 dark:text-slate-300">Gejala</a>@endif
                        @if ($disease->causes)<a data-toc-link href="#penyebab" class="toc-link block min-h-10 rounded-md px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-teal-50 hover:text-teal-800 dark:text-slate-300">Penyebab</a>@endif
                        @if ($disease->when_to_see_doctor)<a data-toc-link href="#darurat" class="toc-link block min-h-10 rounded-md px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-teal-50 hover:text-teal-800 dark:text-slate-300">Gejala darurat</a>@endif
                        <a data-toc-link href="#pencegahan" class="toc-link block min-h-10 rounded-md px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-teal-50 hover:text-teal-800 dark:text-slate-300">Langkah pencegahan</a>
                        <a data-toc-link href="#kuis-terkait" class="toc-link block min-h-10 rounded-md px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-teal-50 hover:text-teal-800 dark:text-slate-300">Kuis terkait</a>
                    </nav>
                    <div class="mt-5 grid gap-2 border-t border-slate-200 pt-5 dark:border-slate-800">
                        @auth
                            <form method="POST" action="{{ route('favorites.toggle', $disease) }}">
                                @csrf
                                <button class="min-h-11 w-full rounded-lg border border-teal-700 px-4 text-sm font-bold text-teal-800 hover:bg-teal-50 dark:text-teal-200" type="submit">{{ $isFavorite ? 'Hapus dari Favorit' : 'Simpan ke Favorit' }}</button>
                            </form>
                        @else
                            <a class="flex min-h-11 items-center justify-center rounded-lg border border-teal-700 px-4 text-sm font-bold text-teal-800 dark:text-teal-200" href="{{ route('login') }}">Masuk untuk menyimpan</a>
                        @endauth
                        <button type="button" data-share-title="{{ $disease->name }}" class="share-button min-h-11 rounded-lg border border-slate-300 px-4 text-sm font-bold text-slate-700 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">Bagikan</button>
                    </div>
                </div>
                <a id="kuis-terkait" href="{{ route('quizzes.show', $disease->category) }}" class="mt-4 flex min-h-16 items-center justify-between rounded-lg bg-teal-700 px-5 font-bold text-white hover:bg-teal-800">
                    <span>Kuis tentang {{ $disease->category->name }}</span><span aria-hidden="true">→</span>
                </a>
            </aside>
        </div>

        @if ($disease->references)
            <section class="mt-8 rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-xl font-bold">Sumber referensi</h2>
                <ul class="mt-3 list-inside list-disc space-y-2 text-sm text-slate-600 dark:text-slate-300">
                    @foreach ($disease->references as $reference)
                        <li>{{ is_array($reference) ? ($reference['title'] ?? json_encode($reference)) : $reference }}</li>
                    @endforeach
                </ul>
            </section>
        @endif
        <p class="mt-8 rounded-xl bg-amber-50 p-4 text-sm leading-6 text-amber-950 dark:bg-amber-950 dark:text-amber-100">Informasi ini untuk edukasi dan tidak menggantikan pemeriksaan atau saran dokter. Jika mengalami gejala yang mengkhawatirkan, hubungi tenaga kesehatan.</p>
    </article>
@endsection
