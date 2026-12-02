@extends('layouts.public')

@section('title', 'Tentang CegahSakit')
@section('meta_description', 'Tentang tujuan dan penggunaan informasi kesehatan CegahSakit.')
@section('content')
    <article class="mx-auto max-w-3xl">
        <header class="border-b border-slate-200/80 pb-6 dark:border-slate-800">
            <p class="text-sm font-bold uppercase tracking-[0.16em] text-teal-800 dark:text-teal-300">Tentang kami</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">Edukasi kesehatan yang lebih mudah dipahami</h1>
            <p class="mt-4 text-lg leading-8 text-slate-600 dark:text-slate-300">CegahSakit membantu masyarakat mengenali penyakit dan memahami langkah pencegahan melalui informasi yang jelas dan praktis.</p>
        </header>
        <div class="mt-8 space-y-8">
            <section>
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">Tujuan informasi</h2>
                <p class="mt-3 leading-7 text-slate-600 dark:text-slate-300">Kami menyajikan materi edukasi tentang penyakit, kebiasaan sehat, serta kesehatan masyarakat. Konten dimaksudkan sebagai titik awal untuk belajar dan berdiskusi dengan tenaga kesehatan, bukan untuk mendiagnosis atau menggantikan konsultasi.</p>
            </section>
            <section class="border-t border-slate-200/80 pt-6 dark:border-slate-800">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">Cara menggunakan situs</h2>
                <ul class="mt-3 list-disc space-y-2 pl-5 leading-7 text-slate-600 dark:text-slate-300">
                    <li>Gunakan informasi sebagai edukasi umum, bukan sebagai keputusan pengobatan pribadi.</li>
                    <li>Periksa sumber rujukan yang disertakan dan tanggal pembaruan jika tersedia.</li>
                    <li>Mintalah arahan tenaga kesehatan karena rekomendasi dapat berbeda menurut usia, kondisi, dan pedoman terbaru.</li>
                </ul>
            </section>
        </div>
    </article>
@endsection
