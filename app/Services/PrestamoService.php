<?php

namespace App\Services;

use App\Models\Prestamo;
use DomainException;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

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
}