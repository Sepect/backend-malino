<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Manager\PropertyController;
use App\Http\Controllers\Api\Manager\RoomController;
use App\Http\Controllers\Api\Manager\BookingController;
use App\Http\Controllers\Api\Manager\ProfileController;
use App\Http\Controllers\Api\Manager\EarningController;
use App\Http\Controllers\Api\Manager\ReviewController;
use App\Http\Controllers\Api\Tourist\PropertyController as TouristPropertyController;
use App\Http\Controllers\Api\Tourist\BookingController as TouristBookingController;
use App\Http\Controllers\Api\Tourist\ProfileController as TouristProfileController;
use App\Http\Controllers\Api\Tourist\ReviewController as TouristReviewController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::post('/auth/register/manager', [AuthController::class, 'registerManager']);
Route::post('/auth/register/tourist', [AuthController::class, 'registerTourist']);
Route::post('/auth/login', [AuthController::class, 'login']);

// ==========================================
// PUBLIC ROUTES (Tidak perlu login)
// ==========================================
Route::prefix('public')->group(function () {
    Route::get('properties',           [TouristPropertyController::class, 'index']);
    Route::get('properties/{id}',      [TouristPropertyController::class, 'show']);
    Route::get('properties/{id}/reviews', [TouristReviewController::class, 'index']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // ==========================================
    // MANAGER ROUTES
    // ==========================================
    Route::prefix('manager')->group(function () {
        // Properties (Penginapan)
        Route::apiResource('properties', PropertyController::class);
        Route::post('properties/{property}', [PropertyController::class, 'update']); // file upload support

        // Rooms (Kamar)
        Route::apiResource('properties.rooms', RoomController::class)->shallow();
        Route::post('rooms/{room}', [RoomController::class, 'update']); // file upload support

        // Reviews (Ulasan)
        Route::get('properties/{property}/reviews', [ReviewController::class, 'index']);

        // Bookings (Reservasi & Verifikasi)
        Route::get('bookings/pending', [BookingController::class, 'pending']);
        Route::get('bookings/completed', [BookingController::class, 'completed']);
        Route::get('bookings/{booking}', [BookingController::class, 'show']);
        Route::post('bookings/{booking}/verify', [BookingController::class, 'verifyPayment']);
        Route::post('bookings/{booking}/reject', [BookingController::class, 'rejectPayment']);

        // Profile & Bank Info (Profil & Rekening)
        Route::get('profile', [ProfileController::class, 'show']);
        Route::put('profile', [ProfileController::class, 'update']);
        Route::post('profile', [ProfileController::class, 'update']); // untuk file upload (PHP tidak support file via PUT)
        Route::put('profile/password', [ProfileController::class, 'updatePassword']);
        Route::put('profile/bank-info', [ProfileController::class, 'updateBankInfo']);

        // Earnings (Laporan Pendapatan)
        Route::get('earnings', [EarningController::class, 'index']);
    });

    // ==========================================
    // TOURIST ROUTES
    // ==========================================
    Route::prefix('tourist')->group(function () {
        // Profile wisatawan
        Route::get('profile', [TouristProfileController::class, 'show']);
        Route::put('profile', [TouristProfileController::class, 'update']);
        Route::post('profile', [TouristProfileController::class, 'update']); // file upload

        // Jelajahi penginapan (publik bagi wisatawan)
        Route::get('properties', [TouristPropertyController::class, 'index']);
        Route::get('properties/{id}', [TouristPropertyController::class, 'show']);
        Route::get('properties/{id}/reviews', [TouristReviewController::class, 'index']);

        // Reservasi
        Route::get('bookings', [TouristBookingController::class, 'index']);
        Route::post('bookings', [TouristBookingController::class, 'store']);
        Route::get('bookings/{id}', [TouristBookingController::class, 'show']);
        Route::post('bookings/{id}/pay', [TouristBookingController::class, 'pay']);
        Route::post('bookings/{id}/cancel', [TouristBookingController::class, 'cancel']);

        // Ulasan setelah reservasi selesai
        Route::post('bookings/{bookingId}/review', [TouristReviewController::class, 'store']);
    });
});
