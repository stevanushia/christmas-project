<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhotoController;

// 1. Public Guest Page (The Live Feed)
Route::get('/', [PhotoController::class, 'index'])->name('home');
Route::get('/feed', [PhotoController::class, 'feed'])->name('feed'); // API endpoint for live updates
Route::get('/admin/upload', [PhotoController::class, 'create'])->name('upload.form');
Route::post('/admin/upload', [PhotoController::class, 'store'])->name('upload.store');
// 2. Admin Routes (Protected)
// Use Laravel Breeze/Jetstream for auth, or a simple middleware
// Route::middleware(['auth'])->group(function () {
    
// });