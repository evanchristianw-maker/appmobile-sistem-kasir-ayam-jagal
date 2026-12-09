<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\FinanceApiController;
use App\Http\Controllers\Api\KasirDataController;
use App\Http\Controllers\Api\RekeningBankApiController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// Login aplikasi mobile.
Route::post('/login', [AuthController::class, 'login']);

// Endpoint yang membutuhkan autentikasi Sanctum.
Route::middleware('auth:sanctum')->group(function () {

    // Autentikasi pengguna.
    Route::get('/user', [AuthController::class, 'user']);
    Route::get('/me', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Endpoint khusus Admin.
    Route::middleware('role:admin')->group(function () {

        // Dashboard Admin.
        Route::get('/admin/dashboard', [
            DashboardController::class,
            'index'
        ]);

        // Laporan Keuangan.
        Route::get('/laporan/keuangan', [
            FinanceApiController::class,
            'index'
        ]);

        // Pengelolaan Rekening Bank.
        Route::prefix('/admin/rekening-bank')->group(function () {
            Route::get('/', [
                RekeningBankApiController::class,
                'index'
            ]);

            Route::post('/', [
                RekeningBankApiController::class,
                'store'
            ]);

            Route::put('/{rekeningBank}', [
                RekeningBankApiController::class,
                'update'
            ]);

            Route::delete('/{rekeningBank}', [
                RekeningBankApiController::class,
                'destroy'
            ]);

            Route::patch('/{rekeningBank}/status', [
                RekeningBankApiController::class,
                'toggleStatus'
            ]);
        });
    });

    // Data untuk aplikasi kasir Flutter.
    Route::get('/menu', [KasirDataController::class, 'menus']);
    Route::get('/rekening-bank', [KasirDataController::class, 'rekeningBanks']);

    // Transaksi khusus Kasir.
    Route::middleware('role:kasir')->group(function () {
        Route::get('/transaksi/menunggu-konfirmasi', [
            TransaksiController::class,
            'menungguKonfirmasi'
        ]);

        Route::post('/transaksi', [
            TransaksiController::class,
            'store'
        ]);
    });

    // Konfirmasi dan pembatalan pembayaran.
    Route::middleware('role:admin,kasir')->group(function () {
        Route::post('/transaksi/{transaksi}/konfirmasi', [
            TransaksiController::class,
            'konfirmasi'
        ]);

        Route::post('/transaksi/{transaksi}/batalkan', [
            TransaksiController::class,
            'batalkan'
        ]);
    });
});
