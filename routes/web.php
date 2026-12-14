<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AplikasiController;
use App\Http\Controllers\KatalogController;

// WEBSITE PUBLIK

Route::get('/', [
    KatalogController::class, 'index'
])->name('home');

Route::get('/katalog', [
    KatalogController::class, 'katalog'
])->name('katalog');

Route::get('/tentang', [
    KatalogController::class, 'tentang'
])->name('tentang');

Route::get('/aplikasi/{aplikasi}', [
    KatalogController::class, 'show'
])->name('aplikasi.show');

// LOGIN

Route::get('/login', [
    AuthController::class, 'showLogin'
])->name('login');

Route::post('/login', [
    AuthController::class, 'login'
])->middleware('throttle:5,1')
  ->name('login.process');

// ADMIN PANEL

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [
            DashboardController::class, 'index'
        ])->name('dashboard');

        Route::resource('aplikasi', AplikasiController::class)
            ->parameters(['aplikasi' => 'aplikasi'])
            ->except(['show']);

        Route::post('/logout', [
            AuthController::class, 'logout'
        ])->name('logout');

    });
