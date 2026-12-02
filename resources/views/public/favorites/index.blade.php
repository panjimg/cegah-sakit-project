@extends('layouts.public')

@section('title', 'Penyakit Favorit Saya')
@section('content')
    <h1 class="text-3xl font-extrabold">Penyakit favorit</h1>
    <p class="mt-2 text-slate-600 dark:text-slate-300">Informasi yang Anda simpan untuk dibaca kembali.</p>
    <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($diseases as $disease)
            @include('public.partials.disease-card', ['disease' => $disease])
        @empty
            <p class="rounded-xl bg-white p-6 text-slate-600 dark:bg-slate-900 dark:text-slate-300">Belum ada penyakit yang disimpan sebagai favorit.</p>
        @endforelse
    </div>
    <div class="mt-8">{{ $diseases->links() }}</div>
@endsection
