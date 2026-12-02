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
            ],
            [
                'title' => 'Menjaga keamanan air dan makanan di rumah',
                'slug' => 'menjaga-keamanan-air-dan-makanan',
                'content' => '<p>Pilih air minum yang aman dan simpan dalam wadah bersih tertutup. Cuci tangan dengan sabun setelah dari toilet serta sebelum menyiapkan dan menyantap makanan.</p><p>Pisahkan bahan mentah dari makanan siap santap. Cuci bahan pangan dengan air aman dan masak hingga matang. Gunakan jamban sehat agar tinja tidak mencemari sumber air.</p><p>Air dan pangan aman membantu mengurangi risiko diare, tifoid, kolera, dan hepatitis A. Ikuti pengumuman puskesmas setempat jika terjadi gangguan air atau wabah.</p>',
            ],
            [
                'title' => 'Langkah sehari-hari mendukung kesehatan jantung',
                'slug' => 'langkah-sehari-hari-menjaga-kesehatan-jantung',
                'content' => '<p>Bergerak secara teratur, memilih makanan beragam, membatasi garam berlebih, dan menghindari rokok mendukung kesehatan jantung dan pembuluh darah.</p><p>Tekanan darah, gula darah, dan kolesterol dapat berubah tanpa gejala yang jelas. Tanyakan jadwal pemeriksaan yang sesuai usia dan faktor risiko kepada tenaga kesehatan.</p><p>Nyeri dada mendadak, sesak, kelemahan satu sisi tubuh, atau bicara pelo adalah tanda bahaya. Segera hubungi layanan darurat atau fasilitas kesehatan.</p>',
            ],
        ];

        $sanitizer = app(HtmlContentSanitizer::class);

        foreach ($articles as $article) {
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                [
                    'title' => $article['title'],
                    'content' => $sanitizer->clean($article['content']),
                    'status' => 'published',
                ]
            );
        }
    }
}
