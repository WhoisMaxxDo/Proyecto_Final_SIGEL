<?php

namespace App\Http\Controllers;

use App\Services\CalendarioService;
use Carbon\CarbonImmutable;
use Illuminate\View\View;
use App\Http\Requests\VerCalendarioRequest;

class CalendarioController extends Controller
{
    public function index(VerCalendarioRequest $request, CalendarioService $calendarioService): View
        {
            $datos = $request->validated();

            if (isset($datos['semana'])) {
                $fecha = CarbonImmutable::parse($datos['semana'], 'America/Costa_Rica');
            } else {
                $fecha = CarbonImmutable::today('America/Costa_Rica');
            }
            $dias = $calendarioService->diasDeSemana($fecha);
            $buscar = $datos['buscar'] ?? null;
            $filas = $calendarioService->filasDeSemana($dias, $buscar);
            $lunes = $dias[0];

            return view('calendario.index', [
                'dias' => $dias,
                'filas' => $filas,
                'buscar' => $buscar,
                'semanaAnterior' => $lunes->subWeek()->toDateString(),
                'semanaSiguiente' => $lunes->addWeek()->toDateString(),
            ]);
        }
}
