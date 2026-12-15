<?php

namespace App\Http\Controllers;

use App\Http\Requests\ListarUsuariosRequest;
use App\Http\Requests\PreferenciaPaginacionRequest;
use App\Services\UsuarioService;
use App\Support\PreferenciaPaginacion;
use Illuminate\Http\RedirectResponse;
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
}
