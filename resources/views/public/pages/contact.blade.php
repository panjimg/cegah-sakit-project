@extends('layouts.public')

@section('title', 'Kontak')
@section('content')
    <article class="mx-auto max-w-3xl">
        <h1 class="text-3xl font-extrabold">Kontak</h1>
        <p class="mt-4 leading-8 text-slate-600 dark:text-slate-300">Untuk pertanyaan atau masukan tentang situs, hubungi pengelola melalui alamat email berikut:</p>
        @if (config('app.contact_email'))
            <p class="mt-4"><a class="font-semibold text-teal-700 underline dark:text-teal-300" href="mailto:{{ config('app.contact_email') }}">{{ config('app.contact_email') }}</a></p>
        @else
            <p class="mt-4 rounded-xl bg-amber-50 p-4 text-sm text-amber-950 dark:bg-amber-950 dark:text-amber-100">Alamat kontak belum dikonfigurasi. Pengelola dapat mengatur variabel <code>CONTACT_EMAIL</code> pada konfigurasi lingkungan.</p>
        @endif
        <p class="mt-6 leading-8 text-slate-600 dark:text-slate-300">Jika membutuhkan saran medis atau mengalami kondisi darurat, jangan gunakan formulir/situs ini; hubungi fasilitas kesehatan atau layanan darurat setempat.</p>
    </article>
@endsection
