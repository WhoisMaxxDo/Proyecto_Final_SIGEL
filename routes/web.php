<?php

use App\Http\Controllers\CalendarioController;
use App\Http\Controllers\PrestamoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProveedorController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/prestamos', [PrestamoController::class, 'index'])
    ->middleware(['auth', 'can:prestamos.registrar'])
    ->name('prestamos.index');

Route::get('/prestamos/crear', [PrestamoController::class, 'create'])
    ->middleware(['auth', 'can:prestamos.registrar'])
    ->name('prestamos.create');

Route::post('/prestamos', [PrestamoController::class, 'store'])
    ->middleware(['auth', 'can:prestamos.registrar'])
    ->name('prestamos.store');

Route::get('/calendario', [CalendarioController::class, 'index'])
    ->middleware('auth')
    ->name('calendario.index');
Route::post('/prestamos/{prestamo}/cancelar', [PrestamoController::class, 'cancelar'])
    ->whereNumber('prestamo')
    ->middleware(['auth', 'can:prestamos.registrar'])
    ->name('prestamos.cancelar');

Route::post('/prestamos/{prestamo}/aprobar', [PrestamoController::class, 'aprobar'])
    ->whereNumber('prestamo')
    ->middleware(['auth', 'can:prestamos.registrar'])
    ->name('prestamos.aprobar');



Route::post('/prestamos/{prestamo}/entregar', [PrestamoController::class, 'entregar'])
    ->whereNumber('prestamo')
    ->middleware(['auth', 'can:prestamos.registrar'])
    ->name('prestamos.entregar');

Route::post('/prestamos/{prestamo}/devolver', [PrestamoController::class, 'devolver'])
    ->whereNumber('prestamo')
    ->middleware(['auth', 'can:prestamos.registrar'])
    ->name('prestamos.devolver');

Route::get('/proveedores', [ProveedorController::class, 'index'])
    ->middleware(['auth', 'can:administrar'])
    ->name('proveedores.index');



Route::get('/proveedores/crear', [ProveedorController::class, 'create'])
    ->middleware(['auth', 'can:administrar'])
    ->name('proveedores.create');

Route::post('/proveedores', [ProveedorController::class, 'store'])
    ->middleware(['auth', 'can:administrar'])
    ->name('proveedores.store');

Route::get('/proveedores/{proveedor}/editar', [ProveedorController::class,'edit'])
    ->whereNumber('proveedor')
    ->middleware(['auth', 'can:administrar'])
    ->name('proveedores.edit');

Route::put('/proveedores/{proveedor}', [ProveedorController::class, 'update'])
    ->whereNumber('proveedor')
    ->middleware(['auth', 'can:administrar'])
    ->name('proveedores.update');

Route::delete('/proveedores/{proveedor}', [ProveedorController::class, 'destroy'])
    ->whereNumber('proveedor')
    ->middleware(['auth', 'can:administrar'])
    ->name('proveedores.destroy');