# PRD & ERD — Web Arsip Digital

Versi 0.2 (draft) · 28 November 2026

Asumsi dasar dokumen ini: sistem arsip dokumen digital untuk satu organisasi atau instansi (bukan web archiving seperti Wayback Machine). Bagian berlabel \[ASUMSI\] mudah diganti sesuai kebutuhan sebenarnya.

# Bagian A — PRD

## 1. Ringkasan

Web Arsip adalah aplikasi web untuk menyimpan, mengelola, mencari, dan mengamankan arsip (dokumen digital serta pencatatan arsip fisik) dalam satu sistem, lengkap dengan klasifikasi, kontrol akses, jejak audit, dan pengelolaan masa retensi.

## 2. Latar Belakang & Masalah

- Arsip tersebar di folder lokal, email, flashdisk, dan lemari fisik, sehingga sulit dicari.
- Penamaan dan klasifikasi arsip tidak konsisten antar unit kerja.
- Tidak ada kontrol siapa yang boleh melihat atau mengubah arsip, dan tidak ada jejak perubahan.
- Masa retensi tidak dipantau, sehingga arsip menumpuk atau terhapus tanpa prosedur.

## 3. Tujuan & Metrik Sukses

| Tujuan | Metrik | Target \[ASUMSI\] |
| --- | --- | --- |
| Arsip mudah ditemukan | Waktu rata-rata menemukan arsip | < 30 detik |
| Arsip terstruktur | Persentase arsip dengan metadata lengkap | ≥ 95% |
| Aman dan terlacak | Persentase aktivitas tercatat di audit log | 100% |
| Adopsi | Pengguna aktif bulanan | ≥ 80% dari pengguna terdaftar |

## 4. Di Luar Lingkup (Versi 1)

- Web crawling atau pengarsipan situs eksternal.
- Tanda tangan digital tersertifikasi.
- OCR lanjutan dan klasifikasi otomatis berbasis AI (masuk backlog).
- Aplikasi mobile native (cukup web responsif).

## 5. Pengguna & Peran

| Peran | Deskripsi | Hak utama |
| --- | --- | --- |
| Super Admin | Satu-satunya admin; mengelola sistem sekaligus arsip | Kelola pengguna, peran, unit kerja, dan pengaturan sistem; CRUD arsip, klasifikasi, dan jadwal retensi; approval peminjaman dan penyusutan; kirim permintaan revisi ke Staf; akses ke semua arsip |
| Staf | Pembuat dan pengunggah arsip | Upload dan edit arsip unit sendiri, cari arsip yang diizinkan, ajukan peminjaman, terima dan tindak lanjuti permintaan revisi |
| Pimpinan / Auditor | Peninjau | Lihat arsip sesuai izin, dashboard, laporan, dan audit log |

## 6. User Stories

- Sebagai Staf, saya ingin mengunggah arsip beserta metadata agar arsip tersimpan rapi dan mudah ditemukan.
- Sebagai Staf, saya ingin mencari arsip dengan kata kunci dan filter agar tidak perlu membuka folder satu per satu.
- Sebagai Super Admin, saya ingin mengelompokkan arsip dengan kode klasifikasi dan jadwal retensi agar penyusutan arsip tertib.
- Sebagai Super Admin, saya ingin menyetujui atau menolak permintaan peminjaman arsip fisik agar peredaran arsip terkontrol.
- Sebagai Pimpinan, saya ingin melihat dashboard dan laporan agar tahu kondisi arsip organisasi.
- Sebagai Auditor, saya ingin melihat siapa yang mengakses atau mengubah arsip tertentu agar ada akuntabilitas.
- Sebagai Super Admin, saya ingin mengatur pengguna, peran, dan unit kerja agar akses sesuai kewenangan.
- Sebagai Super Admin, saya ingin mengirim catatan revisi ke Staf pembuat arsip jika ada data atau file yang salah, agar arsip diperbaiki tanpa harus menghubungi satu per satu.
- Sebagai Staf, saya ingin menerima notifikasi beserta catatan revisi dari Super Admin, lalu menandai arsip sudah diperbaiki agar kesalahan cepat teratasi.

## 7. Kebutuhan Fungsional

| ID | Fitur | Deskripsi | Prioritas |
| --- | --- | --- | --- |
| FR-01 | Autentikasi | Login email dan password, reset password, 2FA (opsional) | P0 |
| FR-02 | Manajemen pengguna & peran | CRUD pengguna, penetapan peran, aktif/nonaktif | P0 |
| FR-03 | Manajemen unit kerja | Struktur unit kerja berhierarki | P0 |
| FR-04 | Klasifikasi arsip | Pohon kode klasifikasi yang terhubung ke jadwal retensi | P0 |
| FR-05 | Input & upload arsip | Form metadata, upload file (PDF, DOCX, XLSX, gambar), validasi tipe dan ukuran, nomor arsip unik | P0 |
| FR-06 | Pencarian & filter | Pencarian teks (judul, deskripsi, nomor arsip); filter klasifikasi, unit, tanggal, kerahasiaan, status, tag | P0 |
| FR-07 | Preview & unduh | Preview PDF dan gambar di browser; unduh sesuai izin | P0 |
| FR-08 | Kontrol akses | Tingkat kerahasiaan dan izin per arsip untuk user atau unit | P0 |
| FR-09 | Audit log | Catat login, lihat, unduh, ubah, hapus, perubahan izin, dan permintaan revisi | P0 |
| FR-10 | Versi file | Upload ulang menjadi versi baru, riwayat versi dapat dilihat | P1 |
| FR-11 | Retensi & penyusutan | Status arsip berubah aktif → inaktif → musnah/permanen sesuai jadwal retensi; pengingat ke Super Admin | P1 |
| FR-12 | Peminjaman arsip fisik | Pengajuan, approval, jatuh tempo, pengembalian | P1 |
| FR-13 | Dashboard & laporan | Statistik arsip, ekspor Excel/PDF | P1 |
| FR-14 | Tag | Pelabelan bebas untuk memperkaya pencarian | P2 |
| FR-15 | Notifikasi | Pengiriman notifikasi lewat email (notifikasi in-app sudah tercakup di FR-18) | P2 |
| FR-16 | Impor massal | Impor metadata via CSV dan file via ZIP | P2 |
| FR-17 | Permintaan revisi arsip | Super Admin mengirim catatan revisi ke pembuat arsip; arsip diberi penanda Perlu Revisi; Staf memperbaiki lalu menandai sudah diperbaiki; Super Admin menyelesaikan atau meminta revisi lagi | P1 |
| FR-18 | Notifikasi in-app | Ikon lonceng dengan jumlah notifikasi belum dibaca, daftar notifikasi, dan tandai dibaca; dipakai untuk permintaan revisi dan perubahan statusnya | P1 |

## 8. Kebutuhan Non-Fungsional

- Keamanan: password di-hash (bcrypt atau argon2), HTTPS, RBAC, proteksi CSRF/XSS/SQL injection, file divalidasi dan disimpan di luar webroot.
- Performa: pencarian di bawah 2 detik untuk 100 ribu arsip \[ASUMSI\]; ukuran upload hingga 50 MB (dapat dikonfigurasi).
- Ketersediaan dan backup: backup harian, target uptime 99% \[ASUMSI\].
- Integritas: checksum SHA-256 untuk setiap file.
- Soft delete: arsip tidak dihapus permanen kecuali lewat proses pemusnahan yang tercatat.
- Kompatibilitas: browser modern, tampilan responsif.
- Bahasa: Bahasa Indonesia.
- Teknologi: PHP native tanpa framework (PHP 8.x); akses database dengan PDO dan prepared statement; library pendukung hanya bila benar-benar perlu (misalnya ekspor Excel). Fitur, struktur data, dan alur di dokumen ini tidak berubah.

## 9. Alur Utama

**Upload arsip**

1. Staf login, lalu klik Tambah Arsip.
2. Isi metadata (judul, klasifikasi, tanggal arsip, tingkat kerahasiaan) dan unggah file.
3. Sistem membuat nomor arsip, menghitung tanggal akhir retensi dari jadwal retensi klasifikasi, dan menyimpan dengan status Aktif.
4. Aktivitas dicatat di audit log.

**Pencarian & akses**

1. Pengguna memasukkan kata kunci dan memilih filter.
2. Sistem hanya menampilkan arsip yang diizinkan untuk pengguna tersebut.
3. Pengguna membuka detail, preview, atau mengunduh; setiap akses tercatat.

**Peminjaman arsip fisik**

1. Staf mengajukan peminjaman (tujuan dan tanggal kembali).
2. Super Admin menyetujui atau menolak.
3. Saat arsip diserahkan status menjadi Dipinjam; saat kembali status menjadi Dikembalikan. Lewat jatuh tempo berubah menjadi Terlambat.

**Penyusutan arsip**

1. Sistem menandai arsip yang masa aktifnya habis menjadi Inaktif, lalu yang masa inaktifnya habis masuk daftar usulan.
2. Super Admin meninjau dan menetapkan nasib akhir: musnah, permanen, atau dinilai kembali.
3. Keputusan tercatat di audit log.

**Permintaan revisi arsip**

1. Super Admin menemukan masalah pada arsip (data salah, file keliru, atau metadata kurang), lalu klik Minta Revisi di halaman detail arsip dan menulis catatan.
2. Sistem membuat permintaan revisi berstatus Terbuka, memberi penanda Perlu Revisi pada arsip, dan mengirim notifikasi in-app ke Staf pembuat arsip.
3. Staf membuka notifikasi, membaca catatan, memperbaiki metadata atau mengunggah versi baru, lalu menandai Sudah Diperbaiki.
4. Super Admin menerima notifikasi dan memeriksa hasilnya, lalu menyelesaikan permintaan (Selesai) atau mengirim catatan revisi lagi.
5. Setiap langkah tercatat di audit log.

## 10. Daftar Halaman

Login · Dashboard · Daftar Arsip (cari dan filter) · Detail Arsip (metadata, file, versi, riwayat) · Form Tambah/Edit Arsip · Peminjaman · Penyusutan · Master Data (unit, klasifikasi, jadwal retensi, tag) · Pengguna & Peran · Audit Log · Laporan · Notifikasi · Permintaan Revisi · Profil.

## 11. Rencana Rilis

| Rilis | Cakupan |
| --- | --- |
| MVP | FR-01 sampai FR-09 (semua P0) |
| Rilis 2 | FR-10 sampai FR-13, FR-17, dan FR-18 (P1) |
| Rilis 3 | FR-14 sampai FR-16 (P2) |

## 12. Risiko

| Risiko | Dampak | Mitigasi |
| --- | --- | --- |
| Metadata tidak diisi lengkap | Arsip sulit dicari | Field wajib, validasi form, template per klasifikasi |
| Kebocoran arsip rahasia | Pelanggaran keamanan | RBAC ketat, audit log, enkripsi saat transit dan penyimpanan |
| Kehilangan data | Arsip hilang | Backup harian, checksum, uji restore berkala |
| Pengguna enggan beralih | Adopsi rendah | Antarmuka sederhana, pelatihan, impor massal |
| Jadwal retensi salah dikonfigurasi | Arsip dimusnahkan keliru | Pemusnahan hanya lewat persetujuan manual Super Admin |

## 13. Pertanyaan Terbuka

- Untuk instansi pemerintah (mengikuti UU No. 43 Tahun 2009 tentang Kearsipan dan JRA) atau perusahaan swasta?
- Hanya arsip digital, atau arsip fisik juga perlu dicatat dan dipinjam?
- Perkiraan volume arsip dan ukuran file?
- Preferensi hosting (cloud atau on-premise)? Teknologi sudah ditetapkan: PHP native tanpa framework.
- Perlu SSO atau integrasi dengan sistem lain?

# Bagian B — ERD

## 1. Gambaran

Database relasional (PostgreSQL atau MySQL). Semua tabel memakai primary key bigint auto-increment dan kolom created\_at/updated\_at kecuali disebutkan lain. Nilai enum disimpan sebagai varchar dengan constraint.

## 2. Diagram (Mermaid)

Salin kode di bawah ke mermaid.live atau editor yang mendukung Mermaid untuk melihat gambarnya.

```mermaid
erDiagram
    ROLES ||--o{ USERS : memiliki
    UNITS ||--o{ USERS : beranggotakan
    UNITS |o--o{ UNITS : induk_dari
    UNITS ||--o{ ARCHIVES : mengelola
    RETENTION_SCHEDULES |o--o{ CLASSIFICATIONS : mengatur
    CLASSIFICATIONS |o--o{ CLASSIFICATIONS : induk_dari
    CLASSIFICATIONS ||--o{ ARCHIVES : mengklasifikasi
    USERS ||--o{ ARCHIVES : membuat
    ARCHIVES ||--o{ ARCHIVE_FILES : memiliki
    USERS ||--o{ ARCHIVE_FILES : mengunggah
    ARCHIVES ||--o{ ARCHIVE_TAGS : diberi
    TAGS ||--o{ ARCHIVE_TAGS : dipakai
    ARCHIVES ||--o{ ARCHIVE_ACCESS : dibatasi
    USERS |o--o{ ARCHIVE_ACCESS : diberi
    UNITS |o--o{ ARCHIVE_ACCESS : diberi
    ARCHIVES ||--o{ LOANS : dipinjam
    USERS ||--o{ LOANS : meminjam
    ARCHIVES |o--o{ AUDIT_LOGS : tercatat
    USERS |o--o{ AUDIT_LOGS : melakukan
    ARCHIVES ||--o{ REVISION_REQUESTS : ditandai
    USERS ||--o{ REVISION_REQUESTS : mengirim_revisi
    USERS ||--o{ REVISION_REQUESTS : menerima_revisi
    USERS ||--o{ NOTIFICATIONS : menerima
    USERS |o--o{ NOTIFICATIONS : mengirim
    ARCHIVES |o--o{ NOTIFICATIONS : terkait
    REVISION_REQUESTS |o--o{ NOTIFICATIONS : memicu

    ROLES {
        bigint id PK
        varchar name
    }
    UNITS {
        bigint id PK
        bigint parent_id FK
        varchar code
        varchar name
    }
    USERS {
        bigint id PK
        bigint role_id FK
        bigint unit_id FK
        varchar email
        varchar name
    }
    RETENTION_SCHEDULES {
        bigint id PK
        int active_years
        int inactive_years
        varchar final_disposition
    }
    CLASSIFICATIONS {
        bigint id PK
        bigint parent_id FK
        bigint retention_schedule_id FK
        varchar code
        varchar name
    }
    ARCHIVES {
        bigint id PK
        bigint classification_id FK
        bigint unit_id FK
        bigint created_by FK
        varchar reference_number
        varchar title
        varchar confidentiality
        varchar status
        date retention_end_date
    }
    ARCHIVE_FILES {
        bigint id PK
        bigint archive_id FK
        bigint uploaded_by FK
        int version_no
        varchar storage_path
        char checksum_sha256
    }
    TAGS {
        bigint id PK
        varchar name
    }
    ARCHIVE_TAGS {
        bigint archive_id PK
        bigint tag_id PK
    }
    ARCHIVE_ACCESS {
        bigint id PK
        bigint archive_id FK
        bigint user_id FK
        bigint unit_id FK
        varchar permission
    }
    LOANS {
        bigint id PK
        bigint archive_id FK
        bigint borrower_id FK
        bigint approved_by FK
        date due_date
        varchar status
    }
    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        bigint archive_id FK
        varchar action
        timestamp created_at
    }
    REVISION_REQUESTS {
        bigint id PK
        bigint archive_id FK
        bigint requested_by FK
        bigint assigned_to FK
        varchar status
        timestamp resolved_at
    }
    NOTIFICATIONS {
        bigint id PK
        bigint user_id FK
        bigint sender_id FK
        bigint archive_id FK
        bigint revision_request_id FK
        varchar type
        boolean is_read
    }
```

## 3. Kamus Data

**roles**

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| id | bigint | PK |
| name | varchar(50) | Unik (super\_admin, staf, pimpinan) |
| description | text |  |

**units** (unit kerja)

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| id | bigint | PK |
| parent\_id | bigint | FK ke units.id, null untuk unit teratas |
| code | varchar(20) | Unik |
| name | varchar(150) |  |

**users**

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| id | bigint | PK |
| role\_id | bigint | FK ke roles.id |
| unit\_id | bigint | FK ke units.id |
| name | varchar(150) |  |
| email | varchar(150) | Unik |
| password\_hash | varchar(255) |  |
| is\_active | boolean | Default true |
| last\_login\_at | timestamp | Null |

**retention\_schedules** (jadwal retensi)

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| id | bigint | PK |
| name | varchar(150) |  |
| active\_years | int | Lama masa aktif |
| inactive\_years | int | Lama masa inaktif |
| final\_disposition | varchar(20) | musnah, permanen, dinilai\_kembali |
| notes | text |  |

**classifications** (klasifikasi arsip)

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| id | bigint | PK |
| parent\_id | bigint | FK ke classifications.id, null untuk akar |
| retention\_schedule\_id | bigint | FK ke retention\_schedules.id, null jika belum ditetapkan |
| code | varchar(30) | Unik |
| name | varchar(150) |  |

**archives**

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| id | bigint | PK |
| reference\_number | varchar(100) | Unik |
| title | varchar(255) |  |
| description | text |  |
| classification\_id | bigint | FK ke classifications.id |
| unit\_id | bigint | FK ke units.id (unit pengolah) |
| created\_by | bigint | FK ke users.id |
| archive\_type | varchar(10) | digital atau fisik |
| confidentiality | varchar(15) | publik, internal, rahasia |
| archive\_date | date | Tanggal arsip |
| status | varchar(15) | draft, aktif, inaktif, musnah, permanen |
| retention\_end\_date | date | Dihitung dari jadwal retensi |
| physical\_location | varchar(150) | Null; untuk arsip fisik |
| deleted\_at | timestamp | Null; soft delete |

**archive\_files**

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| id | bigint | PK |
| archive\_id | bigint | FK ke archives.id |
| version\_no | int | Mulai dari 1 |
| file\_name | varchar(255) |  |
| storage\_path | varchar(500) | Lokasi file di storage |
| mime\_type | varchar(100) |  |
| size\_bytes | bigint |  |
| checksum\_sha256 | char(64) |  |
| is\_current | boolean | Penanda versi aktif |
| uploaded\_by | bigint | FK ke users.id |
| uploaded\_at | timestamp |  |

**tags**

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| id | bigint | PK |
| name | varchar(60) | Unik |

**archive\_tags** (relasi many-to-many)

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| archive\_id | bigint | PK dan FK ke archives.id |
| tag\_id | bigint | PK dan FK ke tags.id |

**archive\_access**

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| id | bigint | PK |
| archive\_id | bigint | FK ke archives.id |
| user\_id | bigint | FK ke users.id, null jika izin untuk unit |
| unit\_id | bigint | FK ke units.id, null jika izin untuk user |
| permission | varchar(10) | view, download, edit |

**loans** (peminjaman arsip fisik)

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| id | bigint | PK |
| archive\_id | bigint | FK ke archives.id |
| borrower\_id | bigint | FK ke users.id |
| approved\_by | bigint | FK ke users.id, null sebelum disetujui |
| purpose | text |  |
| requested\_at | timestamp |  |
| due\_date | date |  |
| returned\_at | timestamp | Null |
| status | varchar(15) | diajukan, disetujui, ditolak, dipinjam, dikembalikan, terlambat |

**audit\_logs**

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| id | bigint | PK |
| user\_id | bigint | FK ke users.id, null untuk aksi sistem |
| archive\_id | bigint | FK ke archives.id, null jika bukan aksi pada arsip |
| action | varchar(50) | login, view, download, create, update, delete, dan seterusnya |
| ip\_address | varchar(45) |  |
| metadata | json | Detail perubahan |
| created\_at | timestamp | Tidak ada updated\_at (append-only) |

**revision\_requests** (permintaan revisi arsip)

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| id | bigint | PK |
| archive\_id | bigint | FK ke archives.id |
| requested\_by | bigint | FK ke users.id (Super Admin pengirim) |
| assigned\_to | bigint | FK ke users.id (Staf penerima; default pembuat arsip) |
| note | text | Catatan revisi dari Super Admin |
| status | varchar(15) | terbuka, diperbaiki, selesai |
| staff\_response | text | Null; keterangan Staf saat menandai sudah diperbaiki |
| resolved\_at | timestamp | Null; diisi saat status selesai |

**notifications**

| Kolom | Tipe | Catatan |
| --- | --- | --- |
| id | bigint | PK |
| user\_id | bigint | FK ke users.id (penerima) |
| sender\_id | bigint | FK ke users.id, null untuk notifikasi sistem |
| archive\_id | bigint | FK ke archives.id, null jika tidak terkait arsip |
| revision\_request\_id | bigint | FK ke revision\_requests.id, null jika bukan soal revisi |
| type | varchar(30) | revisi\_diminta, revisi\_diperbaiki, revisi\_selesai |
| title | varchar(150) |  |
| message | text |  |
| is\_read | boolean | Default false |
| read\_at | timestamp | Null |

## 4. Ringkasan Relasi

| Relasi | Kardinalitas | Keterangan |
| --- | --- | --- |
| roles — users | 1 : N | Satu peran dimiliki banyak pengguna |
| units — users | 1 : N | Satu unit memiliki banyak pengguna |
| units — units | 1 : N | Hierarki unit kerja |
| retention\_schedules — classifications | 1 : N | Satu jadwal retensi dipakai banyak klasifikasi |
| classifications — classifications | 1 : N | Hierarki klasifikasi |
| classifications — archives | 1 : N | Satu klasifikasi berisi banyak arsip |
| units — archives | 1 : N | Unit pengolah arsip |
| users — archives | 1 : N | Pembuat arsip |
| archives — archive\_files | 1 : N | Satu arsip punya banyak versi file |
| archives — tags | N : M | Lewat archive\_tags |
| archives — archive\_access | 1 : N | Izin khusus per arsip |
| archives — loans | 1 : N | Riwayat peminjaman |
| archives — audit\_logs | 1 : N | Jejak aktivitas |
| archives — revision\_requests | 1 : N | Satu arsip bisa punya banyak permintaan revisi |
| users — revision\_requests | 1 : N | Pengirim (requested\_by) dan penerima (assigned\_to) permintaan revisi |
| users — notifications | 1 : N | Satu pengguna menerima banyak notifikasi |
| revision\_requests — notifications | 1 : N | Setiap perubahan status permintaan revisi memicu notifikasi |

## 5. Catatan Desain

- Indeks: unik pada archives.reference\_number; indeks gabungan pada archives (classification\_id, unit\_id, status); full-text index pada archives (title, description); indeks pada audit\_logs (archive\_id, created\_at).
- archive\_access harus memakai constraint agar tepat salah satu dari user\_id atau unit\_id terisi.
- File fisik disimpan di disk atau object storage; database hanya menyimpan path dan checksum.
- Soft delete lewat deleted\_at; pemusnahan resmi mengubah status menjadi musnah dan dicatat di audit\_logs.
- audit\_logs bersifat append-only: tidak ada update atau delete dari aplikasi.
- Penanda Perlu Revisi pada arsip diturunkan dari adanya revision\_requests berstatus terbuka; archives.status tidak diubah.
- Indeks tambahan: notifications (user\_id, is\_read, created\_at) untuk menghitung dan menampilkan notifikasi belum dibaca; revision\_requests (archive\_id, status).
