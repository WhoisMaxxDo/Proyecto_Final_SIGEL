<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class InventarioPrestamos
{
    public static function listar(?string $buscar = null): Collection
    {
        $consulta = DB::table('equipos')
            ->join('categorias', 'categorias.id', '=', 'equipos.categoria_id')
            ->where('equipos.estado', 'disponible')
            ->whereNull('equipos.eliminado_en')
            ->whereNull('categorias.eliminado_en');

        if ($buscar !== null && $buscar !== '') {
            $consulta->where('equipos.nombre', 'like', '%' . $buscar . '%');
        }

        return $consulta
            ->orderBy('equipos.nombre')
            ->get(['equipos.id', 'equipos.nombre']);
    }
}