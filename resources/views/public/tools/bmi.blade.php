@extends('layouts.public')

@section('title', 'Kalkulator BMI')
@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="text-3xl font-extrabold">Kalkulator BMI</h1>
        <p class="mt-3 leading-7 text-slate-600 dark:text-slate-300">Indeks massa tubuh (BMI) adalah perbandingan berat dan tinggi badan. Hasil ini hanya gambaran skrining untuk orang dewasa, bukan diagnosis dan tidak cocok untuk menilai anak, ibu hamil, atau atlet.</p>
        <form id="bmi-form" class="mt-6 space-y-4 rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
            <div><label for="weight" class="mb-1 block font-semibold">Berat badan (kg)</label><input id="weight" type="number" min="1" max="500" step="0.1" required class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950"></div>
            <div><label for="height" class="mb-1 block font-semibold">Tinggi badan (cm)</label><input id="height" type="number" min="50" max="250" step="0.1" required class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-950"></div>
            <button type="submit" class="rounded-xl bg-teal-700 px-5 py-3 font-bold text-white">Hitung BMI</button>
            <p id="bmi-result" class="hidden rounded-xl bg-teal-50 p-4 font-semibold text-teal-950 dark:bg-teal-950 dark:text-teal-100" role="status" aria-live="polite"></p>
        </form>
        <p class="mt-5 text-sm leading-6 text-slate-500 dark:text-slate-400">Kategori BMI dewasa yang ditampilkan adalah perkiraan umum. Penilaian kesehatan perlu mempertimbangkan faktor lain dan dilakukan bersama tenaga kesehatan.</p>
    </div>
@endsection
