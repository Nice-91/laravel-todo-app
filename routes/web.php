<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TodoController;

// Home route
Route::get('/', function () {
    return view('welcome');
});

// Dashboard route with auth and verified middleware
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes within auth middleware
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Auth routes (from Breeze or any other auth package)
require __DIR__.'/auth.php';

// Todo routes within auth middleware
Route::middleware(['auth'])->group(function () {
    // Resource routes for TodoController
    Route::resource('todos', TodoController::class);

    // Custom route for marking todos as completed
    Route::patch('todos/{todo}/complete', [TodoController::class, 'markComplete'])->name('todos.markComplete');
});
