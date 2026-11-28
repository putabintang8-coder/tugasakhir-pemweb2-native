<?php

return [
    'seed_password' => env('SEED_ACCOUNT_PASSWORD'),
    'upload_limit_mb' => (int) env('ARCHIVE_UPLOAD_LIMIT_MB', 50),
    'dispositions' => ['musnah' => 'Musnah', 'permanen' => 'Permanen', 'dinilai_kembali' => 'Dinilai kembali'],
    'sections' => [
        'loans' => ['label' => 'Peminjaman', 'roles' => ['staf','arsiparis']],
        'disposition' => ['label' => 'Penyusutan', 'roles' => ['arsiparis']],
        'reports' => ['label' => 'Laporan', 'roles' => ['pimpinan']],
        'organization' => ['item' => 'unit kerja', 'label' => 'Direktori unit', 'roles' => ['super_admin']],
        'classification' => ['item' => 'klasifikasi', 'label' => 'Pohon klasifikasi', 'roles' => ['arsiparis']],
        'accounts' => ['item' => 'pengguna', 'label' => 'Pengguna', 'roles' => ['super_admin']],
        'retention' => ['item' => 'jadwal retensi', 'label' => 'Jadwal retensi', 'roles' => ['arsiparis']],
        'workspace' => ['label' => 'Unit saya', 'roles' => ['staf']],
        'audit' => ['label' => 'Log audit', 'roles' => ['super_admin', 'pimpinan']],
        'overview' => ['label' => 'Ringkasan organisasi', 'roles' => ['pimpinan']],
    ],
];
