<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookmarkController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\SearchController;
use App\Http\Controllers\Api\SongController;
use App\Http\Controllers\Api\StatsController;
use App\Http\Controllers\Api\Admin\SongController as AdminSongController;
use App\Http\Controllers\Api\Admin\CategoryController as AdminCategoryController;
use App\Http\Middleware\EnsureIsAdmin;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Lagu Sion Digital
|--------------------------------------------------------------------------
*/

// API v1
Route::prefix('v1')->group(function () {

    // ─── Public Routes ─────────────────────────────────────
    Route::get('/songs', [SongController::class, 'index']);
    Route::get('/songs/random', [SongController::class, 'random']);
    Route::get('/songs/{number}', [SongController::class, 'show'])->where('number', '[0-9]+');
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{slug}', [CategoryController::class, 'show']);
    Route::get('/search', [SearchController::class, 'index']);
    Route::get('/stats', [StatsController::class, 'index']);

    // ─── Auth Routes ───────────────────────────────────────
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::get('/user', [AuthController::class, 'user']);
        });
    });

    // ─── Authenticated User Routes ─────────────────────────
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/bookmarks', [BookmarkController::class, 'index']);
        Route::post('/bookmarks', [BookmarkController::class, 'store']);
        Route::delete('/bookmarks/{id}', [BookmarkController::class, 'destroy']);
    });

    // ─── Admin Routes ──────────────────────────────────────
    Route::middleware(['auth:sanctum', EnsureIsAdmin::class])->prefix('admin')->group(function () {
        Route::post('/songs', [AdminSongController::class, 'store']);
        Route::put('/songs/{id}', [AdminSongController::class, 'update']);
        Route::delete('/songs/{id}', [AdminSongController::class, 'destroy']);
        Route::post('/songs/{id}/audio', [AdminSongController::class, 'uploadAudio']);

        Route::post('/categories', [AdminCategoryController::class, 'store']);
        Route::put('/categories/{id}', [AdminCategoryController::class, 'update']);
    });
});
