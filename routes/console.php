<?php

use App\Services\ArchiveLifecycle;
use Illuminate\Support\Facades\{Artisan, Schedule};

Artisan::command('arsip:perbarui-status', function (ArchiveLifecycle $lifecycle) {
    $lifecycle->daily();
    $this->info('Status retensi dan peminjaman telah diperiksa.');
})->purpose('Periksa masa aktif arsip dan jatuh tempo peminjaman');

Schedule::command('arsip:perbarui-status')->dailyAt('00:05')->timezone('Asia/Jakarta')->withoutOverlapping();
