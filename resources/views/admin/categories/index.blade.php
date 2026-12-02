@extends('layouts.admin')

@section('title', 'Kategori')
@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4"><h1 class="text-3xl font-extrabold">Kategori</h1><a class="rounded-xl bg-teal-700 px-4 py-2.5 font-bold text-white" href="{{ route('admin.categories.create') }}">Tambah kategori</a></div>
    <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
        <table class="w-full min-w-[42rem] text-left text-sm">
            <thead><tr class="border-b border-slate-200 dark:border-slate-700"><th class="p-3">Nama</th><th class="p-3">Slug</th><th class="p-3">Penyakit / kuis</th><th class="p-3">Aksi</th></tr></thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="border-b border-slate-100 dark:border-slate-800">
                        <td class="p-3">{{ $category->icon }} {{ $category->name }}</td><td class="p-3">{{ $category->slug }}</td><td class="p-3">{{ $category->diseases_count }} / {{ $category->quizzes_count }}</td>
                        <td class="p-3"><div class="flex gap-3"><a class="font-semibold text-teal-700 dark:text-teal-300" href="{{ route('admin.categories.edit', $category) }}">Ubah</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="font-semibold text-rose-700 dark:text-rose-300" type="submit">Hapus</button></form></div></td>
                    </tr>
                @empty
                    <tr><td class="p-4 text-slate-500" colspan="4">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-5">{{ $categories->links() }}</div>
    </div>
@endsection
