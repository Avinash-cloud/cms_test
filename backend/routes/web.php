<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\MediaController;



// Authentication (CSRF/session)

// Login (session-based)
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Current logged-in user
Route::get('/me', [AuthController::class, 'me'])->middleware('auth:sanctum');


// Posts (session-based access)

Route::middleware('auth:sanctum')->prefix('posts')->group(function () {
    Route::get('/', [PostController::class, 'index'])->name('posts.index');
    Route::get('/{post}', [PostController::class, 'show'])->name('posts.show');
    Route::post('/', [PostController::class, 'store'])->name('posts.store');          // create
    Route::put('/{post}', [PostController::class, 'update'])->name('posts.update');   // update full
    Route::patch('/{post}', [PostController::class, 'update'])->name('posts.patch');  // update partial
    Route::patch('/{post}/publish', [PostController::class, 'togglePublish'])->name('posts.publish');
    Route::delete('/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
});


// Media (session-based access)

Route::middleware('auth:sanctum')->prefix('media')->group(function () {

    // Upload media
    // (same endpoint as /media/upload in api.php but for session SPA)
    Route::post('/upload', [MediaController::class, 'upload'])->name('media.upload');

    // Optional: media list
    Route::get('/', [MediaController::class, 'index'])->name('media.index');

    // Optional: delete
    Route::delete('/{media}', [MediaController::class, 'destroy'])->name('media.destroy');
});



//  Pages (Protected)

Route::middleware('auth:sanctum')->prefix('pages')->group(function () {
    Route::get('/', [PageController::class, 'index'])->name('pages.index');
    Route::get('/{page}', [PageController::class, 'show'])->name('pages.show');
    Route::post('/', [PageController::class, 'store'])->name('pages.store');
    Route::put('/{page}', [PageController::class, 'update'])->name('pages.update');
    Route::patch('/{page}', [PageController::class, 'update'])->name('pages.patch');
    Route::patch('/{page}/publish', [PageController::class, 'togglePublish'])->name('pages.publish');
    Route::delete('/{page}', [PageController::class, 'destroy'])->name('pages.destroy');
});



// Public pages

Route::get('/', [PublicController::class, 'home'])->name('public.home');
Route::get('/blog', [PublicController::class, 'index'])->name('public.blog.index');
Route::get('/blog/{slug}', [PublicController::class, 'show'])->name('public.blog.show');

// Catch-all slug
Route::get('/{slug}', [PublicController::class, 'page'])->name('public.page.show');
