<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ShippingController;
use Illuminate\Support\Facades\Route;

// 1. Halaman Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [LoginController::class, 'authenticate']);
});

// 2. Halaman Terproteksi (Sudah Login)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // CRUD Obat (Inventory)
    Route::resource('obat', ObatController::class);

    // CRUD Shipping (Pengiriman)
    Route::resource('shipping', ShippingController::class);
    
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // Profile Management
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');

        //inventory list
        Route::get('/inventory', [ObatController::class,'inventory'])->name('inventory');
    });
});