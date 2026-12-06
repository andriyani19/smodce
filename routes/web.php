<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Publik\HomeController;
use App\Http\Controllers\Auth\PasswordController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::get('/ganti-password', [PasswordController::class, 'edit'])->name('password.ganti');
    Route::post('/ganti-password', [PasswordController::class, 'update'])->name('password.ganti.simpan');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');