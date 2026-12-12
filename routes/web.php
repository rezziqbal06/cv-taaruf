<?php

use App\Http\Controllers\Admin\AdminAccountController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminInquiryController;
use App\Http\Controllers\Admin\AdminPhotoController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\PublicCvController;
use App\Http\Controllers\PublicPhotoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicCvController::class, 'show'])->name('cv.show');
Route::get('/foto-profil/{photo}', [PublicPhotoController::class, 'show'])->name('cv.photo.show');
Route::post('/taaruf-request', [PublicCvController::class, 'storeInquiry'])
    ->middleware('throttle:taaruf-inquiry')
    ->name('cv.inquiry.store');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])
            ->middleware('throttle:admin-login')
            ->name('login.submit');
    });

    Route::middleware('auth')->group(function (): void {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/profil', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [AdminProfileController::class, 'update'])->name('profile.update');

        Route::get('/foto', [AdminPhotoController::class, 'index'])->name('photos.index');
        Route::post('/foto', [AdminPhotoController::class, 'store'])->name('photos.store');
        Route::patch('/foto/privasi', [AdminPhotoController::class, 'updateVisibility'])->name('photos.visibility');
        Route::patch('/foto/{photo}', [AdminPhotoController::class, 'update'])->name('photos.update');
        Route::patch('/foto/{photo}/utama', [AdminPhotoController::class, 'setPrimary'])->name('photos.primary');
        Route::patch('/foto/{photo}/tampil', [AdminPhotoController::class, 'toggleVisibility'])->name('photos.toggle');
        Route::delete('/foto/{photo}', [AdminPhotoController::class, 'destroy'])->name('photos.destroy');

        Route::get('/pengajuan', [AdminInquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/pengajuan/{inquiry}', [AdminInquiryController::class, 'show'])->name('inquiries.show');
        Route::patch('/pengajuan/{inquiry}', [AdminInquiryController::class, 'update'])->name('inquiries.update');
        Route::delete('/pengajuan/{inquiry}', [AdminInquiryController::class, 'destroy'])->name('inquiries.destroy');

        Route::get('/akun', [AdminAccountController::class, 'edit'])->name('account.edit');
        Route::put('/akun', [AdminAccountController::class, 'update'])->name('account.update');
    });
});
