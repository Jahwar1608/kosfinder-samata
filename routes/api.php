<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KosController;
use App\Http\Controllers\AuthController;

// Route Publik (Bisa diakses mahasiswa tanpa login)
Route::post('/login', [AuthController::class, 'login']);
Route::get('kos/compare', [KosController::class, 'compare']);
Route::get('kos', [KosController::class, 'index']);
Route::get('kos/{id}', [KosController::class, 'show']);

// Route Khusus Admin (Wajib Login / Bawa Token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('kos', [KosController::class, 'store']);
    Route::put('kos/{id}', [KosController::class, 'update']);
    Route::delete('kos/{id}', [KosController::class, 'destroy']);
});