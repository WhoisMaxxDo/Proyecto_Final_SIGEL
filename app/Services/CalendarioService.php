<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

class CalendarioService
{
    public function diasDeSemana(CarbonImmutable $fecha): array
    {
        $lunes = $fecha->startOfWeek(CarbonInterface::MONDAY);
        $dias = [];

        for ($numero = 0; $numero < 7; $numero++) {
            $dias[] = $lunes->addDays($numero);
        }

        return $dias;
    }
    public function reservaOcupaDia(
        CarbonInterface $inicioReserva,
        CarbonInterface $finReserva,
        CarbonImmutable $dia
    ): bool {
        $inicioDia = $dia->startOfDay();
        $finDia = $inicioDia->addDay();

        return $inicioReserva->lt($finDia) && $finReserva->gt($inicioDia);
    }
}