<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrestamoController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/prestamos/crear', [PrestamoController::class, 'create'])
    ->middleware('auth')
    ->name('prestamos.create');
Route::post('/prestamos', [PrestamoController::class, 'store'])
    ->middleware('auth')
    ->name('prestamos.store');