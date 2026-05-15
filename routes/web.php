<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CommentController;

// 👇 Routes عمومية: متاحة للكل (login/register/home)

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('Auth.login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('Auth.register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// 👇 Routes خاصة بالمستخدمين المسجّلين فقط
Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Stories
    Route::resource('stories', StoryController::class)->except(['index']);
    Route::get('/stories/{id}/edit', [StoryController::class, 'edit'])->name('stories.edit');
    Route::delete('/stories/{id}', [StoryController::class, 'destroy'])->name('stories.destroy');
    Route::get('/stories/{id}', [StoryController::class, 'show'])->name('stories.show');
    Route::post('/stories/{story}/favourite', [StoryController::class, 'favourite'])->name('stories.favourite');

    // Comments
    Route::get('/stories/{id}/comments', [CommentController::class, 'getStoryComments']);
    Route::post('/stories/{story}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // Evaluations
    Route::get('/trending', [EvaluationController::class, 'index'])->name('stories.trending');

    // Profile
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/{id}', [ProfileController::class, 'show'])->name('profile.show');
});
