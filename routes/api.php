<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CommentController;
use App\Http\Controllers\Api\FollowerController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\LikeController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('/forget-password', [AuthController::class, 'forgetPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::post('/change-password', [AuthController::class, 'changePassword'])->middleware('auth:sanctum');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Profile routes
Route::group(['prefix' => 'profile', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [ProfileController::class, 'getProfile']);
    Route::post('/update', [ProfileController::class, 'updateProfile']);
    Route::get("/{userId}", [ProfileController::class, 'getUserProfile']);
});
// Posts routes 
Route::group(['prefix' => 'posts', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/', [PostController::class, 'index']);
    Route::get('/search', [PostController::class, 'searchPosts']);
    Route::post('/', [PostController::class, 'store']);
    Route::get('/{postId}', [PostController::class, 'show']);
    Route::put('/{postId}', [PostController::class, 'update']);
    Route::delete('/{postId}', [PostController::class, 'destroy']);
    Route::post('/{postId}/save', [PostController::class, 'toggleSavePost']);
    Route::get('/saved/list', [PostController::class, 'getSavedPosts']);
});
// Comments routes
Route::group(['prefix' => 'comments', 'middleware' => 'auth:sanctum'], function () {
    Route::get('/{postId}', [CommentController::class, 'getAllComments']);
    Route::post('/{postId}', [CommentController::class, 'addComment']);
    Route::put('/{commentId}', [CommentController::class, 'updateComment']);
    Route::delete('/{commentId}', [CommentController::class, 'deleteComment']);
});
// Likes routes
Route::post('/posts/{postId}/like', [LikeController::class, 'toggleLike'])->middleware('auth:sanctum');
// follow & following
Route::post('/follow/{userId}', [FollowerController::class, 'toggleFollow'])->middleware('auth:sanctum');
Route::get('/users/{userId}/followers', [FollowerController::class, 'getFollowers'])->middleware('auth:sanctum');
Route::get('/users/{userId}/followings', [FollowerController::class, 'getFollowings'])->middleware('auth:sanctum');
