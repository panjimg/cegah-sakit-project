@extends('layouts.admin')

@section('title', $article->exists ? 'Ubah artikel' : 'Tambah artikel')
@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="text-3xl font-extrabold">{{ $article->exists ? 'Ubah artikel' : 'Tambah artikel' }}</h1>
        <form class="mt-6 space-y-5 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900" method="POST" enctype="multipart/form-data" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}">
            @csrf
            @if ($article->exists) @method('PUT') @endif
            <div><label class="mb-1 block font-semibold" for="title">Judul</label><input required id="title" name="title" maxlength="200" value="{{ old('title', $article->title) }}" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950"></div>
            <div><label class="mb-1 block font-semibold" for="slug">Slug URL</label><input required id="slug" name="slug" maxlength="220" value="{{ old('slug', $article->slug) }}" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950"></div>
            <div><label class="mb-1 block font-semibold" for="content">Isi artikel</label>
                <input id="content" type="hidden" name="content" value="{{ old('content', $article->content) }}">
                <trix-editor input="content" class="min-h-64 rounded-xl border border-slate-300 bg-white text-slate-900 dark:border-slate-700"></trix-editor>
                <p class="mt-1 text-xs text-slate-500">Format teks akan disaring sebelum disimpan dan ditampilkan.</p>
            </div>
            <div><label class="mb-1 block font-semibold" for="image">Ilustrasi (JPG, PNG, WebP; maks. 3 MB)</label><input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm">@if ($article->image)<img class="mt-3 h-24 rounded-lg object-cover" src="{{ asset('storage/'.$article->image) }}" alt="Ilustrasi {{ $article->title }}">@endif</div>
            <div><label class="mb-1 block font-semibold" for="status">Status</label><select id="status" name="status" required class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950"><option value="draft" @selected(old('status', $article->status ?: 'draft') === 'draft')>Draf</option><option value="published" @selected(old('status', $article->status) === 'published')>Terbit</option></select></div>
            <div class="flex gap-3"><button class="rounded-xl bg-teal-700 px-5 py-3 font-bold text-white" type="submit">Simpan artikel</button><a class="rounded-xl border border-slate-300 px-5 py-3 font-semibold dark:border-slate-700" href="{{ route('admin.articles.index') }}">Batal</a></div>
        </form>
    </div>
@endsection
