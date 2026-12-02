@extends('layouts.public')

@section('title', 'Penyakit Favorit Saya')
@section('content')
    <header class="max-w-3xl border-b border-slate-200/80 pb-6 dark:border-slate-800">
        <p class="text-sm font-bold uppercase tracking-[0.16em] text-teal-800 dark:text-teal-300">Koleksi pribadi</p>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">Penyakit favorit</h1>
        <p class="mt-3 leading-7 text-slate-600 dark:text-slate-300">Informasi yang Anda simpan agar mudah ditemukan dan dibaca kembali.</p>
    </header>
    @if ($diseases->isEmpty())
        <section class="mx-auto mt-10 max-w-xl rounded-2xl border border-slate-200/80 bg-white px-6 py-10 text-center dark:border-slate-800 dark:bg-slate-900" aria-labelledby="favorit-kosong">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full border border-teal-200 bg-teal-50 text-teal-800 dark:border-teal-900 dark:bg-teal-950 dark:text-teal-300" aria-hidden="true">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 21s-7-4.35-7-10a4 4 0 017-2.65A4 4 0 0119 11c0 5.65-7 10-7 10z"/><path d="M12 9v6m-3-3h6"/></svg>
            </div>
            <h2 id="favorit-kosong" class="mt-5 text-xl font-bold text-slate-900 dark:text-white">Belum ada panduan tersimpan</h2>
            <p class="mx-auto mt-2 max-w-md leading-7 text-slate-600 dark:text-slate-300">Simpan halaman penyakit yang ingin Anda pelajari lagi agar informasi pencegahan dan langkah penting lebih mudah diakses.</p>
            <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                <a class="inline-flex min-h-11 items-center justify-center rounded-lg bg-teal-800 px-5 font-bold text-white hover:bg-teal-900 focus:outline-none focus:ring-2 focus:ring-teal-700 focus:ring-offset-2" href="{{ route('diseases.index') }}">Jelajahi katalog penyakit</a>
                <a class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 px-5 font-bold text-slate-700 hover:border-teal-700 hover:text-teal-800 dark:border-slate-700 dark:text-slate-200" href="{{ route('articles.index') }}">Baca artikel</a>
            </div>
        </section>
    @else
        <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($diseases as $disease)
                @include('public.partials.disease-card', ['disease' => $disease])
            @endforeach
        </div>
        <div class="mt-8">{{ $diseases->links() }}</div>
    @endif
@endsection
