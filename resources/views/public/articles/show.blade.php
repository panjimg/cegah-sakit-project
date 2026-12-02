@extends('layouts.public')

@section('title', $article->title)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($article->content), 155))
@section('content')
    <article class="mx-auto max-w-3xl">
        <a class="text-sm font-semibold text-teal-700 dark:text-teal-300" href="{{ route('articles.index') }}">← Semua artikel</a>
        <h1 class="mt-4 text-3xl font-extrabold sm:text-4xl">{{ $article->title }}</h1>
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Diperbarui {{ $article->updated_at->translatedFormat('d F Y') }}</p>
        <div class="prose prose-slate mt-8 max-w-none whitespace-pre-line leading-8 dark:prose-invert">{!! $article->content !!}</div>
    </article>
@endsection
