<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FingerprintController;

// Health check endpoint
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'API is running',
        'timestamp' => now()
    ]);
});

Route::post('/log-fingerprint', [FingerprintController::class, 'store']);
