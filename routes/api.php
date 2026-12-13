<?php

use App\Http\Controllers\Api\PembayaranController;
use App\Http\Controllers\Api\RiwayatPenawaranController;
use App\Http\Controllers\Api\FotoPengajuanController;
use App\Http\Controllers\Api\RiwayatStatusController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\KendaraanController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\TransaksiBeliController;
use App\Http\Controllers\Api\PengajuanController;

Route::prefix('v1')->group(function () {
    
    
    // PUBLIC ROUTES (Tidak butuh token)
   
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    
    Route::get('/kendaraan', [KendaraanController::class, 'index']);
    Route::get('/kendaraan/{id}', [KendaraanController::class, 'show']);

    // ==========================================
    // PROTECTED ROUTES (Wajib pakai Bearer Token)
    // ==========================================
    Route::middleware('auth:sanctum')->group(function () {
        // Auth
        Route::apiResource('pembayaran', PembayaranController::class);
        Route::apiResource('riwayat-penawaran', RiwayatPenawaranController::class);
        Route::apiResource('foto-pengajuan', FotoPengajuanController::class);
        Route::apiResource('riwayat-status', RiwayatStatusController::class);
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/user', function (Request $request) {
            return $request->user();
        });

        // Booking
        Route::apiResource('booking', BookingController::class);

        // Transaksi Beli
        Route::apiResource('transaksi', TransaksiBeliController::class);

        // Pengajuan (Jual / Tukar Tambah)
        Route::apiResource('pengajuan', PengajuanController::class);

        // Endpoint khusus Admin (Contoh: Menambah/mengedit kendaraan)
        // Note: Anda bisa membuat middleware 'admin' nanti
        Route::post('/kendaraan', [KendaraanController::class, 'store']);
        Route::put('/kendaraan/{id}', [KendaraanController::class, 'update']);
        Route::delete('/kendaraan/{id}', [KendaraanController::class, 'destroy']);
    });
});