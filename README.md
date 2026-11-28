# Web Arsip Digital

Implementasi PHP native telah mencapai Fase 2, dengan pengelolaan unit, pengguna, jadwal retensi dan pohon klasifikasi untuk Super Admin sesuai PRD versi 0.2. Jalankan dari direktori `native/`. Langkah konfigurasi MySQL, migrasi, akun demo, pengujian dan server tersedia di [panduan aplikasi native](native/README.md).

## Versi Laravel sebelumnya

Aplikasi arsip satu instansi. Sampai Fase 5, aplikasi menyediakan master data, arsip digital dan fisik, pencarian teks penuh, akses berkas berdasarkan izin, log audit, penyusutan, peminjaman, serta laporan Excel dan PDF. Basis data mencakup 12 tabel domain pada [PRD dan ERD](docs/PRD-ERD.md).

## Menjalankan di komputer ini

Dari direktori proyek, jalankan `composer serve`, lalu buka [halaman masuk](http://localhost:8000/masuk). Dependensi PHP, kunci aplikasi, basis data SQLite, dan akun contoh telah disiapkan di ruang kerja ini. Email dan kata sandi akun demo di ruang kerja ini tercatat di `AKUN-LOKAL.txt`. Tambahkan satu entri setiap kali membuat akun demo lokal baru. File ini hanya untuk pemilik ruang kerja dan dikecualikan dari Git. Kata sandi awal seeder tersimpan pada `SEED_ACCOUNT_PASSWORD` di berkas lokal `.env`.

| Peran | Email | Halaman kerja |
| --- | --- | --- |
| Super Admin | super_admin@arsip.test | Direktori unit, pengguna, dan log audit |
| Arsiparis | arsiparis@arsip.test | Klasifikasi, retensi, penyusutan, dan peminjaman |
| Staf | staf@arsip.test | Identitas unit sendiri dan peminjaman |
| Pimpinan | pimpinan@arsip.test | Ringkasan organisasi, laporan, dan log audit |

Login berhasil memperbarui waktu masuk dan mencatat satu entri audit. Penonaktifan akun berlaku pada permintaan berikutnya, termasuk untuk sesi yang masih terbuka.

## Mencoba Fase 2

- Masuk sebagai **Super Admin** dan buka **Direktori unit** untuk menambah unit serta memilih induknya. Di **Pengguna**, buat akun, pilih unit dan peran, lalu tetapkan status aktif. Saat mengedit, kosongkan kata sandi untuk mempertahankan kata sandi saat ini.
- Masuk sebagai **Arsiparis** dan buat **Jadwal retensi** dengan masa aktif, masa inaktif, dan nasib akhir. Di **Pohon klasifikasi**, tambah kode, pilih induk dan jadwalnya. Setelah disimpan, kode anak tampil di bawah induknya.
- Pilih **Ubah** pada baris data untuk mengeditnya. Opsi **Hapus** di bagian bawah formulir meminta konfirmasi. Perubahan master dan entri audit disimpan dalam satu transaksi.

## Mencoba Fase 3

1. Masuk sebagai **Staf** atau **Arsiparis**. Buka **Daftar arsip → Tambah arsip**. Isi judul, deskripsi, tanggal, klasifikasi, unit pengolah, dan kerahasiaan.
2. Untuk arsip **digital**, unggah PDF, DOCX, XLSX, JPG, atau PNG. Untuk arsip **fisik**, isi lokasi lemari atau rak. Salinan digital arsip fisik bersifat opsional.
3. Simpan dan periksa nomor referensi, tanggal akhir retensi, serta informasi berkas aktif. **Ubah arsip** dapat digunakan untuk memperbaiki metadata atau mengunggah versi pengganti. Rincian perubahan dan nomor versi tercatat pada halaman detail.
4. Buka **Daftar arsip** dengan akun peran lain untuk melihat hasil sesuai kewenangannya. Daftar memuat hingga 20 arsip per halaman. Arsiparis dapat menghapus arsip dari detail. Riwayat dan semua versi berkas tetap tersimpan.

Batas aplikasi adalah `ARCHIVE_UPLOAD_LIMIT_MB`, dengan nilai awal 50 MB. Perintah `composer serve` menjalankan server lokal dengan batas unggahan PHP 50 MB dan batas permintaan 55 MB. Untuk batas yang lebih besar atau deployment dengan PHP-FPM, sesuaikan `upload_max_filesize`, `post_max_size`, dan batas badan permintaan pada web server. Jalankan ulang proses server setelah mengubah konfigurasi PHP.

## Mencoba Fase 4

Pada instalasi yang sudah berisi data, jalankan `php artisan migrate`. Migrasi SQLite membangun indeks dari arsip yang sudah tersimpan. MySQL menggunakan indeks FULLTEXT yang dibuat pada Fase 1.

1. Di **Daftar arsip**, cari kata pada judul atau deskripsi, atau ketik bagian nomor referensi. Buka **Filter arsip** untuk menggabungkan klasifikasi, unit, rentang tanggal arsip (inklusif), kerahasiaan, status, dan tag. Pilihan tag berasal dari arsip yang dapat dilihat pengguna. Kata kunci dan filter tetap berlaku saat berpindah halaman.
2. Sebagai **Arsiparis**, buka detail arsip rahasia dan pilih **Kelola izin**. Pilih satu pengguna atau satu unit, tentukan tingkat izin, lalu simpan. Untuk mengganti tingkat izin, simpan pilihan baru bagi penerima yang sama. Gunakan **Cabut izin** untuk menghapus pemberian tersebut.
3. Masuk sebagai penerima izin dan buka detail arsip. **Pratinjau** membuka PDF, JPG, atau PNG dalam tab baru. **Unduh berkas** mengirim versi aktif melalui controller setelah pemeriksaan izin.
4. Masuk sebagai **Pimpinan** atau **Super Admin** dan buka **Log audit**. Halaman menampilkan waktu WIB, pelaku, aktivitas, objek, serta IP. Entri pratinjau dan unduhan menyertakan nomor versi. Perubahan izin menampilkan penerima serta izin sebelum dan sesudah.

## Mencoba Fase 5

1. Di detail arsip digital, unggah pengganti melalui **Ubah arsip**. **Riwayat versi berkas** menampilkan versi, pengunggah dan waktu. Setiap unduhan versi memeriksa izin saat ini dan mencatat nomor versi di log audit.
2. Sebagai **Staf**, buka detail arsip fisik yang dapat diakses. Isi tujuan dan tanggal harus kembali. Sebagai **Arsiparis**, buka **Peminjaman**, setujui atau tolak pengajuan, lalu catat penyerahan dan pengembalian. Satu arsip dapat memiliki satu pengajuan atau peminjaman berjalan.
3. Jalankan `php artisan arsip:perbarui-status` untuk mencoba pemeriksaan sekarang. Arsip yang masa aktifnya habis menjadi inaktif. Ketika masa retensi habis, **Penyusutan** menampilkan usulan dengan rekomendasi jadwal dan pengingat di beranda Arsiparis. Peminjaman yang sudah diserahkan dan melewati jatuh tempo menjadi terlambat.
4. Sebagai **Arsiparis**, tetapkan keputusan beserta alasan. **Dinilai kembali** memerlukan tanggal tinjau berikutnya. Keputusan **Musnah** dan **Permanen** memperbarui status secara manual. Riwayat dan bukti perubahan tersimpan.
5. Sebagai **Pimpinan**, pilih **Laporan** untuk melihat jumlah arsip digital dan fisik menurut status, lalu unduh sebagai XLSX atau PDF. Beranda menampilkan jumlah arsip yang boleh dilihat pengguna. Ekspor PDF membutuhkan Ghostscript dengan perintah `gs` tersedia di PATH.

Pemeriksaan dijadwalkan pukul **00.05 WIB**. Untuk pengembangan, jalankan `php artisan schedule:work` di terminal kedua selama aplikasi digunakan. Pada server, jalankan `php artisan schedule:run` setiap menit dari direktori aplikasi melalui cron. Periksa pendaftaran tugas dengan `php artisan schedule:list`.

## Instalasi baru dengan MySQL

Gunakan PHP 8.3 dengan ekstensi PDO MySQL, PDO SQLite dengan FTS5 untuk pengujian, mbstring, Fileinfo, DOM, ZIP, dan ekstensi standar Laravel. Pengujian gambar juga memakai GD. Siapkan Composer 2 dan basis data kosong MySQL 8.0.16 atau lebih baru. Pengguna migrasi memerlukan hak membuat tabel, indeks, foreign key, constraint, dan trigger.

1. Jalankan `composer install` lalu `cp .env.example .env`.
2. Isi `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` serta alamat MySQL di `.env`. Tetapkan `SEED_ACCOUNT_PASSWORD` minimal 12 karakter untuk empat akun demo. Nilai acak bisa dibuat dengan `openssl rand -hex 18`.
3. Jalankan `php artisan key:generate` lalu `php artisan migrate --seed`.
4. Jalankan `composer serve` dan buka halaman masuk. Untuk instalasi di server, gunakan HTTPS dan arahkan document root ke direktori `public/`.

Untuk demonstrasi dengan SQLite, buat berkas dengan `touch database/database.sqlite`, pilih `DB_CONNECTION=sqlite` dan isi `DB_DATABASE` dengan path absolut berkas tersebut sebelum migrasi. Apit path yang mengandung spasi dengan tanda kutip ganda. Pencarian judul dan deskripsi memakai FTS5 pada SQLite dan FULLTEXT mode bahasa alami pada MySQL. Hasil untuk kata umum atau sangat pendek dapat berbeda menurut pengaturan mesin. Pencarian nomor referensi memakai kecocokan sebagian secara literal.

Pemulihan kata sandi menggunakan token sekali pakai. Pengaturan lokal `MAIL_MAILER=log` menulis pesan beserta tautannya ke `storage/logs/laravel.log`. Untuk pengiriman email, atur `MAIL_MAILER=smtp`, koneksi SMTP, `MAIL_FROM_ADDRESS`, dan `APP_URL` sesuai alamat instalasi.

Berkas arsip menggunakan disk `private` di `storage/app/private`. Untuk object storage, pasang adapter dengan `composer require league/flysystem-aws-s3-v3:^3.0`, pilih `ARCHIVE_DISK=s3`, dan konfigurasi bucket privat serta kredensial AWS. Nama berkas pada disk memakai UUID. Metadata berkas menyimpan nama asli, MIME dari isi, ukuran, dan SHA-256.

## Verifikasi

Di **basis data pengembangan yang boleh dikosongkan**, jalankan:

```sh
php artisan migrate:fresh --seed
php artisan test
```

Perintah pertama menghapus tabel sebelum membuat ulang skema. Suite PHPUnit memakai SQLite dalam memori. Pengujian mencakup login keempat akun, navigasi dan Gate per peran, logout, penonaktifan akun, pembatasan percobaan login, reset kata sandi, relasi Eloquent, soft delete, aturan penerima izin, proteksi penyimpanan, serta integritas log audit. Pengujian Fase 2 meliputi CRUD empat master, penolakan akses langsung pada setiap endpoint, siklus hierarki, penggunaan data terkait, dan kelangsungan akses administrator.

Pengujian Fase 3 memeriksa lima format unggahan, penolakan format atau ukuran yang keliru, visibilitas dan izin per peran, paginasi, nomor urut, retensi tahun kabisat, pergantian versi, serta rollback saat penulisan audit gagal.

Pengujian Fase 4 meliputi pencarian teks dan referensi, filter gabungan dan paginasi, perubahan indeks setelah penyuntingan, pemberian dan pencabutan izin, rollback bila audit gagal, isi respons pratinjau dan unduh, serta pembatasan log audit berdasarkan peran.

## Asumsi

Implementasi native mengikuti tiga peran dan 14 tabel domain pada PRD 0.2. Perbedaan cakupan rilis dan keputusan implementasi tercatat di [Asumsi PHP native](native/README.md#asumsi). Catatan berikut menjelaskan versi Laravel sebelumnya.

- Kolom tambahan `archives.next_review_on` menyimpan tanggal keputusan tinjau ulang. Usulan penyusutan berasal dari arsip inaktif yang telah mencapai tanggal ini atau tanggal akhir retensi. Jadwal klasifikasi berlaku untuk arsip aktif dan inaktif ketika pemeriksaan harian berjalan.
- Peminjaman berjalan melindungi arsip dari penghapusan, perubahan jenis, dan keputusan penyusutan sampai ditolak atau dikembalikan. Batas kembali dihitung sebagai tanggal kalender WIB. Laporan Pimpinan menghitung arsip sesuai hak lihat dan mengecualikan arsip yang telah dihapus secara lunak.

- Arsip publik dan internal dapat diunduh oleh pengguna yang berhak melihatnya. Untuk arsip rahasia, pembuat dan Arsiparis dapat melihat dan mengunduh. Penerima izin **Lihat** dapat melihat metadata dan mempratinjau PDF/gambar. Pratinjau mengirim isi berkas ke peramban. Izin **Unduh** juga membuka tindakan unduh. Izin **Sunting** mencakup unduh, dengan penyuntingan tetap mengikuti peran dan unit pengguna.
- Arsiparis mengelola izin khusus untuk arsip rahasia. Izin yang diperoleh lewat pengguna dan unit berlaku bersama. Mencabut satu pemberian mempertahankan hak yang masih diperoleh dari sumber lain.
- Audit mencatat pembukaan detail, formulir edit, pengaturan izin, pratinjau, dan permintaan unduh yang berhasil membuka berkas. Untuk arsip di luar hak lihat peninjau, log audit memakai ID arsip. Unduh dicatat saat server mulai melayani permintaan. Penyelesaian transfer di perangkat pengguna tidak dapat dipastikan oleh server.

- Nomor referensi memakai kode klasifikasi dan unit saat pembuatan serta tahun tanggal arsip. Urutan mulai dari 0001 untuk setiap kombinasi. Nomor tetap setelah metadata disunting dan tetap dicadangkan setelah penghapusan.
- Arsip baru berstatus aktif sesuai alur PRD. Total tahun retensi ditambahkan sekali pada tanggal arsip. Tanggal 29 Februari jatuh pada 28 Februari jika tahun tujuan bukan tahun kabisat. Klasifikasi tanpa jadwal menghasilkan tanggal akhir kosong.
- Staf dapat menyunting arsip publik dan internal dalam unitnya. Untuk arsip rahasia dalam unit itu, staf harus menjadi pembuat atau menerima izin edit. Pimpinan bersifat baca-saja. Super Admin mengikuti aturan kerahasiaan yang sama dengan pengguna umum. Waktu aktivitas pada detail ditampilkan dalam WIB.

- Pada Fase 2, Super Admin menetapkan satu dari empat peran yang tersedia. Minimal satu Super Admin harus tetap aktif agar instansi selalu dapat mengelola akun.
- Unit dan klasifikasi dapat memiliki beberapa akar. Pemindahan cabang mempertahankan turunannya. Basis data mempertahankan referensi saat penghapusan, termasuk riwayat login dan arsip yang sudah dihapus secara lunak. Untuk menutup akses pengguna yang memiliki riwayat, pilih status **Nonaktif**.

- Berkas sumber yang tersedia bernama `PRD & ERD — Web Arsip Digital.md` di akar proyek. `docs/PRD-ERD.md` merupakan tautan ke dokumen yang sama.
- ERD menetapkan `users.password_hash`. Model autentikasi Laravel memetakan kata sandi ke kolom itu. Tabel token pemulihan dan kolom teknis `remember_token` mendukung autentikasi. Registrasi publik ditutup karena Super Admin bertanggung jawab atas akun instansi.
- Nilai kategoris memakai `VARCHAR` dengan batas nilai di database sesuai ERD. Basis data juga memeriksa tepat satu penerima izin dan menolak mutasi pada entri audit. Pivot tag memakai primary key gabungan. Pimpinan dan Auditor memakai peran `pimpinan`.
- FR-01 memasukkan reset kata sandi ke Fase 1. Autentikasi dua faktor bersifat opsional. Sesuai FR-06, pencarian kelak mencakup nomor arsip dan filter tag. FR-13 mencakup ekspor Excel dan PDF. Antarmuka pengelolaan tag tetap P2.
- Paket lokal yang tersedia adalah Laravel 13.34 dengan PHP 8.3. Aplikasi menggunakan autentikasi sesi dan broker kata sandi Laravel serta Blade dan CSS lokal. Aset Fase 1 dapat digunakan tanpa build JavaScript atau akses CDN.
- Jadwal retensi dan struktur organisasi pada seeder merupakan contoh demonstrasi. Menjalankan seeder kembali mempertahankan kata sandi akun yang sudah ada.
- Direktori `.git` di ruang kerja ini hanya dapat dibaca. Riwayat commit lokal disimpan di `.git-local`. Dari akar proyek, gunakan `git --git-dir=.git-local --work-tree=. log --oneline` untuk melihatnya. Pada clone Git biasa gunakan perintah Git standar.
