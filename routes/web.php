<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventRegistrationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;

// 1. Public Routes
Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');

// 2. User Authenticated Routes
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard & My Events
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/my-events', [DashboardController::class, 'myEvents'])->name('my-events.index');

    // Public Event Exploration
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');
    
    // Event Registration Action
    Route::post('/events/{id}/register', [EventRegistrationController::class, 'store'])->name('events.register');

    // Profile Routes (Breeze default)
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 3. Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Controller resource untuk admin event
    Route::resource('events', AdminEventController::class);
});

require __DIR__.'/auth.php';
