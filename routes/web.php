<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TanahController;
use App\Http\Controllers\BangunanController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BarangController;

// Default halaman login
Route::get('/', function () {
    return view('auth.login');
});

// AUTH (login & register)
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [AuthController::class, 'login'])->name('login.post');



    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Hanya user login yang bisa akses CRUD
Route::middleware('auth')->group(function () {

    Route::resource('/tanah', TanahController::class)->names('tanah');
    Route::resource('/bangunan', BangunanController::class)->names('bangunan');
    Route::resource('/ruangan', RuanganController::class)->names('ruangan');
    Route::resource('/kategori', KategoriController::class)->names('kategori');
    Route::resource('/barang', BarangController::class)->names('barang');

});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

