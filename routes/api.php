<?php

use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\ApiLaporanController;
use App\Http\Controllers\Api\ApiPeminjamanController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [ApiAuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [ApiAuthController::class, 'me']);
    Route::post('/logout', [ApiAuthController::class, 'logout']);

    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/peminjaman', [ApiPeminjamanController::class, 'index']);
        Route::post('/peminjaman', [ApiPeminjamanController::class, 'store']);
        Route::post('/peminjaman/{id}/kembali', [ApiPeminjamanController::class, 'kembali']);
        Route::get('/laporan', [ApiLaporanController::class, 'index']);
    });
});
