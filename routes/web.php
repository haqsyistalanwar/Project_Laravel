<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Halaman utama (nampilin form login atau portofolio)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Ini yang penting buat proses loginnya
Route::post('/login-proses', [AuthController::class, 'login'])->name('login.process');

// Buat logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Jalur buat proses logout
Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');