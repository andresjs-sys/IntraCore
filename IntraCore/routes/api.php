<?php

use App\Http\Controllers\Api\MobileAuthController;
use App\Http\Controllers\Api\MobileSolicitudController;
use Illuminate\Support\Facades\Route;

Route::prefix('mobile')->group(function () {
    Route::post('/auth/login', [MobileAuthController::class, 'login']);

    Route::middleware('mobile.token')->group(function () {
        Route::post('/auth/logout', [MobileAuthController::class, 'logout']);
        Route::get('/solicitudes', [MobileSolicitudController::class, 'index']);
        Route::post('/solicitudes', [MobileSolicitudController::class, 'store']);
    });
});
