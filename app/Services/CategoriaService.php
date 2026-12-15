<?php

namespace App\Services;

use App\Models\Categoria;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class CategoriaService
{
    public function listar(string $busqueda, int $porPagina, int $pagina): LengthAwarePaginator
    {
        $consulta = Categoria::query()
            ->whereNull('eliminado_en')
            ->when($busqueda !== '', function ($consulta) use ($busqueda) {
                $consulta->where('nombre', 'like', '%'.$busqueda.'%');
            })
            ->orderByDesc('id');

        $resultado = (clone $consulta)->paginate($porPagina, ['*'], 'pagina', $pagina);

        if ($pagina > $resultado->lastPage()) {
            $resultado = $consulta->paginate($porPagina, ['*'], 'pagina', $resultado->lastPage());
        }

        return $resultado->withQueryString();
    }

    public function buscar(int $id): Categoria
    {
        return Categoria::whereNull('eliminado_en')->findOrFail($id);
    }

    public function crear(array $datos): Categoria
    {
        return Categoria::create([
            'nombre' => $datos['nombre'],
            'dias_max_prestamo' => (int) $datos['dias_max_prestamo'],
        ]);
    }

    public function actualizar(Categoria $categoria, array $datos): Categoria
    {
        $categoria->fill([
            'nombre' => $datos['nombre'],
            'dias_max_prestamo' => (int) $datos['dias_max_prestamo'],
        ]);
        $categoria->save();

        return $categoria;
    }

    public function eliminar(int $id): void
    {
        DB::transaction(function () use ($id): void {
            $categoria = Categoria::whereNull('eliminado_en')
                ->lockForUpdate()
                ->findOrFail($id);

            $categoria->eliminado_en = now();
            $categoria->save();
        });
    }
}
