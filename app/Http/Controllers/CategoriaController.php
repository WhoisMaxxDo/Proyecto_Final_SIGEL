<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuardarCategoriaRequest;
use App\Http\Requests\ListarCategoriasRequest;
use App\Http\Requests\PreferenciaPaginacionRequest;
use App\Services\CategoriaService;
use App\Support\PreferenciaPaginacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    private const COOKIE_POR_PAGINA = 'sigel_categorias_por_pagina';

    public function __construct(private CategoriaService $categoriaService)
    {
    }

    public function index(ListarCategoriasRequest $request): View
    {
        $porPagina = PreferenciaPaginacion::leer($request, self::COOKIE_POR_PAGINA);

        $categorias = $this->categoriaService->listar(
            $request->busqueda(),
            $porPagina,
            $request->pagina(),
        );

        return view('categorias.index', [
            'categorias' => $categorias,
            'busqueda' => $request->busqueda(),
            'porPagina' => $porPagina,
            'opcionesPorPagina' => PreferenciaPaginacion::OPCIONES,
        ]);
    }

    public function guardarPreferencia(PreferenciaPaginacionRequest $request): RedirectResponse
    {
        return redirect()
            ->route('categorias.index')
            ->withCookie(PreferenciaPaginacion::crearCookie(self::COOKIE_POR_PAGINA, $request->cantidad()));
    }

    public function create(): View
    {
        return view('categorias.crear');
    }

    public function store(GuardarCategoriaRequest $request): RedirectResponse
    {
        $this->categoriaService->crear($request->validated());

        return redirect()
            ->route('categorias.index')
            ->with('mensaje', 'Categoria guardada correctamente.');
    }

    public function edit(int $categoria): View
    {
        return view('categorias.editar', [
            'categoria' => $this->categoriaService->buscar($categoria),
        ]);
    }

    public function update(GuardarCategoriaRequest $request, int $categoria): RedirectResponse
    {
        $registro = $this->categoriaService->buscar($categoria);

        $this->categoriaService->actualizar($registro, $request->validated());

        return redirect()
            ->route('categorias.index')
            ->with('mensaje', 'Categoria guardada correctamente.');
    }

    public function destroy(int $categoria): RedirectResponse
    {
        $this->categoriaService->eliminar($categoria);

        return redirect()
            ->route('categorias.index')
            ->with('mensaje', 'Categoria eliminada correctamente.');
    }
}
