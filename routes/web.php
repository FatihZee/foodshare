<?php

use App\Http\Controllers\AdminDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});



// Login
Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Sign Up
Route::get('/sign-up', [AuthController::class, 'signUpPage'])->name('sign-up');
Route::post('/sign-up', [AuthController::class, 'signUp'])->name('sign-up');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/home', [AdminDashboardController::class, 'index'])->name('home');

















































// === Route Fitur Claim ===
require __DIR__.'/modules/claim.php';