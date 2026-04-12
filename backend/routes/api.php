<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::prefix('client')->middleware(['system-user'])->group(function () {
        require __DIR__.'/api/client.php';
    });

    Route::prefix('admin')
        ->middleware(['system-admin'])
        ->group(function () {
            require __DIR__.'/api/admin.php';
        });
});
