<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriKamarController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL (PUBLIC)
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('login'));

/*
|--------------------------------------------------------------------------
| AUTH / LOGIN (PUBLIC)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin'])->name('login.proses');

/*
|--------------------------------------------------------------------------
| AREA LOGIN (WAJIB AUTH)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/password-saya', [AuthController::class, 'editPassword'])->name('password.edit');
    Route::post('/password-saya', [AuthController::class, 'updatePassword'])->name('password.update');

    // USER (tanpa role, tanpa manager)
   Route::resource('user', UserController::class)
    ->only(['index', 'create', 'store', 'edit', 'update']);


    Route::resource('kategori', KategoriKamarController::class);
    Route::resource('kamar', KamarController::class);
});
