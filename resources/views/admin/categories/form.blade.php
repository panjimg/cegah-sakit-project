@extends('layouts.admin')

@section('title', $category->exists ? 'Ubah kategori' : 'Tambah kategori')
@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="text-3xl font-extrabold">{{ $category->exists ? 'Ubah kategori' : 'Tambah kategori' }}</h1>
        <form class="mt-6 space-y-5 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900" method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
            @csrf
            @if ($category->exists) @method('PUT') @endif
            <div><label class="mb-1 block font-semibold" for="name">Nama kategori</label><input id="name" name="name" required maxlength="120" value="{{ old('name', $category->name) }}" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950">@error('name')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror</div>
            <div><label class="mb-1 block font-semibold" for="slug">Slug URL</label><input id="slug" name="slug" required maxlength="140" value="{{ old('slug', $category->slug) }}" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950" placeholder="contoh-kategori">@error('slug')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror</div>
            <div><label class="mb-1 block font-semibold" for="icon">Ikon (opsional)</label><input id="icon" name="icon" maxlength="100" value="{{ old('icon', $category->icon) }}" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950"><p class="mt-1 text-xs text-slate-500">Gunakan karakter teks atau emoji, bukan kode HTML.</p></div>
            <div><label class="mb-1 block font-semibold" for="description">Deskripsi</label><textarea id="description" name="description" rows="4" maxlength="2000" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950">{{ old('description', $category->description) }}</textarea></div>
            <div class="flex gap-3"><button class="rounded-xl bg-teal-700 px-5 py-3 font-bold text-white" type="submit">Simpan</button><a class="rounded-xl border border-slate-300 px-5 py-3 font-semibold dark:border-slate-700" href="{{ route('admin.categories.index') }}">Batal</a></div>
        </form>
    </div>
@endsection
