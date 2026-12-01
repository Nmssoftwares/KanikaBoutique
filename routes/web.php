<?php
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AnalyticsController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('track/{label}', [HomeController::class, 'track'])
    ->whereIn('label', ['call', 'whatsapp', 'instagram', 'youtube', 'directions'])
    ->middleware('throttle:60,1')
    ->name('track');

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics');
    Route::get('settings', [ContentController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [ContentController::class, 'update'])->name('settings.update');
    Route::patch('items/{item}/toggle', [ItemController::class, 'toggle'])->name('items.toggle');
    Route::resource('items', ItemController::class)->except('show');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';