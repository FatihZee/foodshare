
<?php

use App\Http\Controllers\AdminDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DonasiController;
use App\Http\Controllers\KategoriDonasiController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\PenerimaController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ArticleController;
use App\Http\Middleware\CheckUser;
use App\Http\Middleware\EnsureUserHasRole;

// Route::get('/', function () {
//     return view('landingpage.index');
// });

Route::get('/', [LandingPageController::class, 'index'])->name('homepage');

Route::get('/user', [PenerimaController::class, 'index'])->name('user.index')->middleware(['auth', EnsureUserHasRole::class.':user']);

Route::get('/donasi', [DonasiController::class, 'index'])->name('donasi.index')->middleware(['auth', EnsureUserHasRole::class.':admin,donatur']);
Route::get('/donasi/create', [DonasiController::class, 'getCreateForm'])->name('donasi.create')->middleware(['auth', EnsureUserHasRole::class.':admin,donatur']);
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


//article
Route::get('/article', [ArticleController::class, 'index'])->name('article.index');
Route::get('/article/create', [ArticleController::class, 'create'])->name('article.create');
Route::post('/article/store', [ArticleController::class, 'store'])->name('article.store');

//wishlist
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist', [WishlistController::class, 'store'])->name('wishlist.store');
Route::get('/wishlist/list', [WishlistController::class, 'list'])->name('wishlist.list');


//---<<< ROuTES MODULES >>>---//
require __DIR__.'/modules/claim.php';
require __DIR__.'/modules/notification.php';