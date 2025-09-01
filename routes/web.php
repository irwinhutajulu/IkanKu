<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FeedPurchaseController;
use App\Http\Controllers\FeedStockController;
use App\Http\Controllers\FeedingLogController;
use App\Http\Controllers\CultivationCycleController;
use App\Http\Controllers\CycleDetailController;
use App\Http\Controllers\FeedTypeController;
use App\Http\Controllers\PondController;
use App\Http\Controllers\HarvestEventController;

Route::middleware(['auth','verified'])->group(function () {
    // core resources
    Route::resource('feeding-logs', FeedingLogController::class);
    Route::resource('cycles', CultivationCycleController::class);
    Route::resource('cycles.details', CycleDetailController::class)->shallow();

    // feed / inventory
    Route::resource('feed-types', FeedTypeController::class);
    Route::resource('feed-purchases', FeedPurchaseController::class);
    Route::resource('feed-stocks', FeedStockController::class);

    // ponds
    Route::resource('ponds', PondController::class);

    // AJAX endpoint: species untuk cycle (digunakan di form panen)
    Route::get('cycles/{cycle}/species', [HarvestEventController::class, 'speciesByCycle'])->name('cycles.species');

    // harvest module
    Route::resource('harvest-events', HarvestEventController::class);

    // profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // User management (admin)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    });
});

// public / unauthenticated routes
Route::get('/', function () {
    return view('welcome');
});

// dashboard handled by controller
Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth','verified'])
    ->name('dashboard');

require __DIR__.'/auth.php';
