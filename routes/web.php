<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// 🔹 Halaman utama bisa diarahkan ke login
Route::get('/', function () {
    return redirect('/login');
});

// 🔹 Route Registrasi
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// 🔹 Route Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// 🔹 Route Logout
Route::get('/logout', [AuthController::class, 'logout']);

// 🔒 Route Dashboard — hanya bisa diakses kalau sudah login
Route::get('/dashboard', [AuthController::class, 'dashboard'])
    ->middleware('auth');
