<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CaesarController;
use App\Http\Controllers\HillCipherController;

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// ─── Auth Routes ───────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Protected Routes ───────────────────────────────────────────
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Caesar Cipher
    Route::get('/caesar',          [CaesarController::class, 'index'])->name('caesar.index');
    Route::post('/caesar/proses',  [CaesarController::class, 'proses'])->name('caesar.proses');

    // Hill Cipher
    Route::get('/hill',            [HillCipherController::class, 'index'])->name('hill.index');
    Route::post('/hill/proses',    [HillCipherController::class, 'proses'])->name('hill.proses');
});
