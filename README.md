# Pencegahan Penyakit

Aplikasi edukasi kesehatan berbahasa Indonesia untuk mencari informasi pencegahan penyakit. Konten ini bersifat edukasi, bukan pengganti diagnosis, pemeriksaan, atau saran tenaga kesehatan.

## Persyaratan

- PHP 8.1 atau lebih baru dan Composer
- MySQL 8+ (atau MariaDB yang kompatibel)
- Node.js dan npm
- Ekstensi PHP Laravel yang diperlukan, termasuk `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, dan `dom`

## Instalasi lokal

1. Siapkan database kosong, misalnya `pencegahan_penyakit`, lalu salin konfigurasi:

   ```powershell
   Copy-Item .env.example .env
   ```

2. Pasang dependensi PHP dan JavaScript:

   ```powershell
   composer install
   npm install
   ```

3. Isi `.env` dengan koneksi database dan kata sandi admin yang kuat (minimal 12 karakter):

   ```dotenv
   APP_NAME="Pencegahan Penyakit"
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pencegahan_penyakit
   DB_USERNAME=root
   DB_PASSWORD=
   ADMIN_DEFAULT_PASSWORD=ganti-dengan-kata-sandi-kuat-minimal-12-karakter
   ```

   Jangan gunakan contoh kata sandi di atas untuk server atau akun nyata dan jangan commit file `.env`.

4. Buat application key, jalankan migrasi dan seeder, siapkan penyimpanan unggahan, lalu buat aset produksi:

   ```powershell
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan storage:link
   npm run build
   ```

   `migrate:fresh` menghapus semua tabel. Gunakan hanya untuk database lokal yang boleh direset.

5. Jalankan aplikasi:

   ```powershell
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000`. Akun admin yang dibuat seeder menggunakan email `admin@example.com` dan nilai `ADMIN_DEFAULT_PASSWORD` dari `.env`; masuk ke `/admin`.

## Registrasi dan email OTP

Pengguna baru baru dibuat setelah kode OTP enam digit yang dikirim ke email berhasil diverifikasi. Kode berlaku lima menit, hanya berlaku satu kali, maksimal lima percobaan, dan permintaan kode baru dibatasi minimal 60 detik. Password selama proses pendaftaran disimpan dalam bentuk hash di tabel `registration_otps`; session hanya menyimpan ID pendaftaran sementara. Data pendaftaran yang belum selesai dibersihkan setelah satu hari melalui scheduler Laravel; pastikan `php artisan schedule:run` dijalankan setiap menit pada server production.

Atur transport email di `.env` tanpa memasukkan kredensial ke source code. Untuk Gmail, gunakan App Password (bukan kata sandi akun Gmail):

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=alamat-email-pengirim@gmail.com
MAIL_PASSWORD=app-password-smtp
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=alamat-email-pengirim@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

Setelah mengubah konfigurasi, jalankan `php artisan config:clear`. Alternatif untuk pengujian lokal adalah Mailpit: gunakan host `mailpit`, port `1025`, tanpa username/password dan tanpa enkripsi, lalu lihat email di antarmuka Mailpit. Mailtrap atau layanan email testing lain dapat digunakan dengan mengganti host, port, username, dan password SMTP sesuai kredensial sandbox. Untuk pengujian otomatis, pengiriman email dipalsukan oleh PHPUnit sehingga tidak memerlukan SMTP sungguhan.

Pada deployment, jalankan migrasi baru dengan `php artisan migrate` (jangan memakai `migrate:fresh` pada database berisi data). Email yang berhasil diverifikasi akan memiliki `email_verified_at`; akun tidak otomatis diloginkan, sehingga pengguna masuk melalui halaman login.

## Deployment ke Vercel dengan TiDB

Proyek ini memakai Docker dengan FrankenPHP, sesuai runtime Container Vercel. Hubungkan repositori ke Vercel dengan root directory di root proyek. Jika Vercel memilih framework lain, ubah preset proyek menjadi **Container**. Docker build menjalankan `npm ci` dan `npm run build`, lalu memasang dependensi Composer production.

Atur environment variables berikut di **Vercel > Settings > Environment Variables** untuk Production (dan Preview bila diperlukan):

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...                       # buat sekali dengan `php artisan key:generate --show`
APP_URL=https://domain-anda
DB_CONNECTION=mysql
DB_HOST=host-dari-TiDB
DB_PORT=port-dari-TiDB
DB_DATABASE=nama-database
DB_USERNAME=user-dari-TiDB
DB_PASSWORD=password-dari-TiDB
MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt
```

Salin host, port, nama database, dan kredensial persis dari halaman koneksi TiDB. Image menyediakan CA bundle Linux di path tersebut. Jika `MYSQL_ATTR_SSL_CA` sudah pernah diisi, **ganti nilainya** dari path lokal Windows (misalnya `C:/laragon/...`) menjadi `/etc/ssl/certs/ca-certificates.crt`, lalu redeploy. Jangan masukkan kredensial database ke file yang di-commit. `APP_KEY` harus tetap sama untuk setiap deployment di environment yang sama.

Jalankan migrasi satu kali terhadap database TiDB sebelum menerima trafik, dari lingkungan yang memiliki koneksi ke database:

```powershell
php artisan migrate --force
```

Migrasi membuat tabel `sessions` yang dipakai konfigurasi deployment agar login dan session OTP tersimpan di TiDB. Jangan menjalankan `migrate:fresh` di database produksi. Cache proses memakai driver `array`; queue menggunakan `sync`.

Deploy melalui integrasi Git Vercel atau jalankan `vercel deploy --prod` dari root proyek. Sistem berkas container tidak persisten: gambar yang diunggah melalui admin tidak dijamin tersedia setelah instance berganti. Jangan mengandalkan penyimpanan lokal untuk file upload produksi; hubungkan object storage persisten sebelum mengaktifkan upload gambar.

## Pengujian

```powershell
php artisan test
vendor\bin\pint --test
npm run build
```

Pengujian menggunakan SQLite in-memory agar tidak memerlukan server MySQL. Untuk menjalankan aplikasi, gunakan database yang dikonfigurasi di `.env`.

## Struktur utama

- `app/Http/Controllers/Public` dan `resources/views/public`: halaman publik, pencarian, kuis, kalkulator, serta informasi.
- `app/Http/Controllers/Admin`, `app/Http/Requests/Admin`, dan `resources/views/admin`: dashboard dan pengelolaan konten.
- `app/Models` dan `database/migrations`: model, relasi, serta skema basis data.
- `database/seeders/HealthContentCatalog.php`: katalog 60 penyakit, kategori, kelompok langkah pencegahan, dan sumber rujukan.
- `database/seeders`: seeder kategori, penyakit, langkah pencegahan, kuis, artikel, serta akun admin.
- `routes/web.php`: rute publik, autentikasi, dan admin.

Seeder menyediakan 60 penyakit dengan sedikitnya lima langkah pencegahan dan lima kuis per kategori. Rujukan WHO ditautkan pada entri terkait; portal Kementerian Kesehatan disertakan sebagai pintu masuk informasi nasional. Verifikasi kembali setiap konten dan perubahan pedoman melalui WHO, Kementerian Kesehatan RI, serta tenaga kesehatan sebelum dipublikasikan sebagai panduan resmi. Jadwal imunisasi dapat berubah dan harus dicocokkan dengan jadwal nasional terkini.

## Pengembangan lanjutan

- Sediakan API terversi dengan autentikasi dan pembatasan akses yang sesuai.
- Tambahkan bahasa lain melalui berkas terjemahan dan peninjauan penerjemah kesehatan.
- Buat pengingat imunisasi yang dapat disesuaikan dengan jadwal nasional dan persetujuan pengguna.
- Kembangkan PWA dengan cache offline yang aman dan penanda tanggal pembaruan konten.
