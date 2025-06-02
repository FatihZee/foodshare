<?php

use App\Http\Middleware\CheckUser;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DonasiController;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PenerimaController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\AppRatingController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\SRDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\KategoriDonasiController;
use App\Http\Controllers\DonaturDashboardController;


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');


Route::get('/admin/dashboard-pdf', [AdminDashboardController::class, 'generatePdf'])->name('dashboard.pdf');

Route::get('/', [LandingPageController::class, 'index'])->name('landingpage.index');

Route::middleware(['auth', EnsureUserHasRole::class . ':user'])->group(function () {
    Route::get('/user', [PenerimaController::class, 'index'])->name('user.index');

    
Route::middleware(['guest'])->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    // Sign Up
    Route::get('/sign-up', [AuthController::class, 'signUpPage'])->name('sign-up');
    Route::post('/sign-up', [AuthController::class, 'signUp'])->name('sign-up');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Route wishlist
    Route::get('/wishlist', [WishlistController::class, 'list'])->name('wishlist.list');
    Route::get('/wishlist/create', [WishlistController::class, 'index'])->name('wishlist.create');
    Route::post('/wishlist/store', [WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/{id}', [WishlistController::class, 'destroy'])->name('wishlist.destroy');
});

Route::middleware(['auth', EnsureUserHasRole::class . ':admin,donatur'])->group(function () {
    // Route Donasi
    Route::get('/donasi', [DonasiController::class, 'index'])->name('donasi.index');
    Route::get('/donasi/create', [DonasiController::class, 'getCreateForm'])->name('donasi.create');
    Route::post('/donasi/store', [DonasiController::class, 'store'])->name('donasi.store');
    Route::get('/donasi/edit/{donasi}', [DonasiController::class, 'edit'])->name('donasi.edit');
    Route::post('/donasi/update/{donasi}', [DonasiController::class, 'update'])->name('donasi.update');
    Route::delete('/donasi/delete/{donasi}', [DonasiController::class, 'delete'])->name('donasi.delete');


});

Route::middleware(['auth', EnsureUserHasRole::class . ':donatur'])->group(function () {
    Route::get('/donatur/dashboard', [DonaturDashboardController::class, 'index'])->name('dashboard.donatur');

});



Route::middleware(['auth', EnsureUserHasRole::class . ':user,admin,donatur'])->group(function () {
    // Route detail donasi
    Route::get('/donasi/detail/{donasi}', [DonasiController::class, 'detail'])->name('donasi.detail');

});

Route::middleware(['auth', EnsureUserHasRole::class . ':admin'])->group(function () {

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.admin');

    Route::get('/article/verify', [ArticleController::class, 'verificationPage'])->name('article.verification');
    Route::post('/article/verify/{id}', [ArticleController::class, 'verify'])->name('article.verify');
    Route::delete('/article/{article}', [ArticleController::class, 'destroy'])->name('article.destroy');

    Route::get('/listUser', [AdminDashboardController::class, 'listUser'])->name('user.listUser');
    Route::get('/listUser/filter', [AdminDashboardController::class, 'filter'])->name('users.filter');

        // Route Kategori
    Route::get('/kategori/create', [KategoriDonasiController::class, 'create'])->name('kategori.create');
    Route::post('/kategori/store', [KategoriDonasiController::class, 'store'])->name('kategori.store');
    Route::get('/kategori', [KategoriDonasiController::class, 'indexdonasi'])->name('kategori.index');
    // Edit kategori
    Route::get('/kategori/{id}/edit', [KategoriDonasiController::class, 'edit'])->name('kategori.edit');
    Route::put('/kategori/{id}', [KategoriDonasiController::class, 'update'])->name('kategori.update');

    // Hapus kategori
    Route::delete('/kategori/{id}', [KategoriDonasiController::class, 'destroy'])->name('kategori.destroy');
    
});

Route::middleware(['guest'])->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    // Sign Up
    Route::get('/sign-up', [AuthController::class, 'signUpPage'])->name('sign-up');
    Route::post('/sign-up', [AuthController::class, 'signUp'])->name('sign-up');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// article
Route::get('/article', [ArticleController::class, 'index'])->name('article.index');
Route::get('/article/create', [ArticleController::class, 'create'])->name('article.create');
Route::post('/article/store', [ArticleController::class, 'store'])->name('article.store');
Route::get('/articles/{id}', [ArticleController::class, 'show'])->name('article.show');
Route::get('/article/{article}/edit', [ArticleController::class, 'edit'])->name('article.edit');
Route::put('/article/{article}', [ArticleController::class, 'update'])->name('article.update');
Route::get('/article/usermanage', [ArticleController::class, 'userManage'])->name('article.usermanage');



//rating
Route::get('/app-rating', [AppRatingController::class, 'index'])->name('app_rating.index');
Route::get('/app-rating/create', [AppRatingController::class, 'create'])->name('app_rating.create');
Route::post('/app-rating', [AppRatingController::class, 'store'])->name('app_rating.store');
Route::delete('/app-rating/{id}', [AppRatingController::class, 'destroy'])->name('app_rating.destroy');
Route::post('/app-rating', [AppRatingController::class, 'store'])->name('app_rating.store');

//Edit Profile
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'backFromProfile'])->name('profile.back');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

});

Route::get('/sr', [SRDashboardController::class, 'index'])->name('sr.dashboard');

// =========================== ROUTE MODULES - FATIH =========================== //
// Penanggung Jawab : Fatih
// Deskripsi        : Modul routing terpisah untuk fitur klaim makanan dan notifikasi
//                    dalam aplikasi. 
//                    - Fitur Klaim: Menangani proses klaim makanan oleh guest dan user, 
//                      termasuk form, penyimpanan klaim, dan struk PDF.
//                    - Fitur Notifikasi: Menangani pengiriman dan manajemen notifikasi 
//                      kepada pengguna terkait status klaim dan update donasi.
// Lokasi           : routes/web.php (terstruktur modular)
// ============================================================================= //
require __DIR__ . '/modules/claim.php';
require __DIR__ . '/modules/notification.php';