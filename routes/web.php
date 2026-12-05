<?php

use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('password/change', [ChangePasswordController::class, 'edit'])->name('password.change.edit');
    Route::put('password/change', [ChangePasswordController::class, 'update'])->name('password.change.update');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'verified', 'can:manage-users'])->group(function () {
    Route::resource('users', UserController::class)->except(['show', 'update']);
    Route::patch('users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::patch('users/{user}/status', [UserController::class, 'updateStatus'])->name('users.status');
});

require __DIR__.'/settings.php';
