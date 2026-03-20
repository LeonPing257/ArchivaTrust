<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Redirect root to dashboard (will require auth)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Protected routes for authenticated users
Route::middleware(['auth', 'verified'])->group(function () {
    // main dashboard with per-role logic
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/statistics', [DashboardController::class, 'statistics'])
         ->name('dashboard.statistics');

    // document management
    Route::resource('documents', DocumentController::class);
    Route::get('documents/{document}/download', [DocumentController::class, 'download'])
         ->name('documents.download');
    Route::get('documents/{document}/preview', [DocumentController::class, 'preview'])
         ->name('documents.preview');
    Route::get('/search', [DocumentController::class, 'search'])->name('documents.search');

    // categories & tags
    Route::resource('categories', CategoryController::class);
    Route::resource('tags', TagController::class);

    // user administrative pages
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::get('users/{user}/edit-roles', [UserController::class, 'editRoles'])
         ->name('users.edit-roles');
    Route::patch('users/{user}/update-roles', [UserController::class, 'updateRoles'])
         ->name('users.update-roles');
    Route::get('users/{user}/access-history', [UserController::class, 'accessHistory'])
         ->name('users.access-history');

    // profile management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
