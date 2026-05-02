<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\AuthController;

// --- RUTE PUBLIK (Bisa diakses siapa saja) ---
Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/project/{slug}', [PortfolioController::class, 'show'])->name('portfolio.show'); // RUTE BARU

// Rute Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- RUTE ADMIN (Wajib Login) ---
Route::middleware('auth')->group(function () {
    Route::get('/manage', [PortfolioController::class, 'manage'])->name('portfolio.manage');
    Route::get('/manage/create', [PortfolioController::class, 'create'])->name('portfolio.create');
    Route::post('/manage', [PortfolioController::class, 'store'])->name('portfolio.store');
    Route::get('/manage/{id}/edit', [PortfolioController::class, 'edit'])->name('portfolio.edit');
    Route::put('/manage/{id}', [PortfolioController::class, 'update'])->name('portfolio.update');
    Route::delete('/manage/{id}', [PortfolioController::class, 'destroy'])->name('portfolio.destroy');
});