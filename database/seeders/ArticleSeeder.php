<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Services\HtmlContentSanitizer;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Kebiasaan sederhana untuk mencegah infeksi saluran napas',
                'slug' => 'kebiasaan-mencegah-infeksi-saluran-napas',
                'content' => '<p>Ventilasi yang baik membantu mengurangi penumpukan partikel pernapasan di dalam ruangan. Buka jendela bila aman dan upayakan sirkulasi udara di ruang bersama.</p><p>Cuci tangan dengan sabun, tutup batuk dan bersin, serta batasi kontak dekat saat sedang sakit. Tanyakan imunisasi yang dianjurkan sesuai usia dan kondisi kesehatan kepada tenaga kesehatan.</p><p>Bayi, lansia, ibu hamil, dan orang dengan penyakit kronis perlu perhatian lebih. Sulit bernapas atau kondisi yang memburuk cepat perlu segera dinilai oleh tenaga kesehatan.</p>',
                'references' => [
                    ['WHO — Tuberculosis', 'https://www.who.int/news-room/fact-sheets/detail/tuberculosis'],
                    ['CDC — Preventing respiratory illnesses', 'https://www.cdc.gov/respiratory-viruses/prevention/index.html'],
                ],
            ],
            [
                'title' => 'Menjaga keamanan air dan makanan di rumah',
                'slug' => 'menjaga-keamanan-air-dan-makanan',
                'content' => '<p>Pilih air minum yang aman dan simpan dalam wadah bersih tertutup. Cuci tangan dengan sabun setelah dari toilet serta sebelum menyiapkan dan menyantap makanan.</p><p>Pisahkan bahan mentah dari makanan siap santap. Cuci bahan pangan dengan air aman dan masak hingga matang. Gunakan jamban sehat agar tinja tidak mencemari sumber air.</p><p>Air dan pangan aman membantu mengurangi risiko diare, tifoid, kolera, dan hepatitis A. Ikuti pengumuman puskesmas setempat jika terjadi gangguan air atau wabah.</p>',
                'references' => [
                    ['WHO — Diarrhoeal disease', 'https://www.who.int/news-room/fact-sheets/detail/diarrhoeal-disease'],
                    ['CDC — Food safety', 'https://www.cdc.gov/food-safety/prevention/index.html'],
                ],
            ],
            [
                'title' => 'Langkah sehari-hari mendukung kesehatan jantung',
                'slug' => 'langkah-sehari-hari-menjaga-kesehatan-jantung',
                'content' => '<p>Bergerak secara teratur, memilih makanan beragam, membatasi garam berlebih, dan menghindari rokok mendukung kesehatan jantung dan pembuluh darah.</p><p>Tekanan darah, gula darah, dan kolesterol dapat berubah tanpa gejala yang jelas. Tanyakan jadwal pemeriksaan yang sesuai usia dan faktor risiko kepada tenaga kesehatan.</p><p>Nyeri dada mendadak, sesak, kelemahan satu sisi tubuh, atau bicara pelo adalah tanda bahaya. Segera hubungi layanan darurat atau fasilitas kesehatan.</p>',
                'references' => [
                    ['WHO — Cardiovascular diseases', 'https://www.who.int/news-room/fact-sheets/detail/cardiovascular-diseases-(cvds)'],
                    ['WHO — Physical activity', 'https://www.who.int/news-room/fact-sheets/detail/physical-activity'],
                ],
            ],
            [
                'title' => 'DBD: PSN 3M Plus dimulai dari rumah',
                'slug' => 'dbd-psn-3m-plus-dari-rumah',
                'content' => '<p>Demam berdarah dengue ditularkan terutama melalui gigitan nyamuk Aedes yang terinfeksi. Mengurangi tempat nyamuk berkembang biak merupakan langkah penting yang dapat dilakukan bersama di rumah dan lingkungan.</p><h2>Tiga langkah utama</h2><ol><li><strong>Menguras</strong> dan menyikat tempat penampungan air secara teratur, termasuk bagian yang dapat menyimpan telur nyamuk.</li><li><strong>Menutup</strong> rapat wadah penampungan air dan mengelola barang bekas yang dapat menampung air hujan.</li><li><strong>Memanfaatkan kembali</strong> atau mendaur ulang barang bekas yang berpotensi menjadi tempat berkembang biak nyamuk.</li></ol><h2>Tambahkan langkah perlindungan</h2><p>PSN 3M Plus dapat disertai penggunaan kelambu atau kasa, repelan sesuai petunjuk label, memakai pakaian yang melindungi kulit, dan menjaga kebersihan lingkungan. Ikuti anjuran puskesmas mengenai larvasida atau pengendalian vektor; fogging bukan pengganti pemberantasan sarang nyamuk.</p><p>Demam dengan nyeri perut hebat, muntah terus-menerus, perdarahan, lemas berat, atau sulit minum perlu segera diperiksa. Tanda bahaya dapat muncul saat demam mulai turun.</p>',
                'references' => [
                    ['Kemenkes RI — Ayo Sehat, portal edukasi kesehatan dan pencegahan penyakit', 'https://ayosehat.kemkes.go.id/'],
                    ['WHO — Dengue and severe dengue', 'https://www.who.int/news-room/fact-sheets/detail/dengue-and-severe-dengue'],
                ],
            ],
            [
                'title' => 'Isi Piringku: pilihan makan untuk jantung dan gula darah',
                'slug' => 'isi-piringku-jantung-gula-darah',
                'content' => '<p>Isi Piringku adalah panduan praktis untuk menyusun makanan sehari-hari dengan porsi sayur dan buah yang cukup, disertai makanan pokok serta lauk berprotein. Kebutuhan setiap orang berbeda menurut usia, aktivitas, kondisi kesehatan, dan kehamilan.</p><h2>Mulai dari pilihan yang mudah</h2><ul><li>Isi sekitar setengah piring dengan sayur dan buah, dengan porsi sayur lebih banyak.</li><li>Pilih sumber karbohidrat dan protein yang beragam; utamakan pangan segar dan batasi pangan ultra-proses.</li><li>Kurangi garam, gula, dan lemak berlebih. Perhatikan label pangan dan ukuran porsi.</li><li>Minum air aman dan sesuaikan asupan dengan kondisi kesehatan.</li></ul><p>Pola makan seimbang mendukung pengendalian tekanan darah dan risiko diabetes tipe 2, tetapi tidak menggantikan pemeriksaan atau terapi yang direkomendasikan tenaga kesehatan. Hindari perubahan diet ekstrem, khususnya bila memiliki penyakit kronis.</p>',
                'references' => [
                    ['Kemenkes RI — Ayo Sehat, portal edukasi gizi dan Isi Piringku', 'https://ayosehat.kemkes.go.id/'],
                    ['WHO — Healthy diet', 'https://www.who.int/news-room/fact-sheets/detail/healthy-diet'],
                    ['WHO — Diabetes', 'https://www.who.int/news-room/fact-sheets/detail/diabetes'],
                ],
            ],
            [
                'title' => 'CTPS dan etika batuk untuk mencegah ISPA dan TBC',
                'slug' => 'ctps-etika-batuk-ispa-tbc',
                'content' => '<p>Cuci tangan pakai sabun (CTPS) membantu mengurangi kuman yang berpindah dari tangan ke mata, hidung, mulut, makanan, dan permukaan. Basahi tangan, gunakan sabun, gosok seluruh permukaan termasuk sela jari dan kuku, bilas dengan air mengalir, lalu keringkan.</p><p>Lakukan CTPS sebelum makan atau menyiapkan makanan, setelah dari toilet, setelah batuk atau bersin, dan saat tangan tampak kotor. Jika sabun dan air tidak tersedia, gunakan pembersih tangan berbasis alkohol sesuai petunjuk.</p><h2>Etika batuk dan perlindungan pernapasan</h2><p>Tutup mulut dan hidung dengan tisu atau siku bagian dalam saat batuk atau bersin, buang tisu ke tempat sampah, lalu cuci tangan. Jaga ventilasi, hindari berbagi ruang tertutup bila sedang sakit, dan gunakan masker saat dianjurkan atau ketika bergejala.</p><p>Batuk yang menetap sekitar dua minggu atau lebih, batuk berdarah, berat badan turun tanpa sebab, atau berkeringat malam perlu diperiksakan untuk evaluasi TBC. Diagnosis dan pengobatan dini melindungi pasien serta orang di sekitarnya.</p>',
                'references' => [
                    ['Kemenkes RI — Ayo Sehat, portal edukasi perilaku hidup bersih dan sehat', 'https://ayosehat.kemkes.go.id/'],
                    ['CDC — About handwashing', 'https://www.cdc.gov/clean-hands/about/index.html'],
                    ['WHO — Tuberculosis', 'https://www.who.int/news-room/fact-sheets/detail/tuberculosis'],
                ],
            ],
            [
                'title' => 'Imunisasi dasar anak: jadwal dan perlindungan',
                'slug' => 'imunisasi-dasar-anak-jadwal-manfaat',
                'content' => '<p>Imunisasi melatih sistem kekebalan tubuh untuk mengenali penyakit tertentu dan mengurangi risiko sakit berat, komplikasi, serta penularan. Jadwal imunisasi nasional dan rekomendasi organisasi profesi dapat diperbarui seiring bukti ilmiah dan kebijakan.</p><p>Catat imunisasi yang sudah diterima anak pada Buku KIA atau catatan kesehatan. Tanyakan kepada puskesmas atau dokter tentang jadwal dosis berikutnya, imunisasi kejar bila ada dosis terlewat, serta vaksin tambahan sesuai kondisi dan rekomendasi terbaru.</p><h2>Sesudah imunisasi</h2><p>Ikuti petunjuk tenaga kesehatan untuk perawatan dan pemantauan setelah imunisasi. Sampaikan riwayat alergi berat, kondisi kesehatan, atau reaksi sebelumnya sebelum pemberian vaksin. Jangan menunda imunisasi hanya karena jadwal dosis terlewat—mintalah penilaian tenaga kesehatan mengenai langkah selanjutnya.</p><blockquote>Untuk jadwal yang berlaku saat ini, gunakan Buku KIA dan konfirmasi kepada fasilitas kesehatan karena jadwal dapat berubah.</blockquote>',
                'references' => [
                    ['Kemenkes RI — Ayo Sehat, portal informasi imunisasi nasional', 'https://ayosehat.kemkes.go.id/'],
                    ['IDAI — Professional Resources: rekomendasi dan panduan kesehatan anak', 'https://www.idai.or.id/professional-resources/'],
                    ['CDC — Child and adolescent immunization schedule', 'https://www.cdc.gov/vaccines/hcp/imz-schedules/child-adolescent-age.html'],
                ],
            ],
            [
                'title' => 'Jantung sehat: gerak, tidur, dan kelola stres',
                'slug' => 'jantung-sehat-gerak-tidur-kelola-stres',
                'content' => '<p>Aktivitas fisik teratur membantu kesehatan jantung, suasana hati, dan kebugaran. Bagi banyak orang dewasa, sasaran umum adalah sedikitnya 150 menit aktivitas aerobik intensitas sedang per minggu; berjalan cepat sekitar 30 menit pada sebagian besar hari dapat menjadi awal. Mulailah bertahap dan sesuaikan dengan kemampuan.</p><p>Kurangi waktu duduk panjang dengan jeda bergerak. Jika memiliki penyakit jantung, sedang hamil, atau mengalami keluhan saat beraktivitas, mintalah saran tenaga kesehatan sebelum mengubah intensitas latihan.</p><h2>Rawat tidur dan kesehatan mental</h2><p>Jadwal tidur yang teratur, suasana kamar yang tenang, dan membatasi layar menjelang tidur dapat membantu kualitas istirahat. Kebutuhan tidur berbeda menurut usia. Latihan napas, aktivitas sosial, dan membagi masalah menjadi langkah kecil dapat membantu mengelola stres; cari bantuan profesional bila stres menetap atau mengganggu fungsi sehari-hari.</p><p>Pemeriksaan tekanan darah, gula darah, dan kolesterol sesuai faktor risiko membantu mendeteksi masalah yang sering tidak bergejala. Nyeri dada, sesak, pingsan, atau kelemahan mendadak membutuhkan pertolongan segera.</p>',
                'references' => [
                    ['WHO — Physical activity', 'https://www.who.int/news-room/fact-sheets/detail/physical-activity'],
                    ['Kemenkes RI — Ayo Sehat, portal edukasi kesehatan dan GERMAS', 'https://ayosehat.kemkes.go.id/'],
                    ['WHO — Mental health: strengthening our response', 'https://www.who.int/news-room/fact-sheets/detail/mental-health-strengthening-our-response'],
                ],
            ],
            [
                'title' => 'Cegah anemia pada remaja putri dan ibu hamil',
                'slug' => 'cegah-anemia-remaja-putri-ibu-hamil',
                'content' => '<p>Anemia dapat menyebabkan lelah, lemah, sulit berkonsentrasi, dan pada kehamilan berisiko bagi ibu maupun bayi. Penyebabnya beragam, sehingga pucat atau lemas yang menetap perlu dinilai; jangan menganggap semua anemia hanya karena kurang zat besi.</p><h2>Makanan dan tablet tambah darah</h2><p>Konsumsi pangan sumber zat besi seperti daging, ikan, telur, kacang-kacangan, dan sayuran hijau sebagai bagian dari pola makan beragam. Vitamin C dari buah dapat membantu penyerapan zat besi dari pangan nabati.</p><p>Remaja putri dan ibu hamil dianjurkan mengikuti program tablet tambah darah (TTD) dan arahan tenaga kesehatan. Minum sesuai dosis dan jadwal yang diberikan; jangan menggandakan dosis yang terlewat atau menghentikan suplemen yang diresepkan tanpa berkonsultasi. Pemeriksaan kehamilan juga membantu menilai anemia serta kebutuhan penanganannya.</p><p>Sesak, pingsan, jantung berdebar berat, atau lemas yang memburuk memerlukan penilaian segera.</p>',
                'references' => [
                    ['Kemenkes RI — Ayo Sehat, portal edukasi anemia dan kesehatan ibu', 'https://ayosehat.kemkes.go.id/'],
                    ['WHO — Anaemia', 'https://www.who.int/health-topics/anaemia'],
                    ['WHO — Daily iron supplementation during pregnancy', 'https://www.who.int/tools/elena/interventions/daily-iron-pregnancy'],
                ],
            ],
            [
                'title' => 'Diare pada anak: cegah penularan dan kenali dehidrasi',
                'slug' => 'diare-anak-cegah-dehidrasi',
                'content' => '<p>Diare akut pada anak sering menyebar melalui tangan, makanan, atau air yang tercemar. Biasakan CTPS dengan sabun, gunakan air minum aman, cuci dan masak bahan makanan dengan baik, serta jaga kebersihan jamban dan lingkungan.</p><h2>Kenali tanda kekurangan cairan</h2><p>Waspadai anak sangat haus atau sulit minum, mulut kering, mata cekung, buang air kecil jauh berkurang, tampak sangat lemas atau mengantuk, maupun tidak mampu mempertahankan cairan karena muntah. Darah pada tinja, demam tinggi, atau kondisi yang memburuk juga perlu dinilai tenaga kesehatan.</p><p>Teruskan pemberian ASI dan makanan sesuai toleransi. Larutan oralit yang dibuat tepat dengan air aman membantu mengganti cairan; ikuti petunjuk kemasan dan arahan tenaga kesehatan. Bayi kecil, anak dengan tanda dehidrasi, atau anak yang sulit minum perlu segera dibawa untuk diperiksa.</p><blockquote>Jangan memberikan obat antidiare atau antibiotik kepada anak tanpa petunjuk tenaga kesehatan.</blockquote>',
                'references' => [
                    ['IDAI — Professional Resources: rekomendasi dan panduan kesehatan anak', 'https://www.idai.or.id/professional-resources/'],
                    ['WHO — Diarrhoeal disease', 'https://www.who.int/news-room/fact-sheets/detail/diarrhoeal-disease'],
                    ['Kemenkes RI — Ayo Sehat, portal informasi kesehatan anak', 'https://ayosehat.kemkes.go.id/'],
                ],
            ],
            [
                'title' => 'CERDIK: deteksi dini risiko penyakit tidak menular',
                'slug' => 'cerdik-deteksi-dini-penyakit-tidak-menular',
                'content' => '<p>Penyakit tidak menular seperti hipertensi dan diabetes dapat berkembang tanpa gejala pada tahap awal. CERDIK mengingatkan kebiasaan yang mendukung pencegahan: <strong>Cek kesehatan rutin, Enyahkan asap rokok, Rajin aktivitas fisik, Diet seimbang, Istirahat cukup, dan Kelola stres.</strong></p><ul><li>Periksa tekanan darah, gula darah, atau faktor lain sesuai usia, riwayat keluarga, dan saran tenaga kesehatan.</li><li>Hindari merokok dan paparan asap rokok; minta dukungan bila ingin berhenti.</li><li>Bangun aktivitas fisik secara bertahap dan pilih makanan beragam dengan garam, gula, serta lemak secukupnya.</li><li>Jaga tidur dan cari dukungan ketika stres terasa sulit dikendalikan.</li></ul><p>Hasil skrining bukan diagnosis. Bawa hasil pemeriksaan untuk dibahas dengan tenaga kesehatan, terutama bila nilainya di luar rentang yang dianjurkan. Jangan menunda pertolongan untuk nyeri dada, sesak, gangguan bicara, atau kelemahan mendadak.</p>',
                'references' => [
                    ['Kemenkes RI — Ayo Sehat, portal edukasi kesehatan dan GERMAS', 'https://ayosehat.kemkes.go.id/'],
                    ['WHO — Hypertension', 'https://www.who.int/news-room/fact-sheets/detail/hypertension'],
                    ['WHO — Diabetes', 'https://www.who.int/news-room/fact-sheets/detail/diabetes'],
                ],
            ],
        ];

        $sanitizer = app(HtmlContentSanitizer::class);

        foreach ($articles as $article) {
            $content = $this->appendReferences($article['content'], $article['references']);

            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                [
                    'title' => $article['title'],
                    'content' => $sanitizer->clean($content),
                    'status' => 'published',
                ]
            );
        }
    }

    private function appendReferences(string $content, array $references): string
    {
        $items = array_map(
            fn (array $reference): string => '<li><a href="'.htmlspecialchars($reference[1], ENT_QUOTES, 'UTF-8').'">'.htmlspecialchars($reference[0], ENT_QUOTES, 'UTF-8').'</a></li>',
            $references
        );

        return $content.'<h3>Sumber &amp; Referensi Medis</h3><ul>'.implode('', $items).'</ul>';
    }
}
