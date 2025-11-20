<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\MediaController;

// Token-based login for API clients
Route::post('/login', [AuthController::class, 'tokenLogin']); // returns token

// Protected routes using token
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);  // <-- ad
    Route::apiResource('posts', PostController::class);
    Route::patch('posts/{post}/publish', [PostController::class, 'togglePublish']);
    Route::apiResource('pages', PageController::class);
    Route::post('media/upload', [MediaController::class, 'upload']);
});
