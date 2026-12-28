<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\LibraryController;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

// Route publik (bisa diakses semua user)
Route::get('/media', [MediaController::class, 'index']);
Route::get('/media/{id}', [MediaController::class, 'show']);

// Route khusus creator (wajib login + role creator)
Route::middleware(['auth:api', 'role:creator'])->group(function () {
    Route::post('/media', [MediaController::class, 'store']);
    Route::put('/media/{id}', [MediaController::class, 'update']);
    Route::delete('/media/{id}', [MediaController::class, 'destroy']);
});

// Route library/bookmark (wajib login, semua role)
Route::middleware('auth:api')->prefix('library')->group(function () {
    Route::get('/', [LibraryController::class, 'index']);
    Route::post('/', [LibraryController::class, 'store']);
    Route::delete('/{mediaId}', [LibraryController::class, 'destroy']);
});