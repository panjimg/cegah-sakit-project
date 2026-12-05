<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Quiz;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->questionSets() as $categorySlug => $questions) {
            $category = Category::query()->where('slug', $categorySlug)->firstOrFail();

            if (count($questions) < 3) {
                throw new RuntimeException('Setiap kategori harus memiliki minimal tiga soal kuis.');
            }

            DB::transaction(function () use ($category, $questions) {
                foreach ($questions as $index => $questionData) {
                    $quiz = Quiz::query()->firstOrNew([
                        'category_id' => $category->id,
                        'question' => $questionData['question'],
                    ]);
                    $quiz->fill([
                        'explanation' => $questionData['explanation'],
                        'status' => 'published',
                    ]);
                    $quiz->save();
                    $quiz->options()->delete();

                    $options = $questionData['incorrect_options'];
                    $correctIndex = $index % 4;
                    array_splice($options, $correctIndex, 0, [$questionData['correct_option']]);

                    foreach ($options as $optionIndex => $optionText) {
                        $quiz->options()->create([
                            'option_text' => $optionText,
                            'is_correct' => $optionIndex === $correctIndex,
                        ]);
                    }
                }
            });
        }
    }

    private function questionSets(): array
    {
        return [
            'infeksi-virus' => [
                $this->q('Apa langkah penting untuk mencegah campak dan rubella?', 'Imunisasi sesuai jadwal resmi', ['Berbagi alat makan dengan orang sakit', 'Menghindari semua buah dan sayur', 'Minum antibiotik tanpa pemeriksaan'], 'Imunisasi sesuai jadwal merupakan perlindungan penting terhadap campak dan rubella.'),
                $this->q('Bagaimana COVID-19 paling sering menyebar?', 'Melalui partikel pernapasan, terutama saat berdekatan di ruang tertutup', ['Melalui gigitan nyamuk', 'Melalui berbagi makanan matang', 'Melalui air kolam renang saja'], 'Ventilasi baik, kebersihan pernapasan, dan imunisasi sesuai anjuran membantu mengurangi risiko.'),
                $this->q('Apa yang mengurangi risiko hepatitis A?', 'Air dan pangan aman serta cuci tangan dengan sabun', ['Berbagi sikat gigi', 'Menyimpan makanan mentah bersama makanan matang', 'Menghindari imunisasi yang dianjurkan'], 'Hepatitis A terutama menyebar melalui rute fekal-oral.'),
                $this->q('Apa cara pencegahan utama penularan HIV melalui alat suntik?', 'Tidak berbagi jarum dan menggunakan layanan steril', ['Memakai alat suntik bergantian setelah dibilas', 'Menghindari kontak sosial biasa', 'Berbagi alat cukur'], 'Jarum bersama dapat memindahkan darah yang mengandung HIV.'),
                $this->q('Apakah semua orang dengan hepatitis C dapat dicegah melalui vaksin?', 'Tidak; vaksin hepatitis C belum tersedia', ['Ya, vaksin hepatitis C tersedia rutin', 'Ya, vaksin influenza melindungi dari hepatitis C', 'Tidak, karena hepatitis C menular lewat udara'], 'Pencegahan hepatitis C berfokus pada menghindari paparan darah yang tidak aman.'),
            ],
            'infeksi-bakteri' => [
                $this->q('Apa kebiasaan yang membantu mencegah penularan TBC di ruang bersama?', 'Menjaga ventilasi dan menerapkan etika batuk', ['Menutup semua jendela sepanjang hari', 'Berbagi gelas dengan penderita batuk', 'Menghindari pemeriksaan kontak erat'], 'TBC paru menyebar melalui udara; ventilasi dan pemeriksaan kontak membantu menurunkan risiko.'),
                $this->q('Bagaimana mencegah tifoid dan kolera?', 'Gunakan air aman, sanitasi baik, dan kebersihan pangan', ['Konsumsi makanan mentah dari sumber tidak diketahui', 'Berbagi alat makan kotor', 'Tidak perlu cuci tangan setelah dari toilet'], 'Air, sanitasi, dan higiene merupakan pencegahan penting penyakit yang ditularkan melalui pangan/air.'),
                $this->q('Apakah tetanus menular langsung dari satu orang ke orang lain?', 'Tidak; bakteri biasanya masuk melalui luka yang tercemar', ['Ya, selalu melalui batuk', 'Ya, melalui berbagi makanan', 'Ya, melalui gigitan nyamuk'], 'Imunisasi dan perawatan luka yang bersih membantu mencegah tetanus.'),
                $this->q('Apa yang sebaiknya dilakukan setelah tergigit hewan yang berisiko rabies?', 'Segera minta penilaian tenaga kesehatan', ['Menunggu sampai muncul gejala', 'Mengabaikan luka kecil', 'Mengoleskan bahan rumah tangga tanpa pemeriksaan'], 'Paparan rabies perlu dinilai segera; pencegahan setelah paparan sangat berpacu dengan waktu.'),
                $this->q('Kapan TBC perlu diperiksa?', 'Saat batuk berkepanjangan atau ada tanda yang mengkhawatirkan', ['Hanya jika batuk disertai nyeri jari', 'Tidak perlu diperiksa karena selalu tanpa gejala', 'Hanya setelah satu tahun'], 'Batuk lama, batuk berdarah, atau berat badan turun perlu dinilai tenaga kesehatan.'),
            ],
            'infeksi-parasit' => [
                $this->q('Kebiasaan apa yang menurunkan risiko cacingan?', 'Cuci tangan dan gunakan jamban sehat', ['Berjalan tanpa alas kaki di tanah tercemar', 'Makan sayur yang tidak dicuci', 'Buang air besar di sungai'], 'Kebersihan tangan, sanitasi, pangan bersih, dan alas kaki mengurangi paparan parasit.'),
                $this->q('Bagaimana scabies paling sering menyebar?', 'Kontak kulit erat dan lama atau barang yang tercemar', ['Gigitan nyamuk siang hari', 'Air minum yang terlalu dingin', 'Kontak mata singkat'], 'Kontak dekat dan lingkungan padat dapat memudahkan penyebaran tungau scabies.'),
                $this->q('Apa yang membantu mencegah malaria?', 'Mengurangi gigitan nyamuk dan meminta saran sebelum perjalanan ke wilayah berisiko', ['Berbagi jarum', 'Makan makanan mentah', 'Menghindari kelambu'], 'Malaria terutama ditularkan nyamuk Anopheles; pencegahan perjalanan perlu disesuaikan dengan tenaga kesehatan.'),
                $this->q('Apakah semua parasit menular dengan cara yang sama?', 'Tidak; cara penularan bergantung jenis parasit', ['Ya, selalu melalui udara', 'Ya, selalu melalui gigitan nyamuk', 'Ya, selalu melalui sentuhan tangan'], 'Cacing usus, scabies, dan malaria memiliki jalur penularan berbeda.'),
                $this->q('Apa langkah tepat bila banyak anggota rumah mengalami gatal malam?', 'Minta penilaian puskesmas dan periksa kontak serumah', ['Saling berbagi handuk', 'Mengucilkan dan menyalahkan anggota keluarga', 'Mengabaikan ruam bernanah'], 'Penilaian dini dan pencegahan penularan di rumah membantu mengendalikan scabies.'),
            ],
            'ditularkan-nyamuk' => [
                $this->q('Apa inti pemberantasan sarang nyamuk?', 'Menghilangkan atau menutup tempat air tergenang', ['Membiarkan wadah air terbuka', 'Menyimpan ban bekas di halaman', 'Mengandalkan satu cara saja'], 'Mengurangi tempat berkembang biak nyamuk perlu dilakukan rutin bersama warga.'),
                $this->q('Kapan nyamuk Aedes penyebar dengue/Zika sering menggigit?', 'Terutama pada siang hari', ['Hanya tengah malam', 'Hanya saat hujan deras', 'Hanya di dalam hutan'], 'Perlindungan dari gigitan Aedes perlu dilakukan juga pada siang hari.'),
                $this->q('Apa yang membantu mencegah gigitan nyamuk?', 'Pakaian yang menutup kulit, kasa, dan repelan sesuai label', ['Membiarkan jendela tanpa kasa', 'Mengoleskan bahan kimia tanpa petunjuk', 'Tidur di dekat genangan'], 'Penghalang fisik dan repelan yang digunakan sesuai petunjuk mengurangi paparan gigitan.'),
                $this->q('Apa yang harus disampaikan kepada petugas saat demam setelah perjalanan ke daerah malaria?', 'Riwayat perjalanan dan waktu paparan', ['Tidak perlu memberi tahu lokasi perjalanan', 'Hanya makanan terakhir', 'Warna pakaian saat bepergian'], 'Riwayat perjalanan membantu petugas menilai kemungkinan malaria.'),
                $this->q('Apa langkah komunitas yang bermanfaat?', 'Membersihkan lingkungan dan mengikuti informasi puskesmas', ['Menyimpan sampah yang menampung air', 'Mengabaikan pengumuman wabah', 'Menyemprot tanpa mengikuti arahan petugas'], 'Pengendalian vektor berjalan baik melalui tindakan lingkungan dan arahan kesehatan setempat.'),
            ],
            'pernapasan' => [
                $this->q('Apa cara sederhana memperbaiki udara di ruang bersama?', 'Membuka jendela agar ventilasi memadai', ['Menutup semua ventilasi', 'Menambah asap rokok', 'Berbagi ruang sempit saat sakit'], 'Ventilasi membantu mengurangi penumpukan partikel pernapasan di dalam ruangan.'),
                $this->q('Apa perlindungan penting untuk influenza?', 'Imunisasi influenza sesuai anjuran', ['Antibiotik tanpa pemeriksaan', 'Berbagi masker', 'Menghindari cuci tangan'], 'WHO menyebut vaksinasi sebagai cara utama mencegah influenza musiman.'),
                $this->q('Apa yang perlu dilakukan saat batuk atau bersin?', 'Tutup dengan siku/tisu dan bersihkan tangan', ['Batuk ke arah orang lain', 'Berbagi tisu bekas', 'Menyentuh wajah tanpa cuci tangan'], 'Etika batuk dan kebersihan tangan membantu membatasi penyebaran kuman.'),
                $this->q('Apa yang paling penting untuk mencegah PPOK?', 'Menghindari rokok dan paparan asap berbahaya', ['Mulai merokok ringan', 'Menghirup asap dapur', 'Menghindari ventilasi'], 'Tembakau dan paparan asap jangka panjang merupakan faktor risiko PPOK.'),
                $this->q('Siapa yang perlu segera dibawa mencari bantuan saat napas sulit?', 'Siapa pun, terutama bayi, lansia, atau penderita penyakit kronis', ['Tidak ada yang perlu diperiksa', 'Hanya orang dengan batuk kering', 'Hanya orang dewasa muda'], 'Kesulitan bernapas merupakan tanda bahaya dan perlu dinilai segera.'),
            ],
            'pencernaan' => [
                $this->q('Kapan sebaiknya mencuci tangan dengan sabun?', 'Setelah dari toilet dan sebelum menyiapkan makanan', ['Hanya saat tangan terlihat kotor', 'Setelah makan saja', 'Tidak perlu jika memakai sarung tangan'], 'Kebersihan tangan pada waktu penting mengurangi perpindahan kuman ke pangan.'),
                $this->q('Bagaimana menjaga air minum?', 'Gunakan air aman dan simpan dalam wadah bersih tertutup', ['Ambil dari sumber yang tidak diketahui', 'Simpan tanpa penutup dekat limbah', 'Campur dengan air mentah'], 'Air aman membantu mencegah diare, tifoid, hepatitis A, dan kolera.'),
                $this->q('Bagaimana mencegah kontaminasi silang pangan?', 'Pisahkan bahan mentah dari makanan siap santap', ['Gunakan talenan yang sama tanpa dicuci', 'Simpan daging mentah di atas makanan matang', 'Cicipi bahan mentah'], 'Memisahkan bahan mentah dan matang membantu menghindari perpindahan kuman.'),
                $this->q('Apa yang perlu dilakukan pada makanan berisiko?', 'Cuci bahan dan masak hingga matang', ['Biarkan terbuka di suhu ruang lama', 'Gunakan air yang tercemar', 'Hindari mencuci tangan'], 'Kebersihan dan pemasakan yang memadai membantu mencegah penyakit bawaan pangan.'),
                $this->q('Apa yang menjadi dasar pencegahan kolera?', 'Air aman, sanitasi, dan higiene', ['Berbagi botol minum', 'Membuang limbah ke sumber air', 'Mengabaikan kebersihan lingkungan'], 'WHO menekankan air bersih, sanitasi, dan higiene untuk mencegah kolera.'),
            ],
            'kardiovaskular' => [
                $this->q('Mengapa tekanan darah perlu diperiksa?', 'Hipertensi sering tidak menimbulkan gejala', ['Hipertensi selalu terasa sakit', 'Tekanan darah hanya berubah saat demam', 'Pemeriksaan hanya penting bagi atlet'], 'Pengukuran adalah cara mengetahui tekanan darah; gejala saja tidak cukup.'),
                $this->q('Kebiasaan apa yang membantu menjaga jantung?', 'Aktif bergerak dan menghindari rokok', ['Merokok untuk mengurangi stres', 'Mengonsumsi garam sebanyak mungkin', 'Menghindari pemeriksaan rutin'], 'Aktivitas fisik dan menghindari tembakau membantu menurunkan faktor risiko kardiovaskular.'),
                $this->q('Apa yang perlu dilakukan terhadap pangan tinggi garam?', 'Batasi asupan dan periksa label pangan kemasan', ['Tambah garam pada semua makanan', 'Hanya makan makanan asin', 'Tidak perlu memperhatikan pola makan'], 'Konsumsi garam berlebih merupakan faktor risiko tekanan darah tinggi.'),
                $this->q('Apa arti wajah mencong dan kelemahan satu sisi yang muncul mendadak?', 'Tanda darurat yang dapat menunjukkan stroke', ['Tanda biasa yang selalu hilang sendiri', 'Gejala alergi makanan ringan', 'Tanda kekurangan tidur saja'], 'Gejala stroke yang muncul mendadak membutuhkan bantuan darurat.'),
                $this->q('Siapa yang perlu menilai pemeriksaan kolesterol?', 'Tenaga kesehatan berdasarkan usia dan faktor risiko', ['Tidak seorang pun', 'Hanya teman atau keluarga', 'Aplikasi tanpa data kesehatan'], 'Kadar kolesterol sering tanpa gejala dan pemeriksaan disesuaikan dengan risiko.'),
            ],
            'metabolik' => [
                $this->q('Kebiasaan yang dapat mencegah atau menunda diabetes tipe 2 adalah?', 'Pola makan sehat, aktivitas fisik, dan menghindari tembakau', ['Minum minuman manis setiap hari', 'Tidak pernah bergerak', 'Mengabaikan berat badan dan faktor risiko'], 'WHO menyebut pola makan sehat, aktivitas, berat badan sehat, dan menghindari tembakau sebagai langkah pencegahan.'),
                $this->q('Apakah batu ginjal memiliki satu cara pencegahan yang cocok untuk semua orang?', 'Tidak; kebutuhan cairan dan risiko perlu disesuaikan dengan kondisi kesehatan', ['Ya, semua orang harus minum jumlah yang sama', 'Ya, semua makanan harus dihindari', 'Tidak perlu membicarakannya dengan petugas'], 'Penyakit ginjal atau jantung dapat mengubah kebutuhan cairan; konsultasikan saran pribadi.'),
                $this->q('Bagaimana mencegah osteoporosis?', 'Aktivitas aman dan asupan gizi tulang yang memadai sepanjang hidup', ['Menghindari semua gerak', 'Merokok', 'Menunggu sampai terjadi patah tulang'], 'Kesehatan tulang dibangun melalui kebiasaan sepanjang hidup dan pencegahan jatuh.'),
                $this->q('Apa yang membantu mengurangi risiko hati berlemak?', 'Aktivitas rutin dan membatasi minuman berpemanis', ['Minum minuman manis sesering mungkin', 'Mengabaikan diabetes', 'Menggunakan jamu tanpa pemeriksaan'], 'Pola makan, aktivitas, berat badan, dan faktor metabolik berkaitan dengan lemak hati.'),
                $this->q('Apa sikap yang tepat pada program suplementasi anemia?', 'Ikuti program dan petunjuk petugas kesehatan', ['Menentukan dosis sendiri', 'Menggandakan konsumsi suplemen', 'Menghindari pemeriksaan penyebab anemia'], 'Program suplementasi mengikuti sasaran dan petunjuk resmi; penyebab anemia perlu dinilai.'),
            ],
            'kanker' => [
                $this->q('Apa langkah penting mengurangi risiko kanker paru?', 'Tidak merokok dan menghindari asap rokok', ['Menghirup asap rokok', 'Mengabaikan paparan kerja', 'Membakar sampah di dalam rumah'], 'Tembakau adalah faktor risiko utama kanker paru.'),
                $this->q('Apa manfaat vaksin HPV?', 'Membantu mencegah infeksi penyebab sebagian besar kanker serviks', ['Mencegah semua kanker', 'Menggantikan semua skrining', 'Mengobati kanker yang sudah ada'], 'Vaksin HPV mencegah infeksi HPV berisiko tinggi, tetapi skrining tetap perlu sesuai pedoman.'),
                $this->q('Kapan skrining kanker sebaiknya dilakukan?', 'Sesuai usia dan faktor risiko berdasarkan pedoman tenaga kesehatan', ['Satu jadwal sama untuk semua orang', 'Hanya setelah gejala berat', 'Tidak pernah diperlukan'], 'Jenis dan waktu skrining berbeda menurut usia, riwayat, dan pedoman nasional.'),
                $this->q('Perubahan apa yang perlu diperiksakan?', 'Benjolan baru atau perdarahan yang tidak biasa', ['Rasa lapar sebelum makan', 'Bersin sekali', 'Warna rambut berubah setelah dicat'], 'Perubahan tubuh yang baru dan menetap perlu dinilai, bukan didiagnosis sendiri.'),
                $this->q('Kebiasaan yang mendukung pencegahan kanker adalah?', 'Aktif bergerak dan memilih pola makan beragam', ['Merokok dan kurang bergerak', 'Mengabaikan vaksinasi', 'Menghindari konsultasi skrining'], 'Kebiasaan sehat dapat mengurangi sebagian faktor risiko kanker.'),
            ],
            'kesehatan-mental' => [
                $this->q('Apa respons yang mendukung orang dengan depresi atau kecemasan?', 'Dengarkan tanpa menghakimi dan dukung pencarian bantuan profesional', ['Menyebutnya lemah', 'Mengucilkan dari teman', 'Meminta berhenti bercerita'], 'Dukungan sosial dan akses bantuan yang tepat merupakan bagian penting kesehatan mental.'),
                $this->q('Kapan sebaiknya mencari bantuan profesional?', 'Saat keluhan menetap atau mengganggu kegiatan sehari-hari', ['Hanya jika orang lain menyuruh', 'Tidak pernah', 'Setelah mengabaikan gejala bertahun-tahun'], 'Konsultasi dini dapat membantu memahami kebutuhan dan dukungan yang sesuai.'),
                $this->q('Apa yang dilakukan bila seseorang berisiko menyakiti diri?', 'Dampingi dan cari bantuan darurat/layanan kesehatan segera', ['Biarkan sendirian', 'Rahasiakan tanpa mencari bantuan', 'Menyalahkan orang tersebut'], 'Ancaman menyakiti diri perlu diperlakukan sebagai keadaan darurat.'),
                $this->q('Apakah gangguan kesehatan mental menular?', 'Tidak; kondisi ini bukan infeksi dan tidak menular', ['Ya, melalui sentuhan', 'Ya, melalui udara', 'Ya, melalui makanan'], 'Depresi dan kecemasan bukan penyakit menular dan bukan kelemahan karakter.'),
                $this->q('Kebiasaan apa yang dapat mendukung kesejahteraan mental?', 'Rutinitas tidur, aktivitas, dan hubungan sosial yang mendukung', ['Mengisolasi diri sepenuhnya', 'Menggunakan alkohol sebagai satu-satunya cara', 'Mengabaikan kebutuhan istirahat'], 'Kebiasaan suportif membantu kesejahteraan tetapi tidak menggantikan perawatan profesional bila diperlukan.'),
            ],
            'kesehatan-anak' => [
                $this->q('Di mana pertumbuhan anak sebaiknya dipantau?', 'Posyandu atau puskesmas secara berkala', ['Hanya berdasarkan tinggi teman sebaya', 'Tidak perlu dicatat', 'Dengan membandingkan foto saja'], 'Pemantauan kurva pertumbuhan membantu mengenali hambatan lebih dini.'),
                $this->q('Apa yang sebaiknya dilakukan bila anak mengalami kejang pertama?', 'Segera cari bantuan medis', ['Menunggu tanpa pengawasan', 'Memberi obat orang dewasa', 'Memasukkan benda ke mulut'], 'Kejang pertama dan tanda bahaya pada anak memerlukan penilaian segera; jangan memasukkan benda ke mulut.'),
                $this->q('Mengapa imunisasi anak perlu dicatat di Buku KIA?', 'Agar jadwal dosis berikutnya dapat diikuti bersama petugas', ['Agar dapat menggantikan pemeriksaan kesehatan', 'Agar semua vaksin bisa ditunda', 'Karena catatan tidak berguna'], 'Buku KIA membantu keluarga dan petugas memantau jadwal kesehatan anak.'),
                $this->q('Apa yang membantu mencegah stunting?', 'Gizi ibu-anak, pencegahan infeksi, dan pemantauan tumbuh kembang', ['Membatasi semua makanan anak', 'Mengabaikan layanan kehamilan', 'Tidak mengukur pertumbuhan'], 'Pencegahan stunting memerlukan dukungan sejak masa kehamilan hingga masa awal kehidupan.'),
                $this->q('Apa tanda bahaya saat anak demam?', 'Sulit bernapas, sulit dibangunkan, kejang, atau tidak mau minum', ['Masih mau bermain sesekali', 'Hidung berair ringan saja', 'Lapar sebelum makan'], 'Tanda bahaya memerlukan pemeriksaan segera; jangan menentukan dosis obat dari kuis.'),
            ],
            'kesehatan-gigi-dan-mata' => [
                $this->q('Apa kebiasaan dasar mencegah karies gigi?', 'Sikat gigi dua kali sehari dengan pasta gigi berfluorida', ['Sering minum minuman manis', 'Tidak pernah menyikat gigi', 'Menggunakan sikat bersama'], 'Fluorida dan kebersihan mulut membantu mencegah karies.'),
                $this->q('Apa yang membantu menurunkan risiko penyakit gusi?', 'Bersihkan plak dan lakukan pemeriksaan gigi berkala', ['Merokok', 'Mengabaikan gusi berdarah', 'Makan gula sepanjang hari'], 'Kebersihan mulut dan pemeriksaan membantu mencegah penyakit gusi.'),
                $this->q('Bagaimana melindungi mata dari paparan UV lama?', 'Gunakan kacamata pelindung UV yang sesuai', ['Menatap matahari langsung', 'Menggunakan kacamata orang lain yang tidak sesuai', 'Menggosok mata'], 'Perlindungan UV dan pemeriksaan mata mendukung kesehatan penglihatan.'),
                $this->q('Apa yang perlu dilakukan pada penglihatan yang makin kabur?', 'Jadwalkan pemeriksaan mata', ['Menganggapnya pasti normal', 'Menggunakan obat tetes sembarang', 'Menunggu sampai tidak dapat melihat'], 'Katarak dan penyebab gangguan penglihatan perlu dinilai tenaga kesehatan.'),
                $this->q('Apa yang meningkatkan risiko kerusakan gigi?', 'Frekuensi konsumsi gula bebas yang tinggi', ['Air putih', 'Sikat gigi dengan fluorida', 'Pemeriksaan gigi'], 'Bakteri plak mengubah gula menjadi asam yang merusak permukaan gigi.'),
            ],
            'kesehatan-ibu-dan-reproduksi' => [
                $this->q('Apa yang membantu mengurangi risiko infeksi menular seksual?', 'Kondom dan pemeriksaan sesuai risiko', ['Berbagi jarum', 'Menghindari tes walau ada paparan', 'Menganggap infeksi selalu bergejala'], 'Kondom mengurangi risiko dan tes dapat menemukan infeksi yang sering tanpa gejala.'),
                $this->q('Mengapa skrining infeksi saat kehamilan penting?', 'Sebagian infeksi dapat berdampak pada ibu dan bayi serta memiliki layanan pencegahan', ['Karena semua infeksi pasti menular lewat udara', 'Agar pemeriksaan kehamilan dapat dihentikan', 'Karena gejala selalu tampak'], 'Pemeriksaan kehamilan memberi kesempatan untuk skrining dan pencegahan sesuai pedoman.'),
                $this->q('Apa yang dapat mencegah sebagian besar kanker serviks?', 'Vaksin HPV dan skrining sesuai pedoman', ['Antibiotik untuk semua orang', 'Menghindari semua pemeriksaan', 'Berbagi alat cukur'], 'Vaksin HPV dan skrining merupakan dua langkah pencegahan penting.'),
                $this->q('Bagaimana hepatitis B dapat menular dari ibu ke bayi?', 'Saat kehamilan/persalinan atau sekitar kelahiran', ['Melalui berjabat tangan', 'Melalui gigitan nyamuk', 'Melalui berbagi udara di ruang terbuka'], 'Pencegahan penularan ibu-bayi memerlukan layanan antenatal dan imunisasi bayi sesuai jadwal.'),
                $this->q('Apa tindakan bijak setelah kemungkinan paparan seksual?', 'Konsultasikan pemeriksaan rahasia kepada fasilitas kesehatan', ['Mendiagnosis diri dari internet saja', 'Mengabaikan karena tidak ada gejala', 'Membagikan hasil orang lain'], 'Banyak infeksi seksual tanpa gejala; tenaga kesehatan dapat memberi pemeriksaan dan informasi yang tepat.'),
            ],
            'keluhan-sehari-hari' => [
                $this->q('Apa yang umumnya tepat untuk batuk pilek biasa tanpa tanda bahaya?', 'Istirahat dan perawatan suportif; antibiotik tidak mengobati virus', ['Minum antibiotik tanpa pemeriksaan', 'Menghentikan semua asupan cairan', 'Mengabaikan sesak napas'], 'Selesma umumnya disebabkan virus dan membaik sendiri; tanda bahaya tetap perlu dinilai tenaga kesehatan.'),
                $this->q('Kebiasaan apa yang membantu mengurangi penyebaran selesma?', 'Cuci tangan dan tutup batuk atau bersin', ['Berbagi gelas saat sakit', 'Batuk ke telapak tangan lalu menyentuh benda', 'Menutup semua ventilasi'], 'Kebersihan tangan, etika batuk, dan ventilasi membantu mengurangi penyebaran infeksi pernapasan.'),
                $this->q('Apakah sariawan aftosa biasa menular?', 'Tidak, sariawan aftosa biasa tidak menular', ['Ya, melalui udara', 'Ya, melalui berjabat tangan', 'Ya, melalui berbagi makanan matang'], 'Sariawan aftosa biasa bukan infeksi yang menular; luka berulang atau menetap perlu dinilai.'),
                $this->q('Kapan luka sariawan sebaiknya diperiksa?', 'Jika tidak membaik sekitar dua minggu atau mengganggu makan/minum', ['Hanya setelah satu jam', 'Tidak perlu diperiksa dalam keadaan apa pun', 'Jika luka mulai mengecil'], 'Luka yang menetap, berulang, luas, atau mengganggu asupan perlu dinilai oleh tenaga kesehatan.'),
                $this->q('Apa penyebab yang umum pada sakit tenggorokan ringan?', 'Infeksi virus atau iritasi', ['Selalu infeksi bakteri yang perlu antibiotik', 'Gigitan nyamuk', 'Kekurangan tidur saja pada semua kasus'], 'Banyak sakit tenggorokan akut disebabkan virus; pemeriksaan diperlukan bila ada tanda bahaya.'),
                $this->q('Tanda apa yang memerlukan pertolongan segera pada sakit tenggorokan?', 'Sulit bernapas atau tidak mampu menelan cairan', ['Suara sedikit serak', 'Pilek ringan', 'Tenggorokan kering sesaat'], 'Gangguan napas atau sulit menelan dapat menandakan kondisi serius dan perlu dinilai segera.'),
                $this->q('Kebiasaan apa yang dapat membantu mengurangi sakit kepala tegang berulang?', 'Jeda berkala, posisi kerja nyaman, dan tidur teratur', ['Menatap layar tanpa jeda', 'Mengonsumsi obat pereda nyeri setiap hari tanpa saran', 'Mengabaikan perubahan sakit kepala'], 'Kebiasaan tidur, postur, jeda, dan pengelolaan stres dapat membantu; penggunaan obat berulang perlu dibahas dengan tenaga kesehatan.'),
                $this->q('Sakit kepala mendadak sangat berat disertai kelemahan anggota tubuh harus bagaimana?', 'Segera cari pertolongan medis', ['Tidur saja dan tidak memberi tahu siapa pun', 'Berolahraga berat', 'Menunggu beberapa minggu'], 'Sakit kepala mendadak berat atau gejala saraf merupakan tanda bahaya yang perlu segera dinilai.'),
                $this->q('Kebiasaan apa yang dapat membantu mencegah sembelit ringan?', 'Menambah serat bertahap, cukup cairan sesuai kondisi, dan bergerak', ['Mengurangi semua sayur dan buah', 'Menahan dorongan buang air besar', 'Menghentikan obat resep sendiri'], 'Serat, cairan yang sesuai kondisi, aktivitas, dan rutinitas toilet dapat membantu kebiasaan buang air besar.'),
                $this->q('Sembelit disertai darah pada tinja atau nyeri perut hebat sebaiknya bagaimana?', 'Diperiksa oleh tenaga kesehatan', ['Diabaikan karena pasti sembelit biasa', 'Ditangani dengan menghentikan minum', 'Menunggu sampai berbulan-bulan'], 'Darah, nyeri berat, muntah, atau keluhan menetap perlu penilaian medis.'),
                $this->q('Apa langkah sederhana yang dapat meredakan biang keringat?', 'Pindah ke tempat sejuk dan gunakan pakaian longgar', ['Menutup ruam dengan lapisan berminyak tebal', 'Berada lebih lama di tempat panas', 'Memakai pakaian berlapis ketat'], 'Biang keringat sering membaik saat kulit didinginkan dan tidak tertutup rapat.'),
                $this->q('Ruam disertai demam atau nanah sebaiknya bagaimana?', 'Minta penilaian tenaga kesehatan', ['Dianggap selalu biang keringat biasa', 'Digosok kuat sampai kering', 'Ditutup dengan pakaian ketat'], 'Demam, nanah, nyeri, atau ruam yang meluas dapat menandakan masalah lain dan perlu diperiksa.'),
                $this->q('Apakah semua mata merah atau konjungtivitis menular?', 'Tidak; penyebabnya dapat berupa infeksi, alergi, atau iritasi', ['Ya, semua jenis selalu menular', 'Tidak, tidak ada jenis yang menular', 'Hanya menular melalui udara terbuka'], 'Konjungtivitis memiliki berbagai penyebab; sebagian jenis infeksi dapat menular melalui tangan atau benda.'),
                $this->q('Mata merah disertai nyeri hebat atau penglihatan kabur sebaiknya bagaimana?', 'Segera diperiksa oleh tenaga kesehatan', ['Mengucek mata lebih kuat', 'Tetap memakai lensa kontak tanpa jeda', 'Menggunakan obat tetes milik orang lain'], 'Nyeri, silau berat, atau gangguan penglihatan bukan gejala ringan biasa dan perlu dinilai.'),
                $this->q('Apa tanda yang dapat muncul pada dehidrasi ringan?', 'Haus, mulut kering, atau urine lebih gelap dan sedikit', ['Penglihatan membaik mendadak', 'Ruam di telapak tangan saja', 'Batuk berdarah'], 'Rasa haus, mulut kering, dan perubahan urine dapat menunjukkan kekurangan cairan.'),
                $this->q('Bingung, pingsan, atau tidak mampu minum saat kekurangan cairan berarti apa?', 'Perlu pertolongan medis segera', ['Cukup menunggu tanpa pemantauan', 'Tanda bahwa tubuh sudah pulih', 'Alasan untuk menghentikan semua cairan'], 'Perubahan kesadaran, pingsan, dan tidak mampu minum merupakan tanda bahaya.'),
                $this->q('Apa kebiasaan aman untuk mengurangi pegal setelah aktivitas?', 'Tingkatkan beban bertahap dan beri waktu pemulihan', ['Langsung melakukan olahraga berat tanpa pemanasan', 'Mengabaikan nyeri berat dan kelemahan', 'Menggunakan obat orang lain'], 'Peningkatan aktivitas perlahan, pemanasan, dan pemulihan membantu mengurangi risiko ketegangan otot.'),
                $this->q('Nyeri otot disertai urine gelap dan kelemahan berat harus bagaimana?', 'Segera mencari penilaian medis', ['Menunggu tanpa memberi tahu siapa pun', 'Melanjutkan olahraga berat', 'Membatasi semua cairan tanpa saran'], 'Urine gelap dan kelemahan berat bersama nyeri otot dapat menandakan kondisi serius.'),
                $this->q('Apa yang biasanya memicu rinitis alergi?', 'Paparan alergen seperti tungau debu atau serbuk sari', ['Kontak tangan dengan orang yang bersin selalu menularkan', 'Makanan matang yang aman', 'Air minum bersih'], 'Rinitis alergi merupakan respons terhadap pemicu tertentu dan tidak menular.'),
                $this->q('Apa cara yang masuk akal untuk mengelola rinitis alergi ringan?', 'Kenali pemicu dan kurangi paparan yang diketahui', ['Menghindari semua makanan tanpa pemeriksaan', 'Menggunakan antibiotik sendiri', 'Mengabaikan sesak napas'], 'Mengenali pemicu membantu; mengi atau sesak memerlukan konsultasi/pertolongan medis.'),
                $this->q('Apa arti keluhan dispepsia ringan yang berulang?', 'Keluhan perut atas memiliki beragam kemungkinan penyebab', ['Pasti hanya masuk angin', 'Selalu infeksi menular', 'Selalu dapat didiagnosis dari satu gejala'], 'Istilah masuk angin bukan diagnosis; keluhan menetap atau tanda bahaya perlu diperiksa.'),
                $this->q('Dispepsia disertai muntah darah atau tinja hitam harus bagaimana?', 'Segera mencari pertolongan medis', ['Menunggu tanpa pemantauan', 'Menghentikan semua makanan dan minuman', 'Menganggapnya keluhan biasa'], 'Muntah darah atau tinja hitam merupakan tanda bahaya saluran cerna.'),
                $this->q('Apakah semua biduran akut pasti disebabkan alergi makanan?', 'Tidak; pemicu dapat beragam atau tidak diketahui', ['Ya, selalu alergi makanan', 'Ya, selalu menular', 'Tidak, biduran tidak pernah gatal'], 'Urtikaria dapat muncul karena berbagai pemicu dan penyebabnya tidak selalu diketahui.'),
                $this->q('Biduran disertai bengkak lidah atau sesak berarti apa?', 'Keadaan darurat yang memerlukan pertolongan segera', ['Keluhan ringan yang selalu dapat ditunggu', 'Tanda bahwa ruam sudah sembuh', 'Alasan untuk menggaruk kulit'], 'Pembengkakan lidah/tenggorokan, sesak, atau pingsan dapat menandakan reaksi berat.'),
                $this->q('Apa yang dapat membantu mengurangi mabuk perjalanan?', 'Melihat titik jauh yang stabil dan mengurangi menatap layar', ['Membaca terus selama kendaraan bergerak', 'Menutup ventilasi sepenuhnya', 'Mengonsumsi obat orang lain'], 'Pandangan ke titik stabil dan mengurangi pekerjaan dekat membantu sebagian orang.'),
                $this->q('Muntah terus-menerus selama perjalanan sebaiknya bagaimana?', 'Cari penilaian medis, terutama bila tidak mampu minum', ['Abaikan walau urine sangat sedikit', 'Teruskan perjalanan tanpa jeda', 'Hentikan semua cairan'], 'Muntah yang menetap dapat menyebabkan dehidrasi dan membutuhkan penilaian.'),
                $this->q('Apa kebiasaan yang membantu saat mata lelah karena layar?', 'Ambil jeda dan alihkan pandangan ke objek jauh', ['Menatap layar tanpa jeda', 'Meningkatkan silau layar', 'Mengucek mata terus-menerus'], 'Jeda teratur, jarak nyaman, dan mengurangi silau dapat membantu keluhan mata lelah.'),
                $this->q('Pandangan kabur yang menetap setelah beristirahat perlu bagaimana?', 'Jadwalkan pemeriksaan mata', ['Menganggapnya pasti akibat layar', 'Menggunakan obat tetes sembarang', 'Menunda pemeriksaan tanpa batas'], 'Gangguan penglihatan yang menetap perlu dinilai untuk mencari penyebab yang tepat.'),
                $this->q('Bagaimana mengurangi risiko kutu air di sela jari?', 'Keringkan kaki dan sela jari serta ganti kaus kaki lembap', ['Memakai sepatu basah terus-menerus', 'Berbagi handuk', 'Berjalan tanpa alas kaki di kamar mandi umum'], 'Jamur tumbuh baik di tempat hangat dan lembap; menjaga kaki tetap kering membantu mengurangi risiko.'),
                $this->q('Kutu air dapat menyebar melalui apa?', 'Permukaan lembap atau barang pribadi yang terkontaminasi', ['Udara terbuka dari jarak jauh', 'Gigitan nyamuk', 'Berjabat tangan saja'], 'Jamur kulit dapat berpindah melalui kontak atau benda/permukaan yang terkontaminasi.'),
                $this->q('Apa penyebab umum panu?', 'Pertumbuhan berlebih ragi yang normal hidup di kulit', ['Kurang mandi saja', 'Gigitan nyamuk', 'Infeksi yang selalu menular lewat udara'], 'Panu berhubungan dengan pertumbuhan ragi kulit dan bukan bukti kurang menjaga kebersihan.'),
                $this->q('Apakah panu biasanya menular melalui kontak biasa?', 'Tidak, ragi penyebabnya umumnya sudah hidup normal di kulit', ['Ya, melalui udara dari jarak jauh', 'Ya, melalui berjabat tangan saja', 'Ya, semua orang yang tinggal serumah pasti tertular'], 'Panu tidak biasanya menyebar lewat kontak biasa; kekambuhan dapat terjadi.'),
                $this->q('Apakah jerawat ringan selalu disebabkan kulit yang kotor?', 'Tidak; pori tersumbat, minyak, hormon, dan peradangan dapat berperan', ['Ya, selalu karena jarang mandi', 'Ya, jerawat menular lewat udara', 'Tidak, jerawat tidak pernah meradang'], 'Jerawat bukan sekadar masalah kebersihan dan tidak menular.'),
                $this->q('Kebiasaan apa yang sebaiknya dihindari pada jerawat?', 'Memencet atau mengorek jerawat', ['Membersihkan kulit dengan lembut', 'Memilih produk tidak menyumbat pori', 'Menghapus riasan sebelum tidur'], 'Memencet jerawat dapat memperburuk peradangan dan meningkatkan risiko bekas luka.'),
                $this->q('Apakah ketombe ringan menular?', 'Tidak; ketombe bukan infeksi yang menular', ['Ya, melalui udara', 'Ya, selalu melalui sisir', 'Ya, melalui berjabat tangan'], 'Ketombe berkaitan dengan kondisi kulit kepala dan bukan tanda seseorang tidak bersih.'),
                $this->q('Kapan ketombe perlu diperiksakan?', 'Bila kulit kepala sangat merah, berkerak tebal, atau rambut rontok bercak', ['Setiap ada satu serpihan kecil', 'Tidak pernah', 'Hanya saat rambut basah'], 'Gejala berat atau menetap mungkin memerlukan penilaian untuk memastikan penyebabnya.'),
                $this->q('Apa posisi yang dianjurkan saat mimisan?', 'Duduk condong ke depan sambil menekan bagian lunak hidung', ['Berbaring telentang dan menengadahkan kepala', 'Meniup hidung sekuatnya', 'Memasukkan benda jauh ke hidung'], 'Posisi condong ke depan dan tekanan pada bagian lunak hidung membantu pertolongan pertama.'),
                $this->q('Mimisan banyak yang tidak berhenti setelah tekanan terus-menerus perlu bagaimana?', 'Segera mencari pertolongan medis', ['Menunggu tanpa batas', 'Berolahraga agar cepat berhenti', 'Mengabaikan bila terasa lemas'], 'Perdarahan yang banyak atau tidak berhenti sekitar 15–20 menit perlu penilaian segera.'),
                $this->q('Kebiasaan apa yang mendukung tidur lebih teratur?', 'Waktu bangun konsisten dan rutinitas menenangkan sebelum tidur', ['Minum kafein menjelang tidur', 'Menggunakan alkohol agar cepat terlelap', 'Mengubah jadwal setiap malam'], 'Rutinitas dan jadwal yang konsisten dapat membantu tidur; insomnia menetap perlu dibahas dengan tenaga kesehatan.'),
                $this->q('Insomnia yang berlangsung beberapa minggu dan mengganggu aktivitas sebaiknya bagaimana?', 'Konsultasikan dengan tenaga kesehatan', ['Gunakan obat tidur milik orang lain', 'Abaikan selamanya', 'Hentikan semua aktivitas siang hari'], 'Keluhan menetap atau berdampak pada fungsi sehari-hari perlu dinilai untuk mencari penyebab dan bantuan yang tepat.'),
            ],
        ];
    }

    private function q(string $question, string $correct, array $incorrect, string $explanation): array
    {
        return [
            'question' => $question,
            'correct_option' => $correct,
            'incorrect_options' => $incorrect,
            'explanation' => $explanation,
        ];
    }
}
