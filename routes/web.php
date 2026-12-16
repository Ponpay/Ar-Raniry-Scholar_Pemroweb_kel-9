<?php

use App\Http\Controllers\Admin\BeasiswaController as AdminBeasiswaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Mahasiswa\BeasiswaController;
use App\Http\Controllers\Mahasiswa\BerandaController;
use App\Http\Controllers\Mahasiswa\ProfilController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

// Landing publik (bisa dibuka tanpa login)
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

// ---- Admin ----
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('beasiswa', AdminBeasiswaController::class)->except(['show']);
    Route::post('/beasiswa/{beasiswa}/toggle', [AdminBeasiswaController::class, 'toggle'])->name('beasiswa.toggle');

    Route::get('/mahasiswa', [DashboardController::class, 'mahasiswa'])->name('admin.mahasiswa');
});

// ---- Mahasiswa ----
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/beranda', [BerandaController::class, 'index'])->name('mahasiswa.beranda');
    Route::get('/beasiswa/{beasiswa}', [BeasiswaController::class, 'show'])->name('mahasiswa.beasiswa.show');
    Route::get('/profil', [ProfilController::class, 'edit'])->name('mahasiswa.profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('mahasiswa.profil.update');
});

// Detail beasiswa juga bisa dibuka admin (pratinjau)
Route::get('/admin/beasiswa/{beasiswa}', [AdminBeasiswaController::class, 'preview'])
    ->middleware(['auth', 'role:admin'])->name('admin.beasiswa.show');
