@extends('layouts.public')

@section('title', 'Artikel dan Tips Kesehatan')
@section('meta_description', 'Artikel singkat tentang kebiasaan sehat dan pencegahan penyakit.')
@section('content')
    <h1 class="text-3xl font-extrabold">Artikel dan tips kesehatan</h1>
    <p class="mt-2 text-slate-600 dark:text-slate-300">Bacaan praktis untuk mendukung kebiasaan sehat sehari-hari.</p>
    <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($articles as $article)
            @include('public.partials.article-card', ['article' => $article])
        @empty
            <p class="text-slate-600 dark:text-slate-300">Belum ada artikel yang dipublikasikan.</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $articles->links() }}</div>
@endsection
