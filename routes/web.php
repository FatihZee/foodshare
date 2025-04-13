<?php

use App\Http\Controllers\AdminDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
<<<<<<< HEAD
use App\Http\Controllers\CategoryController;
=======
>>>>>>> 87f1a6b (Create Kategori dan Read Kategori Donasi)

Route::get('/', function () {
    return view('welcome');
});

<<<<<<< HEAD
// kategori
Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');

//lihat ketgori
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
=======
>>>>>>> 87f1a6b (Create Kategori dan Read Kategori Donasi)


// Login
Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Sign Up
Route::get('/sign-up', [AuthController::class, 'signUpPage'])->name('sign-up');
Route::post('/sign-up', [AuthController::class, 'signUp'])->name('sign-up');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/home', [AdminDashboardController::class, 'index'])->name('home');
<<<<<<< HEAD
=======

//kategori donasi 

Route::get('/kategori-donasi/create', [KategoriDonasiController::class, 'create']);
Route::post('/kategori-donasi/store', [KategoriDonasiController::class, 'store']);
>>>>>>> 87f1a6b (Create Kategori dan Read Kategori Donasi)
