<?php

namespace App\Http\Controllers;

use App\Services\CalendarioService;
use Carbon\CarbonImmutable;
use Illuminate\View\View;

class CalendarioController extends Controller
{
    public function index(CalendarioService $calendarioService): View
    {
        $hoy = CarbonImmutable::today('america/Costa_Rica');
        $dias = $calendarioService->diasDeSemana($hoy);

        return view('calendario.index', ['dias' => $dias]);
    }
}
