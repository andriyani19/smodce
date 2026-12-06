<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DataPengurusController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin/dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('pengurus', DataPengurusController::class)
    ->only(['index', 'store', 'update', 'destroy'])
    ->parameters(['pengurus' => 'pengurus']);