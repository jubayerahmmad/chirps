<?php

use App\Http\Controllers\ChirpController;
use Illuminate\Support\Facades\Route;

// API routes return JSON instead of Blade views.
// They reuse the same controller methods, but the controller checks
// whether the request expects JSON and responds accordingly.
Route::get('/chirps', [ChirpController::class, 'index']);

// For this learning project, the API uses the same session-based auth
// that the web app already uses. If you later install Sanctum, you can
// switch this to auth:sanctum for token-based API authentication.
Route::middleware('auth')->group(function () {
    Route::post('/chirps', [ChirpController::class, 'store']);
    Route::put('/chirps/{chirp}', [ChirpController::class, 'update']);
    Route::delete('/chirps/{chirp}', [ChirpController::class, 'destroy']);
});
