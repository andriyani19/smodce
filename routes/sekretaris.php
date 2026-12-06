<?php

use App\Http\Controllers\Sekretaris\AnggotaController;
use App\Http\Controllers\Sekretaris\DashboardController;
use App\Http\Controllers\Sekretaris\KegiatanController;
use App\Http\Controllers\Sekretaris\AbsensiController;
use App\Http\Controllers\Sekretaris\DokumentasiController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/sekretaris/dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('anggota', AnggotaController::class)
    ->only(['index', 'store', 'update', 'destroy'])
    ->parameters(['anggota' => 'anggota']);

Route::resource('kegiatan', KegiatanController::class)
    ->only(['index', 'store', 'update', 'destroy']);

Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');

Route::resource('dokumentasi', DokumentasiController::class)
    ->only(['index', 'store', 'update', 'destroy']);