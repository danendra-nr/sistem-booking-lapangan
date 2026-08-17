<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FieldController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

// Halaman Utama Publik
Route::get('/', [FieldController::class, 'index'])->name('home');

// Auth Routes (Manual)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// User Dashboard & Booking (Hanya untuk role 'user' & 'admin')
Route::middleware(['auth'])->group(function () {
    
    // User Panel
    Route::middleware([\App\Http\Middleware\EnsureUserRole::class . ':user'])->group(function () {
        Route::get('/dashboard', [BookingController::class, 'dashboard'])->name('user.dashboard');
        Route::get('/fields/{field}/booking', [BookingController::class, 'showForm'])->name('booking.form');
        Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
        Route::post('/booking/{booking}/upload-payment', [BookingController::class, 'uploadPayment'])->name('booking.upload_payment');

        // User Profile & Password
        Route::get('/profile', [ProfileController::class, 'edit'])->name('user.profile');
        Route::put('/profile', [ProfileController::class, 'update'])->name('user.profile.update');
        Route::get('/password', [ProfileController::class, 'password'])->name('user.password');
        Route::put('/password', [ProfileController::class, 'updatePassword'])->name('user.password.update');
    });

    // Admin Panel
    Route::middleware([\App\Http\Middleware\EnsureUserRole::class . ':admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::post('/booking/{booking}/status', [AdminController::class, 'updateBookingStatus'])->name('admin.booking.status');

        // Kelola User (CRUD)
        Route::get('/users', [AdminController::class, 'users'])->name('admin.users.index');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
        
        // Kelola Lapangan
        Route::get('/fields', [AdminController::class, 'fields'])->name('admin.fields');
        Route::post('/fields', [AdminController::class, 'storeField'])->name('admin.fields.store');
        Route::put('/fields/{field}', [AdminController::class, 'updateField'])->name('admin.fields.update');
        Route::delete('/fields/{field}', [AdminController::class, 'deleteField'])->name('admin.fields.delete');

        // Kelola Info Pembayaran
        Route::get('/payments', [AdminController::class, 'payments'])->name('admin.payments');
        Route::post('/payments', [AdminController::class, 'storePayment'])->name('admin.payments.store');
        Route::put('/payments/{payment}', [AdminController::class, 'updatePayment'])->name('admin.payments.update');
        Route::delete('/payments/{payment}', [AdminController::class, 'deletePayment'])->name('admin.payments.delete');

        // Pengaturan Global
        Route::get('/settings', [AdminController::class, 'settings'])->name('admin.settings');
        Route::put('/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');
    });
});
