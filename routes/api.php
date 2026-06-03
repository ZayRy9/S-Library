<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Esp32Controller;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentController;

// ==========================================
// API RFID (UNTUK ESP32)
// ==========================================
Route::prefix('rfid')->group(function () {
    Route::post('/check', [Esp32Controller::class, 'checkCard']);
    Route::post('/borrow', [Esp32Controller::class, 'borrow']);
    Route::post('/return', [Esp32Controller::class, 'returnBook']);
    Route::post('/attendance', [Esp32Controller::class, 'attendance']);
});


// ==========================================
// API FLUTTER (UNTUK MOBILE APP)
// ==========================================
Route::prefix('app')->group(function () {

    // Login (tanpa token)
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']); 

    // Protected (pakai Sanctum)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/student/profile', [StudentController::class, 'profile']);
        Route::get('/student/history', [StudentController::class, 'history']);
    });

});