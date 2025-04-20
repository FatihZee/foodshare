<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClaimController;
use App\Http\Middleware\EnsureUserHasRole;

Route::prefix('claims')->middleware(['auth', EnsureUserHasRole::class . ':'])->group(function () {
    Route::get('/', [ClaimController::class, 'index'])->name('claims.index');
    Route::get('/create', [ClaimController::class, 'create'])->name('claims.create');
    Route::post('/', [ClaimController::class, 'store'])->name('claims.store');
    Route::get('/{claim}', [ClaimController::class, 'show'])->name('claims.show');
    Route::get('/{claim}/edit', [ClaimController::class, 'edit'])->name('claims.edit');
    Route::put('/{claim}', [ClaimController::class, 'update'])->name('claims.update');
    Route::delete('/{claim}', [ClaimController::class, 'destroy'])->name('claims.destroy');
    Route::post('/{claim}/approve', [ClaimController::class, 'approve'])->name('claims.approve');
    Route::post('/{claim}/reject', [ClaimController::class, 'reject'])->name('claims.reject');
});

Route::get('/donasi/{donation}/claims', [ClaimController::class, 'donationClaims'])->name('donations.claims');