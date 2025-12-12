<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;

// Route untuk autentikasi (tanpa login) [cite: 75]
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Route yang dilindungi middleware Sanctum (harus login)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']); // [cite: 75]
    
    // Resource route untuk posts (CRUD) [cite: 103]
    Route::apiResource('posts', PostController::class);
    
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});