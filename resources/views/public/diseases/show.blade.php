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
        <div class="flex flex-col gap-5 md:flex-row md:items-start md:justify-between">
            <div class="max-w-3xl">
                <p class="text-sm font-bold uppercase tracking-wider text-teal-700 dark:text-teal-300">{{ $disease->category->name }}</p>
                <h1 class="mt-2 text-3xl font-extrabold sm:text-4xl">{{ $disease->name }}</h1>
                <p class="mt-4 text-lg leading-8 text-slate-600 dark:text-slate-300">{{ $disease->summary }}</p>
                <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">Diperbarui {{ $disease->updated_at->translatedFormat('d F Y') }} · {{ number_format($disease->views) }} kali dibaca</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @auth
                    <form method="POST" action="{{ route('favorites.toggle', $disease) }}">
                        @csrf
                        <button class="rounded-xl border border-teal-700 px-4 py-2 text-sm font-semibold text-teal-800 hover:bg-teal-50 dark:text-teal-200 dark:hover:bg-teal-950" type="submit">
                            {{ $isFavorite ? 'Hapus favorit' : 'Simpan favorit' }}
                        </button>
                    </form>
                @else
                    <a class="rounded-xl border border-teal-700 px-4 py-2 text-sm font-semibold text-teal-800 dark:text-teal-200" href="{{ route('login') }}">Masuk untuk menyimpan</a>
                @endauth
                <button type="button" data-share-title="{{ $disease->name }}" class="share-button rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold hover:bg-slate-100 dark:border-slate-700 dark:hover:bg-slate-800">Bagikan</button>
            </div>
        </div>

        <div class="mt-8 rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <span class="text-sm font-semibold">Tingkat urgensi informasi:</span>
            @php($urgencyStyles = ['rendah' => 'bg-emerald-100 text-emerald-900 dark:bg-emerald-950 dark:text-emerald-200', 'sedang' => 'bg-amber-100 text-amber-900 dark:bg-amber-950 dark:text-amber-200', 'tinggi' => 'bg-rose-100 text-rose-900 dark:bg-rose-950 dark:text-rose-200'])
            <span class="ml-2 inline-flex rounded-full px-3 py-1 text-sm font-bold {{ $urgencyStyles[$disease->urgency_level] ?? $urgencyStyles['sedang'] }}">{{ ucfirst($disease->urgency_level) }}</span>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Label ini membantu memahami prioritas membaca informasi, bukan penilaian tingkat keparahan kondisi seseorang.</p>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(16rem,1fr)]">
            <div class="space-y-6">
                @foreach ([
                    'Penyebab' => $disease->causes,
                    'Cara penularan atau faktor risiko' => $disease->transmission,
                    'Gejala umum' => $disease->symptoms,
                    'Kelompok yang berisiko' => $disease->risk_groups,
                    'Kapan perlu ke dokter' => $disease->when_to_see_doctor,
                ] as $heading => $body)
                    @if ($body)
                        <section class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                            <h2 class="text-xl font-bold">{{ $heading }}</h2>
                            <p class="mt-3 whitespace-pre-line leading-7 text-slate-600 dark:text-slate-300">{{ $body }}</p>
                        </section>
                    @endif
                @endforeach
            </div>
            <aside class="h-fit rounded-2xl bg-teal-50 p-5 dark:bg-teal-950">
                <h2 class="text-xl font-bold">Langkah pencegahan</h2>
                <ol class="mt-4 space-y-4">
                    @forelse ($disease->preventionSteps as $step)
                        <li class="flex gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-teal-700 text-sm font-bold text-white">{{ $loop->iteration }}</span>
                            <div><h3 class="font-semibold">{{ $step->title }}</h3><p class="mt-1 whitespace-pre-line text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $step->description }}</p></div>
                        </li>
                    @empty
                        <li class="text-sm text-slate-600 dark:text-slate-300">Langkah pencegahan sedang disiapkan.</li>
                    @endforelse
                </ol>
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
