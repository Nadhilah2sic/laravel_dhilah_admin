<?php

use App\Http\Controllers\Api\BookingController;
use Illuminate\Support\Facades\Route;

// Cek koneksi: GET /api/test
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'API berhasil terhubung',
    ]);
});

// Menerima booking dari aplikasi Pengguna: POST /api/bookings
Route::post('/bookings', [BookingController::class, 'store']);
