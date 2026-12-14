<?php

namespace App\Services;

use App\Models\Prestamo;
use DomainException;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class PrestamoService
{
    public function validarCambioEstado(Prestamo $prestamo, string $nuevoEstado, int $actorId): void 
    {
        $transiciones = [
            'solicitado' => ['aprobado', 'cancelado'],
            'aprobado' => ['entregado', 'cancelado'],
            'entregado' => ['devuelto'],
            'devuelto' => [],
            'cancelado' => [],
        ];

        $estadosPermitidos = $transiciones[$prestamo->estado] ?? [];

        if (!in_array($nuevoEstado, $estadosPermitidos, true))
            {
                throw new DomainException('El cambio de estado no está permitido.');
                
            }
        if ($nuevoEstado === 'aprobado' && (int) $prestamo->operador_id === $actorId) {
            throw new DomainException('Quien registra el préstamo no puede aprobarlo.');
        }
    }
    public function existeTraslape(
        array $equipoIds,
        CarbonInterface $inicio,
        CarbonInterface $fin,
        ?int $prestamoExcluido = null
    ): bool {
        $consulta = DB::table('prestamo_detalle')
            ->join('prestamos', 'prestamos.id', '=', 'prestamo_detalle.prestamo_id')
            ->whereIn('prestamo_detalle.equipo_id', $equipoIds)
            ->whereIn('prestamos.estado', ['solicitado', 'aprobado', 'entregado'])
            ->where('prestamos.fecha_inicio', '<', $fin->toDateTimeString())
            ->where('prestamos.fecha_fin', '>', $inicio->toDateTimeString());

        if ($prestamoExcluido !== null) {
            $consulta->where('prestamos.id', '<>', $prestamoExcluido);
        }

        return $consulta->lockForUpdate()->first(['prestamos.id']) !== null;
    }
    private function bloquearEquiposPrestables(array $equipoIds): Collection
    {
        if ($equipoIds === []) {
            throw new DomainException('Seleccioná al menos un equipo.');
        }

        $equipos = DB::table('equipos')
            ->join('categorias', 'categorias.id', '=', 'equipos.categoria_id')
            ->whereIn('equipos.id', $equipoIds)
            ->where('equipos.estado', 'disponible')
            ->whereNull('equipos.eliminado_en')
            ->whereNull('categorias.eliminado_en')
            ->orderBy('equipos.id')
            ->lockForUpdate()
            ->get(['equipos.id', 'categorias.dias_max_prestamo']);

        if ($equipos->count() !== count($equipoIds)) {
            throw new DomainException('Uno de los equipos seleccionados no se puede prestar.');
        }

        return $equipos;
    }
    private function validarDuracionPorCategoria(
        Collection $equipos,
        CarbonInterface $inicio,
        CarbonInterface $fin
    ): void {
        $duracionEnSegundos = $fin->getTimestamp() - $inicio->getTimestamp();

        foreach ($equipos as $equipo) {
            $maximoEnSegundos = (int) $equipo->dias_max_prestamo * 86400;

            if ($duracionEnSegundos > $maximoEnSegundos) {
                throw new DomainException('La duración supera el límite de una categoría.');
            }
        }
    }
}