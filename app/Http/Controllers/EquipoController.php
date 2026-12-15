<?php

namespace App\Http\Controllers;

use App\Http\Requests\GuardarEquipoRequest;
use App\Http\Requests\ListarEquiposRequest;
use App\Http\Requests\PreferenciaPaginacionRequest;
use App\Models\Equipo;
use App\Services\EquipoService;
use App\Support\EquiposRecientes;
use App\Support\PreferenciaPaginacion;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class EquipoController extends Controller
{
    private const COOKIE_POR_PAGINA = 'sigel_equipos_por_pagina';

    public function __construct(private EquipoService $equipoService)
    {
    }

    public function index(ListarEquiposRequest $request): View
    {
        $porPagina = PreferenciaPaginacion::leer($request, self::COOKIE_POR_PAGINA);

        $equipos = $this->equipoService->listar(
            $request->busqueda(),
            $porPagina,
            $request->pagina(),
        );

        return view('equipos.index', [
            'equipos' => $equipos,
            'recientes' => EquiposRecientes::consultar($request),
            'busqueda' => $request->busqueda(),
            'porPagina' => $porPagina,
            'opcionesPorPagina' => PreferenciaPaginacion::OPCIONES,
        ]);
    }

    public function guardarPreferencia(PreferenciaPaginacionRequest $request): RedirectResponse
    {
        return redirect()
            ->route('equipos.index')
            ->withCookie(PreferenciaPaginacion::crearCookie(self::COOKIE_POR_PAGINA, $request->cantidad()));
    }

    public function show(Request $request, int $equipo): Response
    {
        $registro = $this->equipoService->buscar($equipo);

        return response()
            ->view('equipos.show', [
                'equipo' => $registro,
                'imagenes' => $registro->imagenes()->orderBy('id')->get(),
            ])
            ->withCookie(EquiposRecientes::registrar($request, $registro->id));
    }

    public function create(): View
    {
        return view('equipos.crear', [
            'categorias' => $this->equipoService->categoriasDisponibles(),
            'estados' => Equipo::ESTADOS,
        ]);
    }

    public function store(GuardarEquipoRequest $request): RedirectResponse
    {
        try {
            $this->equipoService->crear($request->validated());
        } catch (DomainException $error) {
            return back()
                ->withInput()
                ->withErrors(['general' => $error->getMessage()]);
        }

        return redirect()
            ->route('equipos.index')
            ->with('mensaje', 'Equipo guardado correctamente.');
    }

    public function edit(int $equipo): View
    {
        return view('equipos.editar', [
            'equipo' => $this->equipoService->buscar($equipo),
            'categorias' => $this->equipoService->categoriasDisponibles(),
            'estados' => Equipo::ESTADOS,
        ]);
    }

    public function update(GuardarEquipoRequest $request, int $equipo): RedirectResponse
    {
        try {
            $this->equipoService->actualizar($equipo, $request->validated());
        } catch (DomainException $error) {
            return back()
                ->withInput()
                ->withErrors(['general' => $error->getMessage()]);
        }

        return redirect()
            ->route('equipos.index')
            ->with('mensaje', 'Equipo guardado correctamente.');
    }

    public function destroy(Request $request, int $equipo): RedirectResponse
    {
        $datos = $request->validate(
            ['version' => ['required', 'integer', 'min:0']],
            [
                'version.required' => 'Los identificadores no son validos.',
                'version.integer' => 'Los identificadores no son validos.',
                'version.min' => 'Los identificadores no son validos.',
            ],
        );

        try {
            $this->equipoService->eliminar($equipo, (int) $datos['version']);
        } catch (DomainException $error) {
            return redirect()
                ->route('equipos.index')
                ->withErrors(['general' => $error->getMessage()]);
        }

        return redirect()
            ->route('equipos.index')
            ->with('mensaje', 'Equipo eliminado correctamente.');
    }
}
