<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CalendarioController;
use App\Http\Controllers\PrestamoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/prestamos/crear', [PrestamoController::class, 'create'])
    ->middleware('auth')
    ->name('prestamos.create');

Route::post('/prestamos', [PrestamoController::class, 'store'])
    ->middleware('auth')
    ->name('prestamos.store');

Route::get('/calendario', [CalendarioController::class, 'index'])
    ->middleware('auth')
    ->name('calendario.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
