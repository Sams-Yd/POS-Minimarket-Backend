<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Middleware\EnsureActiveUser;
use Illuminate\Support\Facades\Route;

// Endpoint publik untuk memeriksa kesiapan API
Route::get('/health', HealthController::class)
    ->name('health');

// Endpoint autentikasi pengguna
Route::prefix('auth')->name('auth.')->group(function () {

    // Login dengan pembatasan percobaan
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:auth-login')
        ->name('login');

    // Endpoint khusus pengguna yang terautentikasi dan aktif
    Route::middleware([
        'auth:sanctum',
        EnsureActiveUser::class,
    ])->group(function () {

        Route::get('/me', [AuthController::class, 'me'])
            ->name('me');

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');
    });
});