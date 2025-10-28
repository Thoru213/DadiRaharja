<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PertanianController;
use App\Http\Controllers\Admin\PariwisataController;
use App\Http\Controllers\Admin\UMKMController;

// Login admin
Route::get('/admin/login', [AuthController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');

// Dashboard (hanya admin)
Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');
    
    // CRUD Resources
    Route::resource('admin/pertanian', PertanianController::class)->names('admin.pertanian');
    Route::resource('admin/pariwisata', PariwisataController::class)->names('admin.pariwisata');
    Route::resource('admin/umkm', UMKMController::class)->names('admin.umkm');
});
