<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\FacilityBookingController;
use App\Http\Controllers\Api\FacilityController;
use App\Http\Controllers\Api\ItemBorrowingController;
use App\Http\Controllers\Api\ItemController;
use Illuminate\Support\Facades\Route;

// Public Auth Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public Catalog Routes (bisa diakses sebelum/sesudah login)
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/items', [ItemController::class, 'index']);
Route::get('/items/{item}', [ItemController::class, 'show']);
Route::get('/facilities', [FacilityController::class, 'index']);
Route::get('/facilities/{facility}', [FacilityController::class, 'show']);

// Protected Routes (Wajib Login / Bearer Token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Peminjaman Barang (User & Admin)
    Route::get('/item-borrowings', [ItemBorrowingController::class, 'index']);
    Route::post('/item-borrowings', [ItemBorrowingController::class, 'store']);
    Route::get('/item-borrowings/{itemBorrowing}', [ItemBorrowingController::class, 'show']);

    // Booking Fasilitas (User & Admin)
    Route::get('/facility-bookings', [FacilityBookingController::class, 'index']);
    Route::post('/facility-bookings', [FacilityBookingController::class, 'store']);
    Route::get('/facility-bookings/{facilityBooking}', [FacilityBookingController::class, 'show']);
    Route::patch('/facility-bookings/{facilityBooking}/cancel', [FacilityBookingController::class, 'cancel']);

    // Khusus Admin (CRUD Master Data & Approval)
    Route::middleware('admin')->group(function () {
        // Categories CRUD
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{category}', [CategoryController::class, 'update']);
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

        // Items CRUD
        Route::post('/items', [ItemController::class, 'store']);
        Route::put('/items/{item}', [ItemController::class, 'update']);
        Route::delete('/items/{item}', [ItemController::class, 'destroy']);

        // Facilities CRUD
        Route::post('/facilities', [FacilityController::class, 'store']);
        Route::put('/facilities/{facility}', [FacilityController::class, 'update']);
        Route::delete('/facilities/{facility}', [FacilityController::class, 'destroy']);

        // Approval & Return Peminjaman Barang
        Route::patch('/item-borrowings/{itemBorrowing}/approve', [ItemBorrowingController::class, 'approve']);
        Route::patch('/item-borrowings/{itemBorrowing}/reject', [ItemBorrowingController::class, 'reject']);
        Route::patch('/item-borrowings/{itemBorrowing}/return', [ItemBorrowingController::class, 'returnItem']);

        // Approval & Complete Booking Fasilitas
        Route::patch('/facility-bookings/{facilityBooking}/approve', [FacilityBookingController::class, 'approve']);
        Route::patch('/facility-bookings/{facilityBooking}/reject', [FacilityBookingController::class, 'reject']);
        Route::patch('/facility-bookings/{facilityBooking}/complete', [FacilityBookingController::class, 'complete']);
    });
});
