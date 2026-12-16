<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DessertController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Frontend - Tanpa Login)
Route::get('/', [PublicController::class, 'index'])->name('public.index');
Route::get('/menu/{dessert}', [PublicController::class, 'show'])->name('public.show');

// Autentikasi (Tamu)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// Halaman Admin (Backend - Wajib Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/admin', function () {
        return redirect()->route('admin.desserts.index');
    })->name('admin.dashboard');

    Route::get('/admin/laporan/pdf', [DessertController::class, 'exportPdf'])->name('admin.laporan.pdf');

    Route::resource('/admin/desserts', DessertController::class)->names('admin.desserts');
});
