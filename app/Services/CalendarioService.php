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
    public function reservasActivasDeSemana(array $dias, array $equipoIds): Collection
    {
        $inicioSemana = $dias[0]->startOfDay();
        $finSemana = $inicioSemana->addWeek();

        return DB::table('prestamo_detalle')
            ->join('prestamos', 'prestamos.id', '=', 'prestamo_detalle.prestamo_id')
            ->whereIn('prestamo_detalle.equipo_id', $equipoIds)
            ->whereIn('prestamos.estado', ['solicitado', 'aprobado', 'entregado'])
            ->where('prestamos.fecha_inicio', '<', $finSemana->toDateTimeString())
            ->where('prestamos.fecha_fin', '>', $inicioSemana->toDateTimeString())
            ->get([
                'prestamo_detalle.equipo_id',
                'prestamos.fecha_inicio',
                'prestamos.fecha_fin',
            ]);
    }
    public function agruparReservasPorEquipo(iterable $reservas): array
    {
        $reservasPorEquipo = [];

        foreach ($reservas as $reserva) {
            $reservasPorEquipo[$reserva->equipo_id][] = [
                'inicio' => CarbonImmutable::parse($reserva->fecha_inicio, 'America/Costa_Rica'),
                'fin' => CarbonImmutable::parse($reserva->fecha_fin, 'America/Costa_Rica'),
            ];
        }

        return $reservasPorEquipo;
    }
    public function filasDeSemana(array $dias): array
    {
        $equipos = $this->equiposPrestables();

        if ($equipos->isEmpty()) {
            return [];
        }

        $equipoIds = $equipos->pluck('id')->all();
        $reservas = $this->reservasActivasDeSemana($dias, $equipoIds);
        $reservasPorEquipo = $this->agruparReservasPorEquipo($reservas);

        return $this->filasPorEquipo($dias, $equipos, $reservasPorEquipo);
    }
}