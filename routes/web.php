<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\FollowerController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// Route::resource('posts', PostController::class)->only(['create', 'store', 'edit', 'update', 'destroy'])->iddleware("auth");
Route::resource('posts', PostController::class)->middleware("auth");
Route::resource('comments', CommentController::class)->middleware('auth');
Route::post('/posts/{post}/like', [LikeController::class, 'toggle'])->name('posts.like')->middleware('auth');
Route::middleware('auth')->group(function () {
    Route::post('/follow/{user}', [FollowerController::class, 'follow'])->name('follow');
    Route::delete('/unfollow/{user}', [FollowerController::class, 'unfollow'])->name('unfollow');
});
// display user profile
Route::get('/myprofile', [ProfileController::class, 'MyProfile'])->name('DisplayMyProfile');
// display any other user's profile
Route::get('/profile/{userId}', [ProfileController::class, 'UserProfile'])->name('UserProfile');
// mark notifications as read
Route::post('/notifications/mark-as-read', function () {
    auth()->user()->unreadNotifications->markAsRead();
    return response()->json(['status' => 'success']);
})->name('notifications.markAsRead')->middleware('auth');
// search route
Route::get('/search', [PostController::class, 'search'])->name('search');
// saved posts routes
Route::post('/posts/{id}/save', [PostController::class, 'savePost'])->name('posts.save')->middleware('auth');
Route::get('/savedPosts', function () {
    $user = auth()->user();
    $posts = $user->savedPosts()->latest()->paginate(5);
    return view('posts.savedPosts', ['posts' => $posts]);
})->name('posts.saved')->middleware('auth');
require __DIR__ . '/auth.php';
