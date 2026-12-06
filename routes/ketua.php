<?php

use App\Http\Controllers\Ketua\AbsensiController;
use App\Http\Controllers\Ketua\AnggotaController;
use App\Http\Controllers\Ketua\DashboardController;
use App\Http\Controllers\Ketua\KegiatanController;
use App\Http\Controllers\Ketua\KeuanganController;
use App\Http\Controllers\Ketua\LaporanController;
use App\Http\Controllers\Ketua\PengurusController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/anggota', [AnggotaController::class, 'index'])->name('anggota.index');
Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
Route::get('/keuangan', [KeuanganController::class, 'index'])->name('keuangan.index');
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('/laporan/{jenis}', [LaporanController::class, 'download'])
    ->whereIn('jenis', ['keuangan', 'absensi', 'kegiatan'])
    ->name('laporan.download');

Route::resource('pengurus', PengurusController::class)
    ->only(['index', 'store', 'update', 'destroy'])
    ->parameters(['pengurus' => 'pengurus']);