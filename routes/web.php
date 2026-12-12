<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrestamoController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/prestamos/crear', [PrestamoController::class, 'create'])
    ->middleware('auth')
    ->name('prestamos.create');
