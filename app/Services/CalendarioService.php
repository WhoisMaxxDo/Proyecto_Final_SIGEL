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
    public function ocupacionSemanal(array $dias, iterable $reservasActivas): array
    {
        $ocupacion = [];

        foreach ($dias as $dia) {
            $ocupacion[$dia->toDateString()] = false;
        }

        foreach ($reservasActivas as $reserva) {
            foreach ($dias as $dia) {
                if ($this->reservaOcupaDia($reserva['inicio'], $reserva['fin'], $dia)) {
                    $ocupacion[$dia->toDateString()] = true;
                }
            }
        }

        return $ocupacion;
    }
    public function filasPorEquipo(array $dias, iterable $equipos, array $reservasPorEquipo): array
    {
        $filas = [];

        foreach ($equipos as $equipo) {
            $reservas = $reservasPorEquipo[$equipo->id] ?? [];

            $filas[] = [
                'id' => $equipo->id,
                'nombre' => $equipo->nombre,
                'ocupacion' => $this->ocupacionSemanal($dias, $reservas),
            ];
        }

        return $filas;
    }
}