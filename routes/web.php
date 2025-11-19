<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriKamarController;
use App\Http\Controllers\KamarController;


Route::get('/', fn() => redirect()->route('dashboard'));

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('kategori', KategoriKamarController::class);
Route::resource('kamar', KamarController::class);
