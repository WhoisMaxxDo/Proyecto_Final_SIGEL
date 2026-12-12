<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalendarioController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/calendario', [CalendarioController::class, 'index'])
    ->middleware('auth')
    ->name('calendario.index');
