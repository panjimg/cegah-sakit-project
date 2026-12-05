@extends('layouts.admin')

@section('title', $disease->exists ? 'Ubah penyakit' : 'Tambah penyakit')
@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="text-3xl font-extrabold">{{ $disease->exists ? 'Ubah penyakit' : 'Tambah penyakit' }}</h1>
        @php
            $referenceLines = collect($disease->references ?? [])
                ->map(function ($reference) {
                    if (is_array($reference)) {
                        return collect([$reference['title'] ?? null, $reference['url'] ?? null])
                            ->filter(fn ($value) => is_string($value) && trim($value) !== '')
                            ->implode(' - ');
                    }

                    return is_string($reference) ? $reference : '';
                })
                ->filter()
                ->implode("\n");
        @endphp
        <form class="mt-6 space-y-5 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900" method="POST" enctype="multipart/form-data" action="{{ $disease->exists ? route('admin.diseases.update', $disease) : route('admin.diseases.store') }}">
            @csrf
            @if ($disease->exists) @method('PUT') @endif
            <div class="grid gap-5 md:grid-cols-2">
                <div><label class="mb-1 block font-semibold" for="name">Nama penyakit</label><input id="name" name="name" required maxlength="180" value="{{ old('name', $disease->name) }}" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950"></div>
                <div><label class="mb-1 block font-semibold" for="slug">Slug URL</label><input id="slug" name="slug" required maxlength="200" value="{{ old('slug', $disease->slug) }}" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950"></div>
                <div><label class="mb-1 block font-semibold" for="category_id">Kategori</label><select id="category_id" name="category_id" required class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950"><option value="">Pilih kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected((string) old('category_id', $disease->category_id) === (string) $category->id)>{{ $category->name }}</option>@endforeach</select></div>
                <div><label class="mb-1 block font-semibold" for="urgency_level">Urgensi</label><select id="urgency_level" name="urgency_level" required class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950">@foreach (['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi'] as $value => $label)<option value="{{ $value }}" @selected(old('urgency_level', $disease->urgency_level ?: 'sedang') === $value)>{{ $label }}</option>@endforeach</select></div>
            </div>
            <div><label class="mb-1 block font-semibold" for="summary">Ringkasan</label><textarea id="summary" name="summary" rows="3" required maxlength="5000" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950">{{ old('summary', $disease->summary) }}</textarea></div>
            @foreach (['causes' => 'Penyebab', 'transmission' => 'Cara penularan atau faktor risiko', 'symptoms' => 'Gejala umum', 'risk_groups' => 'Kelompok berisiko', 'when_to_see_doctor' => 'Kapan harus ke dokter'] as $field => $label)
                <div><label class="mb-1 block font-semibold" for="{{ $field }}">{{ $label }}</label><textarea id="{{ $field }}" name="{{ $field }}" rows="4" maxlength="10000" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950">{{ old($field, $disease->{$field}) }}</textarea></div>
            @endforeach
            <div><label class="mb-1 block font-semibold" for="references_text">Sumber referensi (satu per baris)</label><textarea id="references_text" name="references_text" rows="4" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950">{{ old('references_text', $referenceLines) }}</textarea></div>
            <div><label class="mb-1 block font-semibold" for="image">Ilustrasi (JPG, PNG, WebP; maks. 3 MB)</label><input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm"><p class="mt-1 text-xs text-slate-500">Gambar tidak boleh berisi informasi pribadi pasien.</p>
                @if ($disease->image)<img class="mt-3 h-24 rounded-lg object-cover" src="{{ asset('storage/'.$disease->image) }}" alt="Ilustrasi {{ $disease->name }}">@endif
            </div>
            <div><label class="mb-1 block font-semibold" for="status">Status</label><select id="status" name="status" required class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950"><option value="draft" @selected(old('status', $disease->status ?: 'draft') === 'draft')>Draf</option><option value="published" @selected(old('status', $disease->status) === 'published')>Terbit</option></select></div>
            <div class="flex flex-wrap gap-3"><button class="rounded-xl bg-teal-700 px-5 py-3 font-bold text-white" type="submit">Simpan penyakit</button><a class="rounded-xl border border-slate-300 px-5 py-3 font-semibold dark:border-slate-700" href="{{ route('admin.diseases.index') }}">Batal</a>@if ($disease->exists)<a class="rounded-xl border border-slate-300 px-5 py-3 font-semibold dark:border-slate-700" href="{{ route('admin.prevention-steps.index') }}">Kelola langkah pencegahan</a>@endif</div>
        </form>
    </div>
@endsection
