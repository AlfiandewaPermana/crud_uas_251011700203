<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AplikasiController;

// Halaman publik
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.process');

// Halaman administrator
Route::middleware('auth')->prefix('admin')->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [
            DashboardController::class, 'index'
        ])->name('dashboard');

        // CRUD Data Aplikasi Mobile
        Route::resource('aplikasi', AplikasiController::class)
            ->parameters(['aplikasi' => 'aplikasi'])
            ->except(['show']);

        // Logout
        Route::post('/logout', [
            AuthController::class, 'logout'
        ])->name('logout');

    });
