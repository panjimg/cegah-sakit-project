@extends('layouts.public')

@section('title', 'Jadwal Imunisasi Dasar Anak')
@section('meta_description', 'Ringkasan edukasi jadwal imunisasi anak. Cocokkan jadwal dengan Buku KIA dan petugas kesehatan.')
@section('content')
    <article class="mx-auto max-w-4xl">
        <h1 class="text-3xl font-extrabold">Jadwal imunisasi anak</h1>
        <p class="mt-3 leading-7 text-slate-600 dark:text-slate-300">Ringkasan berikut merupakan panduan edukasi umum, bukan catatan imunisasi individual. Jadwal dan ketersediaan dapat berubah mengikuti program nasional dan kondisi daerah. Cocokkan dengan Buku KIA serta petugas puskesmas/dokter.</p>
        <div class="mt-6 hidden overflow-x-auto rounded-xl border border-slate-200 bg-white md:block dark:border-slate-800 dark:bg-slate-900">
            <table class="w-full min-w-[38rem] text-left text-sm">
                <thead class="bg-teal-50 text-teal-950 dark:bg-teal-950 dark:text-teal-100"><tr><th class="p-4">Usia (perkiraan)</th><th class="p-4">Imunisasi yang dapat dijadwalkan</th><th class="p-4">Catatan</th></tr></thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    <tr><td class="p-4 font-semibold">Saat lahir</td><td class="p-4">Hepatitis B dosis lahir; polio dosis lahir sesuai program</td><td class="p-4">Diberikan oleh petugas kesehatan sesuai ketentuan.</td></tr>
                    <tr><td class="p-4 font-semibold">Usia 1 bulan</td><td class="p-4">BCG dan polio lanjutan sesuai jadwal</td><td class="p-4">Waktu dapat disesuaikan bila bayi memiliki kondisi khusus.</td></tr>
                    <tr><td class="p-4 font-semibold">Usia 2–4 bulan</td><td class="p-4">DPT-HB-Hib, polio, PCV, dan rotavirus sesuai jadwal program</td><td class="p-4">Jadwal tiap vaksin tidak selalu sama; tanyakan tanggal berikutnya kepada petugas.</td></tr>
                    <tr><td class="p-4 font-semibold">Usia 9–12 bulan</td><td class="p-4">Campak-rubela (MR), IPV/PCV lanjutan sesuai program</td><td class="p-4">Vaksin JE dapat dianjurkan di wilayah tertentu.</td></tr>
                    <tr><td class="p-4 font-semibold">Usia 18 bulan dan usia sekolah</td><td class="p-4">DPT-HB-Hib/MR lanjutan dan imunisasi sekolah sesuai program</td><td class="p-4">Periksa jadwal nasional dan program daerah yang berlaku.</td></tr>
                </tbody>
            </table>
        </div>
        <ol class="mt-6 grid gap-3 md:hidden" aria-label="Timeline imunisasi">
            @foreach ([['Saat lahir','Hepatitis B dosis lahir; polio dosis lahir sesuai program','Diberikan petugas sesuai ketentuan.'],['Usia 1 bulan','BCG dan polio lanjutan sesuai jadwal','Waktu dapat disesuaikan untuk kondisi khusus.'],['Usia 2–4 bulan','DPT-HB-Hib, polio, PCV, dan rotavirus','Jadwal tiap vaksin dapat berbeda.'],['Usia 9–12 bulan','Campak-rubela, IPV/PCV lanjutan','Vaksin JE dapat dianjurkan di wilayah tertentu.'],['Usia 18 bulan dan usia sekolah','DPT-HB-Hib/MR lanjutan dan imunisasi sekolah','Ikuti program nasional serta jadwal daerah.']] as $item)
                <li class="border-l-4 border-teal-700 bg-white p-4 dark:bg-slate-900">
                    <p class="text-xs font-bold uppercase tracking-[0.12em] text-teal-700">{{ $item[0] }}</p>
                    <h2 class="mt-2 font-bold text-slate-900 dark:text-white">{{ $item[1] }}</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $item[2] }}</p>
                </li>
            @endforeach
        </ol>
        <h2 class="mt-8 text-xl font-bold">Agar jadwal tidak terlewat</h2>
        <ul class="mt-3 list-inside list-disc space-y-2 leading-7 text-slate-600 dark:text-slate-300">
            <li>Simpan Buku KIA dan catat tanggal imunisasi berikutnya.</li>
            <li>Tanyakan kepada puskesmas tentang imunisasi kejar bila ada jadwal terlewat.</li>
            <li>Sampaikan kondisi kesehatan anak kepada petugas sebelum imunisasi.</li>
        </ul>
        <p class="mt-6 rounded-xl bg-amber-50 p-4 text-sm leading-6 text-amber-950 dark:bg-amber-950 dark:text-amber-100">Jadwal ini adalah ringkasan edukasi, bukan pengganti jadwal resmi Kementerian Kesehatan atau saran dokter. Pastikan jadwal terkini dengan puskesmas setempat.</p>
    </article>
@endsection
