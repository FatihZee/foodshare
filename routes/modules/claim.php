<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClaimController;
use App\Http\Middleware\EnsureUserHasRole;

Route::get('/claims/create', [ClaimController::class, 'create'])->name('claims.create');
Route::post('/claims', [ClaimController::class, 'store'])->name('claims.store');

Route::middleware(['auth'])->group(function () {
    Route::get('/claims', [ClaimController::class, 'index'])->name('claims.index');
    Route::get('/claims/{claim}', [ClaimController::class, 'show'])->name('claims.show');
});

Route::middleware(['auth', EnsureUserHasRole::class . ':admin,donatur'])->group(function () {
    Route::get('/claims/{claim}/edit', [ClaimController::class, 'edit'])->name('claims.edit');
    Route::put('/claims/{claim}', [ClaimController::class, 'update'])->name('claims.update');
    Route::delete('/claims/{claim}', [ClaimController::class, 'destroy'])->name('claims.destroy');
    Route::post('/claims/{claim}/approve', [ClaimController::class, 'approve'])->name('claims.approve');
    Route::post('/claims/{claim}/reject', [ClaimController::class, 'reject'])->name('claims.reject');

    Route::get('/donasi/{donation}/claims', [ClaimController::class, 'donationClaims'])->name('donations.claims');
});

Route::get('/claim/guest/{donation}', [ClaimController::class, 'guestClaimForm'])->name('claims.guest.form');
Route::post('/claim/guest/{donation}', [ClaimController::class, 'guestClaimStore'])->name('claims.guest.store');