<?php

use App\Http\Controllers\Api\V1\HealthController;
use Illuminate\Support\Facades\Route;

// Endpoint publik untuk memeriksa kesiapan API
Route::get('/health', HealthController::class)
    ->name('health');