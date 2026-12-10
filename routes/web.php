<?php

use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PengirimanController;
use App\Http\Controllers\TarifRuteController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupirPengirimanController;

// Halaman Publik (Cek Resi Pelanggan tanpa login)
Route::get('/', [TrackingController::class, 'index'])->name('tracking');
Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking.cek');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Area Terproteksi (Pemilik & Staf)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Alur Transaksi Inti (Dapat diakses Pemilik & Staf)
    Route::resource('pengiriman', PengirimanController::class)->except(['edit', 'update']);
    Route::patch('/pengiriman/{pengiriman}/status', [PengirimanController::class, 'updateStatus'])
        ->name('pengiriman.update-status');

    // Data Master: Staf & Pemilik dapat melihat daftar dan menambah pelanggan serta tarif rute
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
    Route::get('/tarif', [TarifRuteController::class, 'index'])->name('tarif.index');
    Route::get('/armada', [ArmadaController::class, 'index'])->name('armada.index');

    Route::middleware('role:pemilik,staf')->group(function () {
        Route::resource('pelanggan', PelangganController::class)->only(['create', 'store']);
        Route::resource('tarif', TarifRuteController::class)->only(['create', 'store']);
    });

    // Hak Akses Khusus Pemilik (Kelola Data Master & Pengguna, Laporan & Export)
    Route::middleware(['role:pemilik'])->group(function () {
        Route::resource('pelanggan', PelangganController::class)->only(['edit', 'update', 'destroy']);
        Route::resource('tarif', TarifRuteController::class)->only(['edit', 'update', 'destroy']);
        Route::resource('armada', ArmadaController::class)->except(['index', 'show']);
        Route::resource('users', UserController::class)->only(['index', 'create', 'store', 'destroy']);

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export-csv', [LaporanController::class, 'exportCsv'])->name('laporan.csv');
        Route::get('/laporan/print-pdf', [LaporanController::class, 'printPdf'])->name('laporan.pdf');
    });
});

// Portal Supir
Route::middleware(['auth', 'role:supir'])->prefix('supir')->name('supir.')->group(function () {
    Route::get('/tugas', [SupirPengirimanController::class, 'index'])->name('tugas.index');
    Route::get('/tugas/{pengiriman}', [SupirPengirimanController::class, 'show'])->name('tugas.show');
    Route::post('/tugas/{pengiriman}/mulai', [SupirPengirimanController::class, 'mulai'])->name('tugas.mulai');
    Route::post('/tugas/{pengiriman}/selesai', [SupirPengirimanController::class, 'selesai'])->name('tugas.selesai');
});