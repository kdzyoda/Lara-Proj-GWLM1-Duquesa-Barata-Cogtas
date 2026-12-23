<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Paddler's Coffee Hauz — Web Routes
|--------------------------------------------------------------------------
| Member 1: Home Page
| Member 2: About Page
| Member 3: Contact Page
| Auth & Dashboard: Week 2 Milestone
|--------------------------------------------------------------------------
*/

// Member 1 — Home
Route::view('/', 'home')->name('home');

// Member 2 — About
Route::view('/about', 'about')->name('about');

// Member 3 — Contact
Route::view('/contact', 'contact')->name('contact');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
