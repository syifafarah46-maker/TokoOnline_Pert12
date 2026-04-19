<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudioController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\AdminController; // Jika Anda punya AdminController terpisah

// =======================================================
// RUTE PUBLIC & GUEST
// =======================================================

// Studio Listing (Homepage)
// Diubah namanya menjadi 'studios.index'
Route::get('/', [StudioController::class, 'index'])->name('studios.index'); 

// Studio Detail
Route::get('/studios/{studio:id}', [StudioController::class, 'show'])->name('studios.show');

// Studio Search
Route::get('/studios/search', [StudioController::class, 'search'])->name('studios.search'); 

// Auth
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// =======================================================
// RUTE PROTECTED (AUTHENTICATED USERS)
// =======================================================

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // User Dashboard (My Bookings)
    Route::get('/dashboard', [BookingController::class, 'myBookings'])->name('dashboard');

    // Booking
    Route::post('/studio/{studio}/book', [BookingController::class, 'store'])->name('booking.store');
    
    // =======================================================
    // RUTE ADMIN
    // =======================================================

    Route::middleware(['can:is_admin'])->prefix('admin')->name('admin.')->group(function () {
        
        // Admin Dashboard
        // Jika Anda memiliki AdminController, ubah ini
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard'); 

        // Admin Studio Management (Resource Route)
        Route::resource('studios', StudioController::class)->except(['index', 'show']);

        // Mapping Custom Admin Studio Index
        Route::get('/studios', [StudioController::class, 'adminIndex'])->name('studios.index');
    });
});