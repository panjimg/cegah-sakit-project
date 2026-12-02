@extends('layouts.public')

@section('title', 'Disclaimer Medis')
@section('meta_description', 'Batasan penggunaan informasi edukasi kesehatan CegahSakit.')
@section('content')
    <article class="mx-auto max-w-3xl">
        <header class="border-b border-slate-200/80 pb-6 dark:border-slate-800">
            <p class="text-sm font-bold uppercase tracking-[0.16em] text-teal-800 dark:text-teal-300">Informasi penting</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">Disclaimer medis</h1>
            <p class="mt-4 leading-7 text-slate-600 dark:text-slate-300">Baca batasan penggunaan informasi sebelum menjadikannya bahan pertimbangan kesehatan.</p>
        </header>
        <div class="mt-8 space-y-7">
            <section class="border-l-4 border-amber-600 bg-amber-50/60 px-5 py-5 text-amber-950 dark:bg-amber-950/40 dark:text-amber-100" role="note" aria-labelledby="peringatan-medis">
                <h2 id="peringatan-medis" class="text-lg font-bold">Peringatan medis</h2>
                <p class="mt-2 leading-7">Seluruh konten di situs ini disediakan untuk edukasi umum. Konten bukan diagnosis, konsultasi, atau rekomendasi pengobatan dan tidak menggantikan pemeriksaan oleh dokter atau tenaga kesehatan yang berwenang.</p>
            </section>
            <section>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Gunakan pertimbangan tenaga kesehatan</h2>
                <p class="mt-2 leading-7 text-slate-600 dark:text-slate-300">Bukti ilmiah dan pedoman resmi dapat berubah. Keadaan setiap orang berbeda menurut usia, riwayat kesehatan, obat yang digunakan, dan faktor lainnya. Konsultasikan pertanyaan pribadi dengan tenaga kesehatan dan jangan mengubah atau menghentikan pengobatan berdasarkan informasi di situs ini.</p>
            </section>
            <section class="border-t border-slate-200/80 pt-6 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Keadaan darurat</h2>
                <p class="mt-2 leading-7 text-slate-600 dark:text-slate-300">Jangan menunda mencari pertolongan karena informasi yang dibaca di situs ini. Jika terjadi keadaan darurat, segera hubungi layanan darurat atau fasilitas kesehatan terdekat.</p>
            </section>
        </div>
    </article>
@endsection
