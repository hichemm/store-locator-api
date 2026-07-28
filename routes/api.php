<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\AuthController;

// Auth API Token
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Stores
    Route::get('/stores', [StoreController::class, 'index']);
    Route::get('/stores/near', [StoreController::class, 'near']);
    Route::get('/stores/filter', [StoreController::class, 'filter']);

    Route::middleware(['role:admin|manager'])->group(function () {
        Route::post('/stores', [StoreController::class, 'add'])
            ->middleware('can:stores.create');

        Route::put('/stores/{store}', [StoreController::class, 'update'])
            ->middleware('can:stores.update');

        Route::delete('/stores/{store}', [StoreController::class, 'destroy'])
            ->middleware('can:stores.delete');
    });
});
