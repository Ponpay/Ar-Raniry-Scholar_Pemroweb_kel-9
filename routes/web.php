<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dosen\DashboardController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? redirect(AuthController::homeFor(auth()->user()))
    : redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

// ---- Dosen ----
Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dosen.dashboard');
});

// ---- Aslab ----
Route::middleware(['auth', 'role:aslab'])->prefix('aslab')->group(function () {
    Route::get('/unit-saya', fn () => view('aslab.unit-saya'))->name('aslab.unit-saya');
});

// ---- Praktikan ----
Route::middleware(['auth', 'role:praktikan'])->prefix('praktikan')->group(function () {
    Route::get('/beranda', fn () => view('praktikan.beranda'))->name('praktikan.beranda');
});
