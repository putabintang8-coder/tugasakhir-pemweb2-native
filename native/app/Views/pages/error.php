<h1><?= e($code) ?></h1>
<p><?= e([403=>'Anda tidak memiliki izin untuk membuka halaman ini.',404=>'Halaman tidak ditemukan.',500=>'Coba buka kembali halaman ini beberapa saat lagi.',503=>'Layanan arsip sedang menunggu koneksi ke database. Silakan coba masuk lagi setelah MySQL aktif.'][$code]) ?></p>
<a href="/dashboard">Kembali ke beranda</a>
