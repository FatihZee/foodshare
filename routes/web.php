<?php

use App\Http\Controllers\AdminDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DonasiController;
use App\Http\Controllers\KategoriDonasiController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/donasi', [DonasiController::class, 'index'])->name('donasi.index');
Route::get('/donasi/create', [DonasiController::class, 'getCreateForm'])->name('donasi.create');
Route::post('/donasi/store', [DonasiController::class, 'store'])->name('donasi.store');
Route::get('/donasi/detail/{donasi}', [DonasiController::class, 'detail'])->name('donasi.detail');
// Route::get('/donasi/edit/{id}', [DonasiController::class, 'edit'])->name('donasi.edit');
// Route::post('/donasi/update/{id}', [DonasiController::class, 'update'])->name('donasi.update');
Route::delete('/donasi/delete/{donasi}', [DonasiController::class, 'delete'])->name('donasi.delete');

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

Route::get('/kategori/create', [KategoriDonasiController::class, 'create'])->name('kategori.create');
Route::post('/kategori/store', [KategoriDonasiController::class, 'store'])->name('kategori.store');
// Menambahkan route untuk menampilkan daftar kategori donasi
Route::get('/kategori', [KategoriDonasiController::class, 'indexdonasi'])->name('kategori.index');