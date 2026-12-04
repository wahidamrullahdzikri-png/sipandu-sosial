<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

// ── Halaman Login ─────────────────────────────────────────────
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process')
    ->middleware('guest');

// ── Registrasi Masyarakat ─────────────────────────────────────
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
    ->name('register')
    ->middleware('guest');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.process')
    ->middleware('guest');

// ── Logout ────────────────────────────────────────────────────
Route::post('/logout', [LogoutController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');
