<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\CekUjiController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\DemoSqliController;

Route::get('/', fn () => redirect('/dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('buku', BukuController::class)->except('show');
    Route::resource('pengguna', PenggunaController::class)->except('show');
});

Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::post('/peminjaman/{peminjaman}/kembali', [PeminjamanController::class, 'kembali'])->name('peminjaman.kembali');
    Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])->name('peminjaman.show');
});

Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');


Route::get('/cek-uji', [CekUjiController::class, 'index'])->name('cek-uji.index');
Route::post('/cek-uji/kembalikan', [CekUjiController::class, 'kembalikanSemua'])->name('cek-uji.kembalikan');

Route::middleware(['auth', 'role:anggota'])->name('anggota.')->group(function () {
    Route::get('/katalog', [AnggotaController::class, 'katalog'])->name('katalog');
    Route::get('/riwayat-saya', [AnggotaController::class, 'riwayat'])->name('riwayat');
    Route::get('/profil-saya', [AnggotaController::class, 'profil'])->name('profil');
});

Route::get('/demo/sqli-rentan', [DemoSqliController::class, 'rentan']);
Route::get('/demo/sqli-aman', [DemoSqliController::class, 'aman']);
