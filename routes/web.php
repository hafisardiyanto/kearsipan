<?php

// routes/web.php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\IncomingLetterController; // Pastikan menggunakan IncomingLetterController
use App\Http\Controllers\LetterController; // Jika perlu




// route register 
Route::get('/register', [RegisterController::class, 'index'])->name('register');
// Menyimpan data registrasi
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
// route login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});


// rute controller incominglettercontroller
Route::get('/letters/index', [IncomingLetterController::class, 'index'])->name('letters.index');
Route::get('/letters/edit{id}', [IncomingLetterController::class, 'edit'])->name('letters.edit');
Route::get('/letters/create', [IncomingLetterController::class, 'create'])->name('letters.create');
Route::delete('letters/{id}', [IncomingLetterController::class, 'destroy'])->name('letters.destroy');
Route::post('/letters', [IncomingLetterController::class, 'store'])->name('letters.store');

// rute approval 
Route::post('/letters/{id}/approve', [LetterController::class, 'approve'])->name('letters.approve');
Route::post('/letters/{id}/reject', [LetterController::class, 'reject'])->name('letters.reject');
