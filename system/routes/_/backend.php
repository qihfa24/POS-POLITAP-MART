<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\LaporanController;

// Dashboard backend
Route::get('/', [DashboardController::class, 'index'])
    ->name('backend.dashboard');

// BARANG
Route::resource('barang', BarangController::class);
Route::get('barang/{kode_barang}/foto', [BarangController::class, 'foto'])
    ->where('kode_barang', '[^/]+')
    ->name('barang.foto');

// TRANSAKSI
Route::resource('transaksi', TransaksiController::class);
Route::get('transaksi/{id}/print', [TransaksiController::class, 'print'])
    ->name('transaksi.print');
Route::post('transaksi/{id}/cancel', [TransaksiController::class, 'cancel'])
    ->name('transaksi.cancel');

/// === Laporan ===
Route::get('laporan/keuangan', [LaporanController::class, 'keuanganForm'])
    ->name('laporan.keuangan.form');

Route::get('laporan/keuangan/bulanan', [LaporanController::class, 'keuanganBulanan'])
    ->name('laporan.keuangan.bulanan');
