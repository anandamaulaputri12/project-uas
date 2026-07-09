<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman Utama
Route::get('/', function () {
    return view('welcome');
});

// Semua halaman setelah login
Route::middleware(['auth'])->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Dashboard Peserta
    Route::get('/dashboard/peserta', [DashboardController::class, 'peserta'])
        ->name('peserta.dashboard');
    Route::get('/dashboard/peserta/profil', [DashboardController::class, 'showProfil'])
        ->name('peserta.profil.show');
    Route::post('/dashboard/peserta/profil', [DashboardController::class, 'storeProfil'])
        ->name('peserta.profil.store');

    // CRUD Peserta
    Route::resource('peserta', PesertaController::class);

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Auth
require __DIR__.'/auth.php';