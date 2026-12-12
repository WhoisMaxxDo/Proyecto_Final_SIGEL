<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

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
    public function equiposPrestables(): Collection
    {
        return DB::table('equipos')
            ->join('categorias', 'categorias.id', '=', 'equipos.categoria_id')
            ->where('equipos.estado', 'disponible')
            ->whereNull('equipos.eliminado_en')
            ->whereNull('categorias.eliminado_en')
            ->orderBy('equipos.nombre')
            ->get(['equipos.id', 'equipos.nombre']);
    }
}