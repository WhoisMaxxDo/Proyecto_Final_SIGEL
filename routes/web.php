<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CalendarioController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\EquipoImagenController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProveedorController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('panel')
        : redirect()->route('login');
});

Route::get('/panel', [PanelController::class, 'index'])
    ->middleware('auth')
    ->name('panel');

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

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/usuarios', [UsuarioController::class, 'index'])
    ->middleware(['auth', 'can:administrar'])
    ->name('usuarios.index');

Route::get('/usuarios/crear', [UsuarioController::class, 'create'])
    ->middleware(['auth', 'can:administrar'])
    ->name('usuarios.create');

Route::post('/usuarios', [UsuarioController::class, 'store'])
    ->middleware(['auth', 'can:administrar'])
    ->name('usuarios.store');

Route::get('/usuarios/{usuario}/editar', [UsuarioController::class, 'edit'])
    ->whereNumber('usuario')
    ->middleware(['auth', 'can:administrar'])
    ->name('usuarios.edit');

Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update'])
    ->whereNumber('usuario')
    ->middleware(['auth', 'can:administrar'])
    ->name('usuarios.update');

Route::delete('/usuarios/{usuario}', [UsuarioController::class, 'destroy'])
    ->whereNumber('usuario')
    ->middleware(['auth', 'can:administrar'])
    ->name('usuarios.destroy');

Route::post('/usuarios/preferencia', [UsuarioController::class, 'guardarPreferencia'])
    ->middleware(['auth', 'can:administrar'])
    ->name('usuarios.preferencia');

Route::get('/categorias', [CategoriaController::class, 'index'])
    ->middleware(['auth', 'can:administrar'])
    ->name('categorias.index');

Route::post('/categorias/preferencia', [CategoriaController::class, 'guardarPreferencia'])
    ->middleware(['auth', 'can:administrar'])
    ->name('categorias.preferencia');

Route::get('/categorias/crear', [CategoriaController::class, 'create'])
    ->middleware(['auth', 'can:administrar'])
    ->name('categorias.create');

Route::post('/categorias', [CategoriaController::class, 'store'])
    ->middleware(['auth', 'can:administrar'])
    ->name('categorias.store');

Route::get('/categorias/{categoria}/editar', [CategoriaController::class, 'edit'])
    ->whereNumber('categoria')
    ->middleware(['auth', 'can:administrar'])
    ->name('categorias.edit');

Route::put('/categorias/{categoria}', [CategoriaController::class, 'update'])
    ->whereNumber('categoria')
    ->middleware(['auth', 'can:administrar'])
    ->name('categorias.update');

Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy'])
    ->whereNumber('categoria')
    ->middleware(['auth', 'can:administrar'])
    ->name('categorias.destroy');

Route::get('/equipos', [EquipoController::class, 'index'])
    ->middleware(['auth', 'can:equipos.consultar'])
    ->name('equipos.index');

Route::post('/equipos/preferencia', [EquipoController::class, 'guardarPreferencia'])
    ->middleware(['auth', 'can:equipos.consultar'])
    ->name('equipos.preferencia');

Route::get('/equipos/crear', [EquipoController::class, 'create'])
    ->middleware(['auth', 'can:administrar'])
    ->name('equipos.create');

Route::post('/equipos', [EquipoController::class, 'store'])
    ->middleware(['auth', 'can:administrar'])
    ->name('equipos.store');

Route::get('/equipos/{equipo}', [EquipoController::class, 'show'])
    ->whereNumber('equipo')
    ->middleware(['auth', 'can:equipos.consultar'])
    ->name('equipos.show');

Route::get('/equipos/{equipo}/editar', [EquipoController::class, 'edit'])
    ->whereNumber('equipo')
    ->middleware(['auth', 'can:administrar'])
    ->name('equipos.edit');

Route::put('/equipos/{equipo}', [EquipoController::class, 'update'])
    ->whereNumber('equipo')
    ->middleware(['auth', 'can:administrar'])
    ->name('equipos.update');

Route::delete('/equipos/{equipo}', [EquipoController::class, 'destroy'])
    ->whereNumber('equipo')
    ->middleware(['auth', 'can:administrar'])
    ->name('equipos.destroy');

Route::post('/equipos/{equipo}/imagenes', [EquipoImagenController::class, 'store'])
    ->whereNumber('equipo')
    ->middleware(['auth', 'can:administrar'])
    ->name('equipos.imagenes.store');

Route::get('/imagenes/{imagen}', [EquipoImagenController::class, 'show'])
    ->whereNumber('imagen')
    ->middleware(['auth', 'can:equipos.consultar'])
    ->name('imagenes.show');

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

Route::get('/reportes', [ReporteController::class, 'index'])
    ->middleware(['auth', 'can:administrar'])
    ->name('reportes.index');

Route::get('/reportes/mas-prestados', [ReporteController::class, 'prestados'])
    ->middleware(['auth', 'can:administrar'])
    ->name('reportes.prestados');

Route::get('/reportes/mas-prestados/csv', [ReporteController::class, 'prestadosCsv'])
    ->middleware(['auth', 'can:administrar'])
    ->name('reportes.prestados.csv');

Route::get('/reportes/mas-solicitados', [ReporteController::class, 'solicitados'])
    ->middleware(['auth', 'can:administrar'])
    ->name('reportes.solicitados');

Route::get('/reportes/mas-solicitados/csv', [ReporteController::class, 'solicitadosCsv'])
    ->middleware(['auth', 'can:administrar'])
    ->name('reportes.solicitados.csv');

Route::get('/reportes/reservados-por-usuario', [ReporteController::class, 'reservados'])
    ->middleware(['auth', 'can:administrar'])
    ->name('reportes.reservados');

Route::get('/reportes/reservados-por-usuario/csv', [ReporteController::class, 'reservadosCsv'])
    ->middleware(['auth', 'can:administrar'])
    ->name('reportes.reservados.csv');
