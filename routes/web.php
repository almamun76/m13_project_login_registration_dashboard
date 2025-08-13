<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\AuthCookieMiddleware;
use App\Http\Middleware\PreventBowserBackButtonMiddleware;

// route to display registration form
Route::get('/', [AuthController::class, 'showRegister'])->name('register-form');

// route to receive requested data submitted by registration form and save into users table
Route::post('/register', [AuthController::class, 'register'])->name('register');

// route to display login form
Route::get('/login', [AuthController::class, 'showLogin'])->name('login-form');

// route to receive requested data submitted by login form and let a user log in
Route::post('/login', [AuthController::class, 'login'])->name('login');

// grouping multiple route together
// The middlewares listed inside middleware([...]) will run before any route inside this group.
Route::middleware([AuthCookieMiddleware::class,PreventBowserBackButtonMiddleware::class])->group(function () {
    // route to display dashboard view after login
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    // route to logout
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});
