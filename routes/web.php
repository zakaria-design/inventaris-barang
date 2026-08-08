<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangRusakController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistribusiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LokasiBarangController;
use Illuminate\Support\Facades\Route;

// --- RUTE GUEST (Belum Login) ---
Route::middleware('guest')->group(function () {
    // URL Utama sekarang menjadi Landing Page
    Route::get('/', [AuthController::class, 'landing'])->name('landing');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// --- RUTE AUTH (Harus Login) ---
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Pindahkan rute dashboard admin ke /dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/store', [DashboardController::class, 'store'])->name('transaksi.store');
    
    Route::get('/lokasi-barang', [LokasiBarangController::class, 'lokasiBarang'])->name('lokasi_barang.index');
    Route::post('/lokasi-barang/update/{id}', [LokasiBarangController::class, 'update'])->name('lokasi-barang.update');
    Route::delete('/lokasi-barang/destroy/{id}', [LokasiBarangController::class, 'destroy'])->name('lokasi-barang.destroy');

    Route::get('/distribusi', [DistribusiController::class, 'index'])->name('distribusi');
    Route::put('/distribusi-barang/{id}', [DistribusiController::class, 'update'])->name('distribusi.update');
    Route::post('/distribusi-barang/{id}/upload-foto', [DistribusiController::class, 'uploadFoto'])->name('distribusi.uploadFoto');
    Route::get('/distribusi-barang/{id}/barcode', [DistribusiController::class, 'generateBarcode'])->name('distribusi.barcode');

    Route::get('/barang-rusak', [BarangRusakController::class, 'barangRusak'])->name('barang_rusak');
    Route::put('/barang-rusak/{id}', [BarangRusakController::class, 'updateKondisi'])->name('inventory.update');
    Route::put('/barang-rusak/pembayaran/{id}', [BarangRusakController::class, 'prosesPembayaran']);
    Route::get('/api/fetch-barang/{ruangan}', [BarangRusakController::class, 'fetchBarangByRuangan']);
    Route::post('/barang-rusak/store', [BarangRusakController::class, 'storeLogBarangRusak']);

    Route::get('/laporan', [LaporanController::class, 'laporan'])->name('laporan');
    Route::get('/laporan/pdf', [LaporanController::class, 'unduhPdf'])->name('laporan.pdf');
});