@extends('layouts.public')

@section('title', 'Kontak CegahSakit')
@section('meta_description', 'Hubungi pengelola CegahSakit untuk masukan tentang situs.')
@section('content')
    <article class="mx-auto max-w-3xl">
        <header class="border-b border-slate-200/80 pb-6 dark:border-slate-800">
            <p class="text-sm font-bold uppercase tracking-[0.16em] text-teal-800 dark:text-teal-300">Hubungi pengelola</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">Kontak</h1>
            <p class="mt-4 text-lg leading-8 text-slate-600 dark:text-slate-300">Kami menyambut pertanyaan dan masukan yang membantu meningkatkan informasi di situs.</p>
        </header>
        <section class="mt-8 rounded-xl border border-slate-200/80 bg-white p-5 sm:p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Pertanyaan tentang situs</h2>
            @if (config('app.contact_email'))
                <p class="mt-2 leading-7 text-slate-600 dark:text-slate-300">Kirim pesan kepada pengelola melalui alamat email berikut:</p>
                <p class="mt-3"><a class="font-semibold text-teal-800 underline decoration-teal-300 underline-offset-4 hover:text-teal-950 dark:text-teal-300" href="mailto:{{ config('app.contact_email') }}">{{ config('app.contact_email') }}</a></p>
            @else
                <p class="mt-3 rounded-lg border-l-4 border-amber-600 bg-amber-50/60 p-4 text-sm leading-6 text-amber-950 dark:bg-amber-950/40 dark:text-amber-100">Alamat kontak belum dikonfigurasi. Pengelola dapat mengatur variabel <code class="rounded bg-amber-100 px-1 dark:bg-amber-900">CONTACT_EMAIL</code> pada konfigurasi lingkungan.</p>
            @endif
        </section>
        <p class="mt-6 border-t border-slate-200/80 pt-6 leading-7 text-slate-600 dark:border-slate-800 dark:text-slate-300">Email ini bukan layanan konsultasi medis. Jika membutuhkan saran kesehatan atau mengalami kondisi darurat, hubungi tenaga kesehatan, fasilitas kesehatan, atau layanan darurat setempat.</p>
    </article>
@endsection
