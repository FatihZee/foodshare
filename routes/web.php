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

//kategori donasi 

use App\Http\Controllers\KategoriDonasiController;

Route::get('/kategori/create', [KategoriDonasiController::class, 'create'])->name('kategori.create');
Route::post('/kategori/store', [KategoriDonasiController::class, 'store'])->name('kategori.store');
// Menambahkan route untuk menampilkan daftar kategori donasi
Route::get('/kategori', [KategoriDonasiController::class, 'indexdonasi'])->name('kategori.index');
