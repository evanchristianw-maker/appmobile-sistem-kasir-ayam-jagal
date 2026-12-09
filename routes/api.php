<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\FinanceApiController;
use App\Http\Controllers\Api\KasirDataController;
use App\Http\Controllers\Api\MenuController as ApiMenuController;
use App\Http\Controllers\Api\RekeningBankApiController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// Login aplikasi mobile.
Route::post('/login', [AuthController::class, 'login']);

// Endpoint yang membutuhkan autentikasi Sanctum.
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::get('/me', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Pengelolaan menu khusus Admin Flutter.
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/menus', [ApiMenuController::class, 'index']);
        Route::post('/menus', [ApiMenuController::class, 'store']);
        Route::put('/menus/{menu}', [ApiMenuController::class, 'update']);
        Route::delete('/menus/{menu}', [ApiMenuController::class, 'destroy']);
        Route::patch('/menus/{menu}/status', [ApiMenuController::class, 'toggleStatus']);

        // Pengelolaan rekening bank Admin.
        Route::prefix('rekening-bank')->group(function () {
            Route::get('/', [RekeningBankApiController::class, 'index']);
            Route::post('/', [RekeningBankApiController::class, 'store']);
            Route::put('/{rekeningBank}', [RekeningBankApiController::class, 'update']);
            Route::delete('/{rekeningBank}', [RekeningBankApiController::class, 'destroy']);
            Route::patch('/{rekeningBank}/status', [RekeningBankApiController::class, 'toggleStatus']);
        });
    });

    // Dashboard Admin.
    Route::get('/admin/dashboard', [DashboardController::class, 'index']);

    // Laporan Keuangan Admin.
    Route::middleware('role:admin')->get(
        '/laporan/keuangan',
        [FinanceApiController::class, 'index']
    );

    // Data untuk aplikasi kasir Flutter.
    Route::get('/menu', [KasirDataController::class, 'menus']);
    Route::get('/rekening-bank', [KasirDataController::class, 'rekeningBanks']);

    // Transaksi khusus Kasir.
    Route::middleware('role:kasir')->group(function () {
        Route::get('/transaksi/menunggu-konfirmasi', [
            TransaksiController::class,
            'menungguKonfirmasi',
        ]);

        Route::post('/transaksi', [TransaksiController::class, 'store']);
    });

    // Konfirmasi dan pembatalan pembayaran.
    Route::middleware('role:admin,kasir')->group(function () {
        Route::post('/transaksi/{transaksi}/konfirmasi', [
            TransaksiController::class,
            'konfirmasi',
        ]);

        Route::post('/transaksi/{transaksi}/batalkan', [
            TransaksiController::class,
            'batalkan',
        ]);
    });
});