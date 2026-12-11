<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\PakarAuthController;
use App\Http\Controllers\Pakar\GejalaController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\Pakar\RiwayatKonsultasiController;

// Halaman utama
Route::view('/', 'welcome')->name('home');

// Konsultasi publik
Route::get('/konsultasi', [KonsultasiController::class, 'index'])
    ->name('konsultasi.index');

Route::post('/konsultasi', [KonsultasiController::class, 'store'])
    ->name('konsultasi.store');

// Autentikasi pakar
Route::get('/pakar/login', [PakarAuthController::class, 'showLogin'])
    ->name('pakar.login');

Route::post('/pakar/login', [PakarAuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('pakar.login.process');

// Halaman khusus pakar
Route::middleware('auth:pakar')
    ->prefix('pakar')
    ->name('pakar.')
    ->group(function () {

        Route::get('/dashboard', [PakarAuthController::class, 'dashboard'])
            ->name('dashboard');

        Route::resource('gejala', GejalaController::class)
            ->except(['show']);

        Route::get('/riwayat-konsultasi', [
            RiwayatKonsultasiController::class,
            'index'
        ])->name('konsultasi.index');

        Route::get('/riwayat-konsultasi/{id}', [
            RiwayatKonsultasiController::class,
            'show'
        ])->name('konsultasi.show');

        Route::post('/logout', [PakarAuthController::class, 'logout'])
            ->name('logout');
    });
