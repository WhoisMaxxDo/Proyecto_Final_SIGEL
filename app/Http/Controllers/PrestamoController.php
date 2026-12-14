<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Http\Requests\RegistrarPrestamoRequest;
use Illuminate\Http\RedirectResponse;
use App\Services\PrestamoService;
use Carbon\CarbonImmutable;
use DomainException;
use App\Models\User;
use App\Models\Prestamo;

class PrestamoController extends Controller
{

    public function index(): View
    {
        $prestamos = Prestamo::query()
            ->with('usuario:id,name')
            ->orderByDesc('id')
            ->simplePaginate(10);

        return view('prestamos.index', ['prestamos' => $prestamos]);
    }
    public function create(): View
    {
        $usuarios = User::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('prestamos.crear', ['usuarios' => $usuarios]);
    }

    public function store(
        RegistrarPrestamoRequest $request,
        PrestamoService $prestamos
    ): RedirectResponse {
        $datos = $request->validated();

        try {
            $prestamo = $prestamos->registrar(
                (int) $datos['usuario_id'],
                (int) $request->user()->id,
                $datos['equipo_ids'],
                CarbonImmutable::parse($datos['fecha_inicio'], 'America/Costa_Rica'),
                CarbonImmutable::parse($datos['fecha_fin'], 'America/Costa_Rica'),
            );
        } catch (DomainException $error) {
            return redirect()
                ->route('prestamos.create')
                ->withInput($datos)
                ->withErrors(['prestamo' => $error->getMessage()]);
        }

        return redirect()
            ->route('prestamos.create')
            ->with('mensaje', 'Se registró el préstamo #' . $prestamo->id . '.');
    }
}