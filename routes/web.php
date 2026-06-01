<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StatistikController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout')->middleware('auth');

// Member — harus login
Route::middleware('auth')->group(function () {
    Route::get('/statistik', [StatistikController::class, 'index'])->name('statistik');
});

// Admin — harus login + role admin
Route::middleware(['auth', \App\Http\Middleware\CheckAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/',                       [AdminController::class, 'index'])->name('index');
    Route::post('/users',                 [AdminController::class, 'store'])->name('users.store');
    Route::put('/users/{user}',           [AdminController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}',        [AdminController::class, 'destroy'])->name('users.destroy');
});
