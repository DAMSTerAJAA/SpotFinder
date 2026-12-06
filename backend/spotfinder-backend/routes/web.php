<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\PlaceController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.attempt');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('places', [PlaceController::class, 'index'])->name('places.index');
        Route::get('places/create', [PlaceController::class, 'create'])->name('places.create');
        Route::post('places', [PlaceController::class, 'store'])->name('places.store');
        Route::get('places/{place}/edit', [PlaceController::class, 'edit'])->name('places.edit');
        Route::put('places/{place}', [PlaceController::class, 'update'])->name('places.update');
        Route::patch('places/{place}/deactivate', [PlaceController::class, 'deactivate'])->name('places.deactivate');
        Route::patch('places/{place}/activate', [PlaceController::class, 'activate'])->name('places.activate');

        Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('facilities', [FacilityController::class, 'index'])->name('facilities.index');
        Route::post('facilities', [FacilityController::class, 'store'])->name('facilities.store');
        Route::get('facilities/{facility}/edit', [FacilityController::class, 'edit'])->name('facilities.edit');
        Route::put('facilities/{facility}', [FacilityController::class, 'update'])->name('facilities.update');
        Route::delete('facilities/{facility}', [FacilityController::class, 'destroy'])->name('facilities.destroy');

        Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::get('reviews/{review}', [ReviewController::class, 'show'])->name('reviews.show');
        Route::patch('reviews/{review}/moderate', [ReviewController::class, 'moderate'])->name('reviews.moderate');

        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::patch('reports/{report}', [ReportController::class, 'handle'])->name('reports.handle');

        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::patch('users/{user}/block', [UserController::class, 'toggleBlock'])->name('users.block');
    });
});
