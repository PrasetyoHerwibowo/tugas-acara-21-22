<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Acara 21 - Middleware Routes
Route::get('/admin', function () {
    return "Selamat datang!";
})->middleware('admin');

Route::get('/admin-role', function () {
    return "Halaman Admin";
})->middleware('cek.role:admin');

Route::get('/log-test', function () {
    return "Middleware LogRequest berhasil!";
})->middleware('log.request');

require __DIR__.'/auth.php';
