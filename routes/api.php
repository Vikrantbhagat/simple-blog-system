<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Public Posts
|--------------------------------------------------------------------------
*/
Route::get('/posts',            [PostController::class, 'apiIndex']);
Route::get('/posts/{post:slug}',[PostController::class, 'apiShow']); // bind by slug for show

/*
|--------------------------------------------------------------------------
| Protected routes (sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    // Posts
    Route::post('/posts',           [PostController::class, 'apiStore']);
    Route::put('/posts/{post}',     [PostController::class, 'apiUpdate']);
    Route::delete('/posts/{post}',  [PostController::class, 'apiDestroy']);

    // Comments
    Route::post('/posts/{post}/comments', [CommentController::class, 'apiStore']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
});
