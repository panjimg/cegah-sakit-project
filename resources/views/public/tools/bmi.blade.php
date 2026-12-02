@extends('layouts.public')

@section('title', 'Kalkulator BMI')
@section('content')
    <div class="mx-auto max-w-3xl">
        <p class="text-sm font-bold uppercase tracking-[0.14em] text-teal-700">Alat kesehatan</p>
        <h1 class="mt-2 text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">Kalkulator BMI</h1>
        <p class="mt-3 max-w-[65ch] leading-7 text-slate-600 dark:text-slate-300">Indeks massa tubuh (BMI) adalah perbandingan berat dan tinggi badan. Hasil ini hanya gambaran skrining untuk orang dewasa, bukan diagnosis.</p>
        <form id="bmi-form" class="mt-7 rounded-xl border border-slate-200 bg-white p-5 sm:p-7 dark:border-slate-800 dark:bg-slate-900">
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label for="weight" class="mb-2 block text-sm font-bold">Berat badan</label><div class="relative"><input id="weight" name="weight" type="number" min="1" max="500" step="0.1" required class="min-h-12 w-full rounded-lg border-slate-300 pr-14 dark:border-slate-700 dark:bg-slate-950"><span class="absolute right-4 top-3 text-sm font-bold text-slate-500">kg</span></div></div>
                <div><label for="height" class="mb-2 block text-sm font-bold">Tinggi badan</label><div class="relative"><input id="height" name="height" type="number" min="50" max="250" step="0.1" required class="min-h-12 w-full rounded-lg border-slate-300 pr-14 dark:border-slate-700 dark:bg-slate-950"><span class="absolute right-4 top-3 text-sm font-bold text-slate-500">cm</span></div></div>
            </div>
            <button type="submit" class="mt-5 min-h-12 rounded-lg bg-teal-700 px-6 font-bold text-white hover:bg-teal-800">Hitung BMI</button>
            <p id="bmi-result" class="mt-5 hidden rounded-lg border-l-4 border-teal-700 bg-teal-50 p-4 font-semibold text-teal-950 dark:bg-teal-950 dark:text-teal-100" role="status" aria-live="polite"></p>
            <div class="mt-7">
                <p class="mb-2 text-sm font-bold">Rentang BMI dewasa</p>
                <div class="grid grid-cols-4 overflow-hidden rounded-md text-center text-xs font-semibold text-slate-800">
                    <span class="bg-sky-100 py-2">&lt;18,5</span><span class="bg-emerald-100 py-2">18,5–24,9</span><span class="bg-amber-100 py-2">25–29,9</span><span class="bg-rose-100 py-2">≥30</span>
                </div>
                <div class="mt-1 flex justify-between text-xs text-slate-500"><span>Kurang</span><span>Umum</span><span>Tinggi</span><span>Sangat tinggi</span></div>
            </div>
        </form>
        <p class="mt-5 text-sm leading-6 text-slate-500 dark:text-slate-400">Kategori BMI dewasa yang ditampilkan adalah perkiraan umum. Penilaian kesehatan perlu mempertimbangkan faktor lain dan dilakukan bersama tenaga kesehatan.</p>
    </div>
@endsection
