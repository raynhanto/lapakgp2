<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\ListingPhotoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [ListingController::class, 'index'])->name('home');
Route::get('/preloved', [ListingController::class, 'index'])->defaults('category', 'preloved')->name('preloved');
Route::get('/jualan', [ListingController::class, 'index'])->defaults('category', 'jualan')->name('jualan');
Route::get('/jasa', [ListingController::class, 'index'])->defaults('category', 'jasa')->name('jasa');
Route::get('/search', [ListingController::class, 'index'])->name('search');
Route::get('/listing/{id}-{slug}', [ListingController::class, 'show'])->name('listings.show');

// Member routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/listings/create', [ListingController::class, 'create'])->name('listings.create');
    Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
    Route::get('/listings/{listing}/edit', [ListingController::class, 'edit'])->name('listings.edit');
    Route::put('/listings/{listing}', [ListingController::class, 'update'])->name('listings.update');
    Route::delete('/listings/{listing}', [ListingController::class, 'destroy'])->name('listings.destroy');
    Route::post('/listings/{listing}/sold', [ListingController::class, 'markSold'])->name('listings.sold');

    Route::post('/listings/photos/upload', [ListingPhotoController::class, 'upload'])->name('photos.upload');
    Route::delete('/listings/photos/revert', [ListingPhotoController::class, 'revert'])->name('photos.revert');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/addresses', [ProfileController::class, 'storeAddress'])->name('profile.addresses.store');
    Route::delete('/profile/addresses/{address}', [ProfileController::class, 'destroyAddress'])->name('profile.addresses.destroy');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/listings', [Admin\ListingController::class, 'index'])->name('listings.index');
    Route::get('/listings/pending', [Admin\ListingController::class, 'pending'])->name('listings.pending');
    Route::get('/listings/{listing}', [Admin\ListingController::class, 'show'])->name('listings.show');
    Route::post('/listings/{listing}/approve', [Admin\ListingController::class, 'approve'])->name('listings.approve');
    Route::post('/listings/{listing}/reject', [Admin\ListingController::class, 'reject'])->name('listings.reject');
    Route::post('/listings/{listing}/sold', [Admin\ListingController::class, 'markSold'])->name('listings.sold');
    Route::delete('/listings/{listing}', [Admin\ListingController::class, 'destroy'])->name('listings.destroy');

    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [Admin\UserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/deactivate', [Admin\UserController::class, 'deactivate'])->name('users.deactivate');
    Route::post('/users/{user}/activate', [Admin\UserController::class, 'activate'])->name('users.activate');
});

require __DIR__ . '/auth.php';
