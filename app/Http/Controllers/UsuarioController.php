<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActualizarUsuarioRequest;
use App\Http\Requests\GuardarUsuarioRequest;
use App\Http\Requests\ListarUsuariosRequest;
use App\Http\Requests\PreferenciaPaginacionRequest;
use App\Models\Rol;
use App\Services\UsuarioService;
use App\Support\PreferenciaPaginacion;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    private const COOKIE_POR_PAGINA = 'sigel_usuarios_por_pagina';

    public function __construct(private UsuarioService $usuarioService)
    {
    }

    public function index(ListarUsuariosRequest $request): View
    {
        $porPagina = PreferenciaPaginacion::leer($request, self::COOKIE_POR_PAGINA);

        $usuarios = $this->usuarioService->listar(
            $request->busqueda(),
            $porPagina,
            $request->pagina(),
        );

        return view('usuarios.index', [
            'usuarios' => $usuarios,
            'busqueda' => $request->busqueda(),
            'porPagina' => $porPagina,
            'opcionesPorPagina' => PreferenciaPaginacion::OPCIONES,
        ]);
    }

    public function guardarPreferencia(PreferenciaPaginacionRequest $request): RedirectResponse
    {
        return redirect()
            ->route('usuarios.index')
            ->withCookie(PreferenciaPaginacion::crearCookie(self::COOKIE_POR_PAGINA, $request->cantidad()));
    }

    public function create(): View
    {
        return view('usuarios.crear', [
            'roles' => Rol::orderBy('id')->get(),
        ]);
    }

    public function store(GuardarUsuarioRequest $request): RedirectResponse
    {
        $usuario = $this->usuarioService->crear($request->validated());

        return redirect()
            ->route('usuarios.index')
            ->with('mensaje', 'Se creo el usuario '.$usuario->name.'.');
    }

    public function edit(int $usuario): View
    {
        return view('usuarios.editar', [
            'usuario' => $this->usuarioService->buscar($usuario),
            'roles' => Rol::orderBy('id')->get(),
        ]);
    }

    public function update(ActualizarUsuarioRequest $request, int $usuario): RedirectResponse
    {
        $registro = $this->usuarioService->buscar($usuario);

        try {
            $registro = $this->usuarioService->actualizar(
                $registro,
                $request->validated(),
                (int) $request->user()->id,
            );
        } catch (DomainException $error) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['general' => $error->getMessage()]);
        }

        return redirect()
            ->route('usuarios.index')
            ->with('mensaje', 'Se actualizo el usuario '.$registro->name.'.');
    }

    public function destroy(Request $request, int $usuario): RedirectResponse
    {
        try {
            $this->usuarioService->eliminar($usuario, (int) $request->user()->id);
        } catch (DomainException $error) {
            return redirect()
                ->route('usuarios.index')
                ->withErrors(['general' => $error->getMessage()]);
        }

        return redirect()
            ->route('usuarios.index')
            ->with('mensaje', 'Usuario eliminado correctamente.');
    }
}
