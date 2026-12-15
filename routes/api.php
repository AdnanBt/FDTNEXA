<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EmailVerificationController;
use App\Http\Controllers\Api\FieldToolController;
use App\Http\Controllers\Api\BulkGeneratorController;
use App\Http\Controllers\FieldToolController as WebFieldToolController;
use Illuminate\Support\Facades\Route;

// Public mobile authentication routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1');

    // Public signed email verification link
    Route::get('/email/verify/{id}/{hash}', [
        EmailVerificationController::class,
        'verify',
    ])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('api.auth.email.verify');

    // Protected mobile authentication routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::post(
            '/email/verification-notification',
            [AuthController::class, 'resendVerificationEmail']
        )->middleware('throttle:6,1');
    });
});

// Protected Field Tool API
Route::middleware(['auth:sanctum', 'throttle:30,1'])
    ->prefix('field-tool')
    ->group(function () {
        Route::post('/calculate', [
            FieldToolController::class,
            'calculate',
        ])->middleware('verified');

        Route::post('/generate', [
            WebFieldToolController::class,
            'generateExcel',
        ])->middleware('verified');
    });

// Protected Bulk Generator API
Route::middleware(['auth:sanctum', 'throttle:30,1'])
    ->prefix('bulk-generator')
    ->group(function () {
        Route::post('/generate', [
            BulkGeneratorController::class,
            'generate',
        ])->middleware('verified');
    });
