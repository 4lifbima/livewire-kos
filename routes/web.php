<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\KontrakController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\LaporanController;

// Default home
Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Penghuni only viewing routes
    Route::get('my-pembayaran', [PembayaranController::class, 'myPembayaran'])->name('my-pembayaran');
    Route::get('my-tagihan', [PembayaranController::class, 'myTagihan'])->name('my-tagihan');
    Route::get('my-kontrak', [KontrakController::class, 'myKontrak'])->name('my-kontrak');
    
    // Shared functionality (protected by Policy)
    Route::get('pembayarans/{pembayaran}/invoice', [PembayaranController::class, 'invoice'])->name('pembayarans.invoice');
    Route::get('pembayarans/{pembayaran}', [PembayaranController::class, 'show'])->name('pembayarans.show');
});

// Resource Routes (Admin only)
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::resource('kamars', KamarController::class);
    Route::post('kamars/{kamar}/update-status', [KamarController::class, 'updateStatus'])->name('kamars.update-status');
    
    Route::resource('penghunis', PenghuniController::class);
    Route::post('penghunis/{penghuni}/aktivasi', [PenghuniController::class, 'aktivasi'])->name('penghunis.aktivasi');
    
    Route::resource('kontraks', KontrakController::class);
    Route::get('kontraks/{kontrak}/perpanjang', [KontrakController::class, 'perpanjang'])->name('kontraks.perpanjang');
    Route::post('kontraks/{kontrak}/terminate', [KontrakController::class, 'terminate'])->name('kontraks.terminate');
    
    Route::resource('pembayarans', PembayaranController::class)->except(['show']);
    
    Route::resource('pengeluarans', PengeluaranController::class);
    
    // Laporan Routes
    Route::get('laporans', [LaporanController::class, 'index'])->name('laporans.index');
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('penghuni-aktif', [LaporanController::class, 'penghuniAktif'])->name('penghuni-aktif');
        Route::get('pembayaran-bulanan', [LaporanController::class, 'pembayaranBulanan'])->name('pembayaran-bulanan');
        Route::get('tunggakan', [LaporanController::class, 'tunggakan'])->name('tunggakan');
        Route::get('pemasukan', [LaporanController::class, 'pemasukan'])->name('pemasukan');
        Route::get('export-pdf', [LaporanController::class, 'exportPdf'])->name('export-pdf');
        Route::get('export-excel', [LaporanController::class, 'exportExcel'])->name('export-excel');
    });
});

require __DIR__.'/settings.php';
