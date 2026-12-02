@extends('layouts.admin')

@section('title', 'Kuis')
@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4"><h1 class="text-3xl font-extrabold">Kuis</h1><a class="rounded-xl bg-teal-700 px-4 py-2.5 font-bold text-white" href="{{ route('admin.quizzes.create') }}">Tambah soal</a></div>
    <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
        <table class="w-full min-w-[48rem] text-left text-sm">
            <thead><tr class="border-b border-slate-200 dark:border-slate-700"><th class="p-3">Pertanyaan</th><th class="p-3">Kategori</th><th class="p-3">Opsi</th><th class="p-3">Status</th><th class="p-3">Aksi</th></tr></thead>
            <tbody>
                @forelse ($quizzes as $quiz)
                    <tr class="border-b border-slate-100 dark:border-slate-800"><td class="max-w-md p-3">{{ $quiz->question }}</td><td class="p-3">{{ $quiz->category->name }}</td><td class="p-3">{{ $quiz->options_count }}</td><td class="p-3">{{ $quiz->status === 'published' ? 'Terbit' : 'Draf' }}</td><td class="p-3"><div class="flex gap-3"><a class="font-semibold text-teal-700 dark:text-teal-300" href="{{ route('admin.quizzes.edit', $quiz) }}">Ubah</a><form method="POST" action="{{ route('admin.quizzes.destroy', $quiz) }}">@csrf @method('DELETE')<button class="font-semibold text-rose-700 dark:text-rose-300" type="submit">Hapus</button></form></div></td></tr>
                @empty
                    <tr><td class="p-4 text-slate-500" colspan="5">Belum ada soal kuis.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-5">{{ $quizzes->links() }}</div>
    </div>
@endsection
