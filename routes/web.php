<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/








Route::get('/', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

// Categories Page
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

// Contact Page
Route::get('/contact', [ContactController::class, 'showForm'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

Route::get('/activity', [UserController::class, 'activity'])->name('user.activity')->middleware('auth');



Route::get('/archive/{year}/{month?}', [PostController::class, 'archive'])->name('posts.archive');

// Protected routes (only logged in users)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [PostController::class, 'index'])->name('dashboard');

    // Posts routes
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
    
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    // Search
    Route::get('/search', [PostController::class, 'search'])->name('posts.search');
});

Route::middleware(['auth'])->group(function() {
    Route::get('users/{user}/edit', [App\Http\Controllers\UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [App\Http\Controllers\UserController::class, 'update'])->name('users.update');
});


Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');

// Posts index page
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');


Route::middleware('auth')->group(function () {
    Route::post('/posts/{post}/like', [LikeController::class, 'likePost'])->name('posts.like');
    Route::post('/posts/{post}/dislike', [LikeController::class, 'dislikePost'])->name('posts.dislike');

    // Route::post('/comments/{comment}/like', [LikeController::class, 'likeComment'])->name('comments.like');

    Route::post('/comments/{comment}/dislike', [LikeController::class, 'dislikeComment'])->name('comments.dislike');
});
    // Route::post('/comments/{id}/like', [App\Http\Controllers\CommentController::class, 'like'])->name('comments.like');
Route::post('/comments/{id}/like', [App\Http\Controllers\CommentController::class, 'like'])
    ->name('comments.like')
    ->middleware('auth');



// ✅ Redirect root "/" to dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});





// ✅ Public Dashboard (visible to everyone)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// ✅ Public: View single post
// Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // Post CRUD (except show, already public)
    Route::resource('posts', PostController::class)->except(['show']);

    // Comments (only logged-in users can post)
    Route::post('comments/{post}', [CommentController::class, 'store'])->name('comments.store');
        Route::post('/comments/{comment}/report', [CommentController::class, 'report'])->name('comments.report');
        

    // In web.php
Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store')->middleware('auth');



    // Profile
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});






Route::get('/admin/comments', [AdminController::class, 'comments'])->name('admin.comments')->middleware(['auth','admin']);



Route::middleware(['auth'])->group(function () {
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::post('/comments/{comment}/report', [CommentController::class, 'report'])->name('comments.report');
});

// Admin moderation
Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/comments/{comment}/approve', [CommentController::class, 'approve'])->name('comments.approve');
    Route::post('/comments/{comment}/reject', [CommentController::class, 'reject'])->name('comments.reject');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/comments', [CommentController::class, 'index'])->name('admin.comments.index');
    Route::post('/admin/comments/{comment}/approve', [CommentController::class, 'approve'])->name('admin.comments.approve');
    Route::post('/admin/comments/{comment}/reject', [CommentController::class, 'reject'])->name('admin.comments.reject');
});
/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/user/{id}', [AdminController::class, 'viewUser'])->name('admin.viewUser');
    Route::delete('/admin/comment/{id}', [AdminController::class, 'deleteComment'])->name('admin.deleteComment');
    Route::get('/admin/comment/{id}/edit', [AdminController::class, 'editComment'])->name('admin.editComment');
    Route::put('/admin/comment/{id}', [AdminController::class, 'updateComment'])->name('admin.updateComment');
});

/*
|--------------------------------------------------------------------------
| CKEditor Upload
|--------------------------------------------------------------------------
*/
Route::post('/ckeditor-upload', [App\Http\Controllers\UploadController::class, 'store'])->name('ckeditor.upload');
Route::get('/users/{user}/profile', [UserController::class, 'profile'])->name('users.profile');
// Route::resource('users', UserController::class);
/*
|--------------------------------------------------------------------------
| Auth Routes (Laravel Breeze/Fortify/Auth)
|--------------------------------------------------------------------------
*/
Auth::routes();
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');

require __DIR__.'/auth.php';
