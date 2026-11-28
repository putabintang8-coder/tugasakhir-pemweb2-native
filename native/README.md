# Web Arsip Digital · PHP native

Fase 2 menyediakan pengelolaan unit kerja, pengguna, jadwal retensi, dan klasifikasi untuk Super Admin. Aplikasi memakai PHP, PDO MySQL dan templat PHP. Sumber desain adalah [PRD dan ERD versi 0.2](../docs/PRD-ERD.md).

## Menjalankan

Jalankan perintah dari direktori `native/`. Gunakan MySQL 8.0.16 atau lebih baru agar CHECK diberlakukan, Composer, dan PHP dengan ekstensi pdo_mysql. Runtime mendukung PHP 8.2+. Instalasi pengembangan dengan composer.lock memakai PHP 8.3+ untuk PHPUnit 12, serta DOM, mbstring, XML dan pdo_sqlite untuk pengujian terisolasi. Untuk runtime PHP 8.2 gunakan `composer install --no-dev`.

Pada Ubuntu/Debian dengan MySQL 8 terpasang, jalankan `composer install` lalu `bash bin/setup-local.sh` untuk menyiapkan database dan akun demo. Skrip memakai sudo saat perlu menyalakan layanan MySQL dan membuat akun database lokal. Setelah itu jalankan `composer serve`. Untuk server MySQL yang dikelola sendiri, ikuti langkah berikut.

1. Jalankan `composer install`. Pada pemasangan baru, salin `.env.example` ke `.env`.
2. Siapkan database kosong bernama `arsip_native` dengan charset utf8mb4. Isi DB_HOST, DB_PORT, DB_NAME, DB_USER, dan DB_PASSWORD di `.env` dengan akun MySQL yang memiliki akses ke database tersebut. DB_SOCKET dapat diisi untuk koneksi melalui soket Unix. Pengguna migrasi memerlukan izin CREATE, INDEX dan REFERENCES selain hak tulis dan baca.
3. Jalankan perintah berikut.

```sh
php bin/migrate.php
php bin/seed.php
composer serve
```

Buka [halaman masuk](http://127.0.0.1:8080/masuk). Seed lokal menghasilkan satu akun per peran dan menyimpan email beserta kata sandi acak di `native/AKUN-LOKAL.txt` dengan izin pemilik. Seed bisa diulang dan mempertahankan password akun yang sudah ada. File akun dan .env dikecualikan dari Git. Email contoh adalah `super_admin@arsip.test`, `staf@arsip.test`, dan `pimpinan@arsip.test`.

Untuk Apache, gunakan document root `native/public`, aktifkan mod_rewrite dan izinkan .htaccess dengan AllowOverride All pada direktori itu. Contoh blok Nginx tersedia di [konfigurasi Nginx](config/nginx.conf.example). Sesuaikan jalur document root dan soket PHP-FPM. Pada deployment HTTPS, gunakan SESSION_SECURE=true dan APP_ENV=production. PHP memerlukan akses tulis ke direktori sesi, storage/logs dan storage/uploads.

## Antarmuka Fase 1b

Tampilan masuk, beranda, navigasi desktop, dan menu ponsel menggunakan markup PHP yang dikonversi dari Blade. CSS, JavaScript, ikon, dan foto mengikuti sumber Laravel di akar proyek. Server native memuat aset dari `public/assets/`. Tidak diperlukan proses Laravel untuk menjalankan versi native.

Masuk di `/masuk` lalu buka `/dashboard`. Beranda menampilkan jumlah arsip digital dan fisik serta lima arsip terbaru menurut hak pengguna. Profil tersedia untuk semua peran. Super Admin dapat membuka `/dev/styleguide` untuk mencoba komponen, paginasi, status, dan konfirmasi. Semua partial komponen dipanggil melalui `component('nama', [...])`.

## Mencoba Fase 2

Masuk sebagai Super Admin dan buka salah satu dari empat menu di sidebar atau bagian Ruang kerja pada beranda.

| Menu | Alamat | Alur yang bisa dicoba |
| --- | --- | --- |
| Direktori unit | /direktori-unit | Tambah unit, pilih induknya, lalu ubah nama atau kode. |
| Pengguna | /pengguna | Tetapkan unit, peran, dan status aktif. Saat mengubah pengguna, kosongkan kedua kolom kata sandi untuk mempertahankan sandi lama. |
| Jadwal retensi | /jadwal-retensi | Tetapkan masa aktif dan inaktif dalam tahun serta nasib akhir. |
| Pohon klasifikasi | /referensi-klasifikasi | Tambah klasifikasi induk dan anak, lalu kaitkan jadwal retensi. |

Untuk menghapus data, buka **Ubah**, buka bagian **Hapus**, lalu konfirmasi. Relasi database melindungi data yang masih dipakai. Nonaktifkan pengguna yang memiliki riwayat. Setiap perubahan master menulis satu entri audit dalam transaksi yang sama.

## Verifikasi

Jalankan `vendor/bin/phpunit` untuk tes router, CSRF, validasi, peran, penonaktifan akun dan keluaran HTML. Pengujian MySQL terpisah memakai database uji khusus. Dari direktori native, atur DB_NAME ke database uji kosong dan jalankan:

```sh
export DB_NAME=arsip_native_test
php bin/migrate.php
php bin/seed.php
RUN_MYSQL_TESTS=1 vendor/bin/phpunit
```

Tes integrasi memeriksa seeding berulang, login tiga peran, audit dan pembatasan percobaan. Login dibatasi sepuluh kegagalan per IP dalam jendela lima menit. Role dan status aktif dibaca kembali pada setiap permintaan terautentikasi.

## Asumsi

- Formulir tambah dan ubah master data menggunakan halaman tersendiri dan konfirmasi hapus seperti pada Laravel referensi. Daftar pengguna memakai paginasi 20 baris.

- Referensi visual yang dikonfirmasi adalah source Laravel di akar proyek. CSS dan JavaScript referensi disalin utuh. Profil dan styleguide memakai kelas dari kartu, metadata, formulir, dan tabel referensi. Notifikasi contoh memakai pola disclosure dan badge referensi. [Inventaris UI](../docs/ui-inventory.md)
- Navigasi hanya menampilkan tujuan native yang sudah tersedia pada fase ini. Tombol koleksi menuju bagian arsip terbaru. Tautan lupa kata sandi, tambah arsip, daftar arsip, detail dan menu fase lanjutan mengikuti kesiapan rute masing-masing. Menu ponsel memakai pola Menu dari referensi.
- Aplikasi native berdiri sendiri di direktori ini, dengan database dan kredensial demo tersendiri. Data aplikasi Laravel sebelumnya tetap berada di proyek lama.
- PRD 0.2 dan prompt sesuai mengenai ketiga peran dan 14 tabel domain. Tabel teknis schema_migrations dan login_limits menyimpan riwayat migrasi serta penghitung autentikasi.
- PRD mencakup reset kata sandi pada MVP, filter tag pada pencarian, serta ekspor Excel dan PDF. Pembagian fase pada prompt hanya menempatkan login/logout di Fase 1. Reset kata sandi masih menjadi pekerjaan MVP. Filter tag dan kedua format ekspor mengikuti fase fitur masing-masing.
- Halaman ruang kerja berfungsi sebagai tujuan login. Statistik dan laporan masuk Fase 5b, daftar serta detail arsip masuk Fase 3. Penyimpanan memakai direktori privat sejak Fase 1.
