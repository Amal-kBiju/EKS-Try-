<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/**
 * 1. Infrastructure Health Check
 * Industry Standard: This route bypasses most middleware and logic
 * to give the AWS Load Balancer a fast, reliable "200 OK".
 */
Route::get('/health', function () {
    return response('Healthy', 200);
});

/**
 * 2. Public Routes
 */
// Root path loads the login form
Route::get('/', [AuthController::class, 'showLogin'])->name('login');

// Alias for /login
Route::get('/login', [AuthController::class, 'showLogin']);

// Process login
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');


/**
 * 3. Protected Routes
 */
Route::middleware(['auth'])->group(function () {
    
    Route::get('/dashboard', function () {
        // Using a basic view or a string for the dashboard
        return "<h1>Dashboard</h1><p>Welcome back, " . auth()->user()->name . "!</p>" . 
               "<form action='" . route('logout') . "' method='POST'>" . 
               csrf_field() . 
               "<button type='submit'>Logout</button></form>";
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
