@extends('layouts.admin')

@section('title', 'Artikel')
@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4"><h1 class="text-3xl font-extrabold">Artikel</h1><a class="rounded-xl bg-teal-700 px-4 py-2.5 font-bold text-white" href="{{ route('admin.articles.create') }}">Tambah artikel</a></div>
    <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
        <table class="w-full min-w-[48rem] text-left text-sm">
            <thead><tr class="border-b border-slate-200 dark:border-slate-700"><th class="p-3">Judul</th><th class="p-3">Slug</th><th class="p-3">Status</th><th class="p-3">Diperbarui</th><th class="p-3">Aksi</th></tr></thead>
            <tbody>
                @forelse ($articles as $article)
                    <tr class="border-b border-slate-100 dark:border-slate-800"><td class="p-3 font-semibold">{{ $article->title }}</td><td class="p-3">{{ $article->slug }}</td><td class="p-3">{{ $article->status === 'published' ? 'Terbit' : 'Draf' }}</td><td class="p-3">{{ $article->updated_at->translatedFormat('d M Y') }}</td><td class="p-3"><div class="flex gap-3"><a class="font-semibold text-teal-700 dark:text-teal-300" href="{{ route('admin.articles.edit', $article) }}">Ubah</a><form method="POST" action="{{ route('admin.articles.destroy', $article) }}">@csrf @method('DELETE')<button class="font-semibold text-rose-700 dark:text-rose-300" type="submit">Hapus</button></form></div></td></tr>
                @empty
                    <tr><td class="p-4 text-slate-500" colspan="5">Belum ada artikel.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-5">{{ $articles->links() }}</div>
    </div>
@endsection
