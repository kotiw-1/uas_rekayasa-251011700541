<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\DokterController;
use App\Http\Controllers\Api\V1\ReservasiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::apiResource('dokter', DokterController::class);

        Route::get('/reservasi', [ReservasiController::class, 'index']);
        Route::post('/reservasi', [ReservasiController::class, 'store']);
    });
});