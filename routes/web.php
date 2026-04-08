<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AspirasiController;

// Route Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman yang butuh Login
Route::middleware(['auth'])->group(function () {
    Route::get('/', [AspirasiController::class, 'index'])->name('aspirasi.index');
    Route::post('/store', [AspirasiController::class, 'store'])->name('aspirasi.store');
    
    // Khusus Admin (Bisa ditambah middleware custom jika ingin lebih ketat)
    Route::get('/admin', [AspirasiController::class, 'admin'])->name('aspirasi.admin');
    Route::put('/admin/update/{id}', [AspirasiController::class, 'update'])->name('aspirasi.update');
});