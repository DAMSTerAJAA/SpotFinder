<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\FavoriteController;
use App\Http\Controllers\Api\V1\MetaController;
use App\Http\Controllers\Api\V1\PlaceController;
use App\Http\Controllers\Api\V1\ReportController;
use App\Http\Controllers\Api\V1\ReviewController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Publik
    Route::post('auth/register', [AuthController::class, 'register']);
    Route::post('auth/login', [AuthController::class, 'login']);

    Route::get('places', [PlaceController::class, 'index']);
    Route::get('places/{place:slug}', [PlaceController::class, 'show']);
    Route::get('places/{place:slug}/reviews', [PlaceController::class, 'reviews']);

    Route::get('meta/categories', [MetaController::class, 'categories']);
    Route::get('meta/facilities', [MetaController::class, 'facilities']);
    Route::get('meta/aspects', [MetaController::class, 'aspects']);

    // Butuh token Sanctum
    Route::middleware(['auth:sanctum', 'not-blocked'])->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::get('me/reviews', [ReviewController::class, 'mine']);

        Route::post('places/{place:slug}/reviews', [ReviewController::class, 'store']);
        Route::put('reviews/{review}', [ReviewController::class, 'update']);
        Route::patch('reviews/{review}', [ReviewController::class, 'update']);
        Route::delete('reviews/{review}', [ReviewController::class, 'destroy']);

        Route::post('reviews/{review}/report', [ReportController::class, 'store']);

        Route::get('favorites', [FavoriteController::class, 'index']);
        Route::post('favorites/{place:slug}', [FavoriteController::class, 'store']);
        Route::delete('favorites/{place:slug}', [FavoriteController::class, 'destroy']);
    });
});
