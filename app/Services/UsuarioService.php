<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UsuarioService
{
    public function listar(string $busqueda, int $porPagina, int $pagina): LengthAwarePaginator
    {
        $consulta = User::query()
            ->with('rol')
            ->whereNull('eliminado_en')
            ->when($busqueda !== '', function ($consulta) use ($busqueda) {
                $consulta->where(function ($condicion) use ($busqueda) {
                    $condicion->where('name', 'like', '%'.$busqueda.'%')
                        ->orWhere('email', 'like', '%'.$busqueda.'%');
                });
            })
            ->orderByDesc('id');

        $resultado = (clone $consulta)->paginate($porPagina, ['*'], 'pagina', $pagina);

        if ($pagina > $resultado->lastPage()) {
            $resultado = $consulta->paginate($porPagina, ['*'], 'pagina', $resultado->lastPage());
        }

        return $resultado->withQueryString();
    }
}
