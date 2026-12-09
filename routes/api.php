<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\KasirDataController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// Login aplikasi mobile.
Route::post('/login', [AuthController::class, 'login']);

// Endpoint yang membutuhkan token Sanctum.
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::get('/me', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Dashboard admin.
    Route::get('/admin/dashboard', [DashboardController::class, 'index']);

    // Data untuk aplikasi kasir Flutter.
    Route::get('/menu', [KasirDataController::class, 'menus']);
    Route::get('/rekening-bank', [KasirDataController::class, 'rekeningBanks']);

    // Transaksi kasir.
    Route::middleware('role:kasir')->group(function () {
        Route::get('/transaksi/menunggu-konfirmasi', [
            TransaksiController::class,
            'menungguKonfirmasi',
        ]);
        Route::post('/transaksi', [TransaksiController::class, 'store']);
    });

    // Konfirmasi dan pembatalan pembayaran.
    Route::middleware('role:admin,kasir')->group(function () {
        Route::post('/transaksi/{transaksi}/konfirmasi', [TransaksiController::class, 'konfirmasi']);
        Route::post('/transaksi/{transaksi}/batalkan', [TransaksiController::class, 'batalkan']);
    });
});
