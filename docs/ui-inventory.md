# Inventaris UI

Sumber visual yang dikonfirmasi adalah aplikasi Laravel di akar proyek. Semua lokasi Blade di bawah relatif terhadap akar repositori. Implementasi PHP native berada di `native/`.

| Area referensi | Halaman atau komponen | Lokasi |
| --- | --- | --- |
| Kerangka aplikasi | Layout tamu dan pengguna, navigasi per peran, menu seluler | `resources/views/layout.blade.php`, `partials/navigation.blade.php` di direktori view |
| Autentikasi | Masuk, lupa kata sandi, atur ulang kata sandi | `resources/views/auth.blade.php` |
| Beranda | Koleksi arsip, arsip terbaru, pintasan ruang kerja | `resources/views/dashboard.blade.php` |
| Bagian | Halaman bagian berbasis konfigurasi | `resources/views/section.blade.php` |
| Arsip | Daftar, filter, paginasi, detail, tambah dan ubah, pengaturan akses | `resources/views/archives/` |
| Master data | Daftar dan formulir akun, unit, klasifikasi, jadwal retensi, cabang pohon, pesan hasil | `resources/views/master/` |
| Operasional | Peminjaman, penyusutan, laporan | `resources/views/operations/` |
| Audit | Daftar aktivitas | `resources/views/audit/index.blade.php` |
| Kesalahan | Halaman 403, 413, 415, 419, 429 | `resources/views/errors/` |
| Partial bersama | Input, select, ikon SVG | `resources/views/components/` |
| Aset | Stylesheet, perilaku interaktif, foto arsip | `public/arsip.css`, `public/arsip.js`, `public/images/archive-still-life.webp` |

Referensi menggunakan font stack sistem pada `public/arsip.css`. Tidak ada berkas font atau dependensi CDN yang dirujuk. Halaman profil dan panduan komponen memakai pola metadata, kartu, formulir, dan tabel dari referensi.
