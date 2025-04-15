<?php

use App\Http\Controllers\AdminDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard-user', function () {
    return view('index');
})-> name('dashboard-user');

// Login
Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Sign Up
Route::get('/sign-up', action: [AuthController::class, 'signUpPage'])->name('sign-up');
Route::post('/sign-up', [AuthController::class, 'signUp'])->name('sign-up');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/home', [AdminDashboardController::class, 'index'])->name('home');

// landing page
Route::post('/', [AuthController::class, 'landingPage'])->name('landing');
Route::get('/landing', [AuthController::class, 'landingPage'])->name('landing');



