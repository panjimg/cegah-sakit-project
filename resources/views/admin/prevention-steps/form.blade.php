@extends('layouts.admin')

@section('title', $step->exists ? 'Ubah langkah' : 'Tambah langkah')
@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="text-3xl font-extrabold">{{ $step->exists ? 'Ubah langkah pencegahan' : 'Tambah langkah pencegahan' }}</h1>
        <form class="mt-6 space-y-5 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900" method="POST" action="{{ $step->exists ? route('admin.prevention-steps.update', $step) : route('admin.prevention-steps.store') }}">
            @csrf
            @if ($step->exists) @method('PUT') @endif
            <div><label class="mb-1 block font-semibold" for="disease_id">Penyakit</label><select required id="disease_id" name="disease_id" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950"><option value="">Pilih penyakit</option>@foreach ($diseases as $disease)<option value="{{ $disease->id }}" @selected((string) old('disease_id', $step->disease_id) === (string) $disease->id)>{{ $disease->name }}</option>@endforeach</select></div>
            <div><label class="mb-1 block font-semibold" for="step_order">Urutan</label><input required id="step_order" name="step_order" type="number" min="1" max="100" value="{{ old('step_order', $step->step_order ?: 1) }}" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950"></div>
            <div><label class="mb-1 block font-semibold" for="title">Judul</label><input required id="title" name="title" maxlength="180" value="{{ old('title', $step->title) }}" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950"></div>
            <div><label class="mb-1 block font-semibold" for="description">Penjelasan</label><textarea required id="description" name="description" rows="5" maxlength="5000" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950">{{ old('description', $step->description) }}</textarea></div>
            <div class="flex gap-3"><button class="rounded-xl bg-teal-700 px-5 py-3 font-bold text-white" type="submit">Simpan</button><a class="rounded-xl border border-slate-300 px-5 py-3 font-semibold dark:border-slate-700" href="{{ route('admin.prevention-steps.index') }}">Batal</a></div>
        </form>
    </div>
@endsection
