<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminInsightsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/about', 'about')->name('about');

// Photos (public browse + detail)
Route::get('/photos/create', [PhotoController::class, 'create'])->middleware('auth')->name('photos.create');
Route::post('/photos', [PhotoController::class, 'store'])->middleware(['auth', 'throttle:5,60'])->name('photos.store');
Route::get('/photos/{photo}', [PhotoController::class, 'show'])->name('photos.show');

// Interactions (auth)
Route::post('/photos/{photo}/like', [PhotoController::class, 'like'])->middleware('auth')->name('photos.like');
Route::post('/photos/{photo}/comments', [PhotoController::class, 'comment'])->middleware(['auth', 'throttle:10,1'])->name('photos.comments.store');
Route::post('/photos/{photo}/report', [PhotoController::class, 'report'])->middleware('auth')->name('photos.report');

// Admin — Control Tower
Route::prefix('altara-control-tower')->middleware(['auth', 'is_admin'])->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/insights', [AdminInsightsController::class, 'index'])->name('insights');
    Route::delete('/photos/{photo}', [AdminController::class, 'destroy'])->name('photos.destroy');
    Route::patch('/photos/{photo}/unhide', [AdminController::class, 'unhide'])->name('photos.unhide');
});

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
