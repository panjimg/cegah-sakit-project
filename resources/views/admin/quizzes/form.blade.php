@extends('layouts.admin')

@section('title', $quiz->exists ? 'Ubah kuis' : 'Tambah kuis')
@section('content')
    @php($submittedOptions = old('options'))
    @php($optionValues = is_array($submittedOptions) ? array_map(fn ($option) => $option['option_text'] ?? '', $submittedOptions) : $optionValues)
    <div class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-extrabold">{{ $quiz->exists ? 'Ubah soal kuis' : 'Tambah soal kuis' }}</h1>
        <form class="mt-6 space-y-5 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900" method="POST" action="{{ $quiz->exists ? route('admin.quizzes.update', $quiz) : route('admin.quizzes.store') }}">
            @csrf
            @if ($quiz->exists) @method('PUT') @endif
            <div><label class="mb-1 block font-semibold" for="category_id">Kategori</label><select required id="category_id" name="category_id" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950"><option value="">Pilih kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected((string) old('category_id', $quiz->category_id) === (string) $category->id)>{{ $category->name }}</option>@endforeach</select></div>
            <div><label class="mb-1 block font-semibold" for="question">Pertanyaan</label><textarea required id="question" name="question" rows="3" maxlength="2000" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950">{{ old('question', $quiz->question) }}</textarea></div>
            <fieldset class="space-y-3"><legend class="mb-2 font-semibold">Pilihan jawaban</legend>
                @foreach (range(0, 3) as $index)
                    <div class="flex items-start gap-3">
                        <input required type="radio" name="correct_option" value="{{ $index }}" @checked((string) old('correct_option', $correctOption) === (string) $index) class="mt-3 text-teal-700">
                        <div class="flex-1"><label class="sr-only" for="option-{{ $index }}">Pilihan {{ $index + 1 }}</label><input required id="option-{{ $index }}" name="options[{{ $index }}][option_text]" maxlength="255" value="{{ $optionValues[$index] ?? '' }}" placeholder="Pilihan {{ $index + 1 }}" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950"></div>
                    </div>
                @endforeach
                <p class="text-xs text-slate-500">Pilih tombol di samping satu jawaban yang benar. Minimal dua pilihan harus diisi.</p>
            </fieldset>
            <div><label class="mb-1 block font-semibold" for="explanation">Pembahasan</label><textarea required id="explanation" name="explanation" rows="4" maxlength="5000" class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950">{{ old('explanation', $quiz->explanation) }}</textarea></div>
            <div><label class="mb-1 block font-semibold" for="status">Status</label><select id="status" name="status" required class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950"><option value="draft" @selected(old('status', $quiz->status ?: 'draft') === 'draft')>Draf</option><option value="published" @selected(old('status', $quiz->status) === 'published')>Terbit</option></select></div>
            <div class="flex gap-3"><button class="rounded-xl bg-teal-700 px-5 py-3 font-bold text-white" type="submit">Simpan kuis</button><a class="rounded-xl border border-slate-300 px-5 py-3 font-semibold dark:border-slate-700" href="{{ route('admin.quizzes.index') }}">Batal</a></div>
        </form>
    </div>
@endsection
