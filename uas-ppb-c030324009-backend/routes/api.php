<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PesertaController;

// Auth API
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// API Peserta dibuat publik agar bisa diakses langsung di browser/testing tanpa token
Route::apiResource('peserta', PesertaController::class)->names('api.peserta');

Route::get('/debug-headers', function (\Illuminate\Http\Request $request) {
    return response()->json([
        'headers' => $request->headers->all(),
        'bearer_token' => $request->bearerToken(),
    ]);
});


// API yang membutuhkan login
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/profile', [AuthController::class, 'profile']);

    Route::post('/logout', [AuthController::class, 'logout']);

});