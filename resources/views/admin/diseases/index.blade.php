@extends('layouts.admin')

@section('title', 'Penyakit')
@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4"><div><h1 class="text-3xl font-extrabold">Penyakit</h1><p class="mt-1 text-sm text-slate-500">Atur informasi dan status publikasi.</p></div><a class="rounded-xl bg-teal-700 px-4 py-2.5 font-bold text-white" href="{{ route('admin.diseases.create') }}">Tambah penyakit</a></div>
    <div class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
        <table class="w-full min-w-[52rem] text-left text-sm">
            <thead><tr class="border-b border-slate-200 dark:border-slate-700"><th class="p-3">Nama</th><th class="p-3">Kategori</th><th class="p-3">Langkah</th><th class="p-3">Status</th><th class="p-3">Dilihat</th><th class="p-3">Aksi</th></tr></thead>
            <tbody>
                @forelse ($diseases as $disease)
                    <tr class="border-b border-slate-100 dark:border-slate-800">
                        <td class="p-3 font-semibold">{{ $disease->name }}</td><td class="p-3">{{ $disease->category->name }}</td><td class="p-3">{{ $disease->prevention_steps_count }}</td><td class="p-3">{{ $disease->status === 'published' ? 'Terbit' : 'Draf' }}</td><td class="p-3">{{ number_format($disease->views) }}</td>
                        <td class="p-3"><div class="flex gap-3"><a class="font-semibold text-teal-700 dark:text-teal-300" href="{{ route('admin.diseases.edit', $disease) }}">Ubah</a><form method="POST" action="{{ route('admin.diseases.destroy', $disease) }}" onsubmit="return confirm('Hapus penyakit dan langkah pencegahannya?')">@csrf @method('DELETE')<button class="font-semibold text-rose-700 dark:text-rose-300" type="submit">Hapus</button></form></div></td>
                    </tr>
                @empty
                    <tr><td class="p-4 text-slate-500" colspan="6">Belum ada data penyakit.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-5">{{ $diseases->links() }}</div>
    </div>
@endsection
