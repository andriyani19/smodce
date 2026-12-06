<?php

use App\Http\Controllers\Bendahara\DashboardController;
use App\Http\Controllers\Bendahara\KasController;
use App\Http\Controllers\Bendahara\LaporanController;
use App\Http\Controllers\Bendahara\PemasukanController;
use App\Http\Controllers\Bendahara\PengeluaranController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/kas/bayar', [DashboardController::class, 'bayar'])->name('kas.bayar');

Route::get('/kas', [KasController::class, 'index'])->name('kas.index');
Route::post('/kas', [KasController::class, 'store'])->name('kas.store');
Route::post('/kas/tunggakan', [KasController::class, 'tunggakan'])->name('kas.tunggakan');
Route::post('/kas/lunas', [KasController::class, 'lunas'])->name('kas.lunas');
Route::put('/kas/{kasPembayaran}', [KasController::class, 'update'])->name('kas.update');
Route::delete('/kas/{kasPembayaran}', [KasController::class, 'destroy'])->name('kas.destroy');

Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('/laporan/download', [LaporanController::class, 'download'])->name('laporan.download');

Route::resource('pemasukan', PemasukanController::class)
    ->only(['index', 'store', 'update', 'destroy']);

Route::resource('pengeluaran', PengeluaranController::class)
    ->only(['index', 'store', 'update', 'destroy']);
