<?php

namespace App\Services;

use App\Models\Prestamo;
use DomainException;

class PrestamoService
{
    public function validarCambioEstado(Prestamo $prestamo, string $nuevoEstado): void 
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
    }
}