<?php

use App\Http\Controllers\{ClassificationController, DashboardController, PasswordController, RetentionScheduleController, SessionController, UnitController, UserController};
use App\Models\{Archive, Unit};
use App\Http\Controllers\{ArchiveAccessController, ArchiveController, ArchiveFileController, AuditLogController, OperationsController, ReportController};
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/masuk', 'auth', ['mode' => 'login'])->name('login');
    Route::post('/masuk', [SessionController::class, 'store'])->middleware('throttle:access');
    Route::view('/lupa-kata-sandi', 'auth', ['mode' => 'forgot'])->name('password.request');
    Route::post('/lupa-kata-sandi', [PasswordController::class, 'send'])->middleware('throttle:access')->name('password.email');
    Route::view('/pulihkan/{token}', 'auth', ['mode' => 'reset'])->name('password.reset');
    Route::post('/pulihkan', [PasswordController::class, 'reset'])->middleware('throttle:access')->name('password.update');
});

Route::middleware(['auth', 'active', 'can:dashboard'])->group(function () {
    Route::controller(ArchiveController::class)->prefix('arsip')->name('archives.')->group(function () {
        Route::get('/', 'index')->can('viewAny', Archive::class)->name('index');
        Route::get('/tambah', 'create')->can('create', Archive::class)->name('create');
        Route::post('/', 'store')->can('create', Archive::class)->name('store');
        Route::get('/{archive}', 'show')->can('view', 'archive')->name('show');
        Route::get('/{archive}/ubah', 'edit')->can('update', 'archive')->name('edit');
        Route::put('/{archive}', 'update')->can('update', 'archive')->name('update');
        Route::delete('/{archive}', 'destroy')->can('delete', 'archive')->name('destroy');
    });
    Route::get('/arsip/{archive}/pratinjau', [ArchiveFileController::class, 'preview'])->can('view', 'archive')->name('archives.preview');
    Route::get('/arsip/{archive}/unduh', [ArchiveFileController::class, 'download'])->can('download', 'archive')->name('archives.download');
    Route::controller(ArchiveAccessController::class)->prefix('arsip/{archive}/izin')->middleware('can:manageAccess,archive')->group(function () {
        Route::get('/', 'index')->name('archives.access');
        Route::post('/', 'store')->name('archives.access.store');
        Route::delete('/{grant}', 'destroy')->whereNumber('grant')->name('archives.access.destroy');
    });
    Route::get('/peminjaman', [OperationsController::class,'loans'])->middleware('can:loans')->name('loans');
    Route::post('/arsip/{archive}/pinjam', [OperationsController::class,'borrow'])->can('borrow','archive')->name('loans.store');
    Route::patch('/peminjaman/{loan}', [OperationsController::class,'transition'])->middleware('can:processLoans')->name('loans.transition');
    Route::get('/penyusutan', [OperationsController::class,'disposition'])->middleware('can:disposition')->name('disposition');
    Route::post('/penyusutan/{archive}', [OperationsController::class,'decide'])->middleware('can:disposition')->name('disposition.store');
    Route::get('/laporan', [ReportController::class,'index'])->middleware('can:reports')->name('reports');
    Route::get('/laporan/{format}', [ReportController::class,'export'])->whereIn('format',['xlsx','pdf'])->middleware('can:reports')->name('reports.export');
    Route::get('/arsip/{archive}/versi/{version}/unduh', [ArchiveFileController::class,'download'])->whereNumber('version')->can('download','archive')->name('archives.version.download');
    Route::get('/log-audit', AuditLogController::class)->middleware('can:audit')->name('audit');
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/keluar', [SessionController::class, 'destroy'])->name('logout');
    Route::resource('direktori-unit', UnitController::class)
        ->parameters(['direktori-unit' => 'unit'])->except('show')
        ->names(['index' => 'organization', 'create' => 'organization.create', 'store' => 'organization.store',
            'edit' => 'organization.edit', 'update' => 'organization.update', 'destroy' => 'organization.destroy'])
        ->middleware('can:organization');
    Route::resource('pengguna', UserController::class)
        ->parameters(['pengguna' => 'user'])->except('show')
        ->names(['index' => 'accounts', 'create' => 'accounts.create', 'store' => 'accounts.store',
            'edit' => 'accounts.edit', 'update' => 'accounts.update', 'destroy' => 'accounts.destroy'])
        ->middleware('can:accounts');
    Route::resource('jadwal-retensi', RetentionScheduleController::class)
        ->parameters(['jadwal-retensi' => 'schedule'])->except('show')
        ->names(['index' => 'retention', 'create' => 'retention.create', 'store' => 'retention.store',
            'edit' => 'retention.edit', 'update' => 'retention.update', 'destroy' => 'retention.destroy'])
        ->middleware('can:retention');
    Route::resource('referensi-klasifikasi', ClassificationController::class)
        ->parameters(['referensi-klasifikasi' => 'classification'])->except('show')
        ->names(['index' => 'classification', 'create' => 'classification.create', 'store' => 'classification.store',
            'edit' => 'classification.edit', 'update' => 'classification.update', 'destroy' => 'classification.destroy'])
        ->middleware('can:classification');
    Route::view('/unit-saya', 'section', ['key' => 'workspace'])->can('workspace')->name('workspace');
    Route::get('/ringkasan-organisasi', fn () => view('section', ['key' => 'overview', 'units' => Unit::withCount('users')->orderBy('name')->get()]))->can('overview')->name('overview');
});
