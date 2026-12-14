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
use Illuminate\Http\Request;
use App\Services\InventarioPrestamos;

class PrestamoController extends Controller
{

    public function index(Request $request, PrestamoService $servicio): View
    {
        $prestamos = Prestamo::query()
            ->with('usuario:id,name')
            ->orderByDesc('id')
            ->simplePaginate(10);

        $cancelables = [];
        $aprobables = [];
        $entregables = [];
        $devolvibles = [];

        foreach ($prestamos as $prestamo) {
            $cancelables[$prestamo->id] = $servicio->permiteTransicion($prestamo, 'cancelado');
            $aprobables[$prestamo->id] = $servicio->puedeAprobar(
                $prestamo,
                (int) $request->user()->id
            );
            $entregables[$prestamo->id] = $servicio->permiteTransicion($prestamo, 'entregado');
            $devolvibles[$prestamo->id] = $servicio->permiteTransicion($prestamo, 'devuelto');
        }

        return view('prestamos.index', [
            'prestamos' => $prestamos,
            'cancelables' => $cancelables,
            'aprobables' => $aprobables,
            'entregables' => $entregables,
            'devolvibles' => $devolvibles,
        ]);
    }
    public function create(): View
    {
        $usuarios = User::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('prestamos.crear', [
            'usuarios' => $usuarios,
            'equipos' => InventarioPrestamos::listar(),
        ]);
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
            ->route('prestamos.index')
            ->with('mensaje', 'Se registrp el prestamo #' . $prestamo->id . '.');
        
    }
    public function cancelar(Request $request, int $prestamo, PrestamoService $servicio): RedirectResponse
    {
        try {
            $servicio->cancelar($prestamo, (int) $request->user()->id);
        } catch (DomainException $error) {
            return redirect()->route('prestamos.index')
                ->withErrors(['prestamo' => $error->getMessage()]);
        }

        return redirect()->route('prestamos.index')
            ->with('mensaje', 'Se cancelo el prestamo.');
    }
    public function aprobar(Request $request, int $prestamo, PrestamoService $servicio): RedirectResponse
    {
        try {
            $servicio->aprobar($prestamo, (int) $request->user()->id);
        } catch (DomainException $error) {
            return redirect()->route('prestamos.index')
                ->withErrors(['prestamo' => $error->getMessage()]);
        }

        return redirect()->route('prestamos.index')
            ->with('mensaje', 'Se aprobo el prestamo.');
    }
    public function entregar(Request $request, int $prestamo, PrestamoService $servicio): RedirectResponse
    {
        try {
            $servicio->entregar($prestamo, (int) $request->user()->id);
        } catch (DomainException $error) {
            return redirect()->route('prestamos.index')
                ->withErrors(['prestamo' => $error->getMessage()]);
        }

        return redirect()->route('prestamos.index')
            ->with('mensaje', 'Se entrego el prestamo.');
    }
    public function devolver(Request $request, int $prestamo, PrestamoService $servicio): RedirectResponse
    {
        try {
            $servicio->devolver($prestamo, (int) $request->user()->id);
        } catch (DomainException $error) {
            return redirect()->route('prestamos.index')
                ->withErrors(['prestamo' => $error->getMessage()]);
        }

        return redirect()->route('prestamos.index')
            ->with('mensaje', 'Se registro la devolucion de los equipos.');
    }
}