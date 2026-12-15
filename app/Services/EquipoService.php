<?php

namespace App\Services;

use App\Models\Categoria;
use App\Models\Equipo;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EquipoService
{
    private const ESTADOS_PRESTAMO_ACTIVO = ['solicitado', 'aprobado', 'entregado'];

    public function listar(string $busqueda, int $porPagina, int $pagina): LengthAwarePaginator
    {
        $consulta = Equipo::query()
            ->with('categoria')
            ->whereNull('eliminado_en')
            ->when($busqueda !== '', function ($consulta) use ($busqueda) {
                $consulta->where(function ($condicion) use ($busqueda) {
                    $condicion->where('nombre', 'like', '%'.$busqueda.'%')
                        ->orWhere('codigo', 'like', '%'.$busqueda.'%');
                });
            })
            ->orderByDesc('id');

        $resultado = (clone $consulta)->paginate($porPagina, ['*'], 'pagina', $pagina);

        if ($pagina > $resultado->lastPage()) {
            $resultado = $consulta->paginate($porPagina, ['*'], 'pagina', $resultado->lastPage());
        }

        return $resultado->withQueryString();
    }

    public function buscar(int $id): Equipo
    {
        return Equipo::with('categoria')->whereNull('eliminado_en')->findOrFail($id);
    }

    /**
     * @return Collection<int, Categoria>
     */
    public function categoriasDisponibles(): Collection
    {
        return Categoria::whereNull('eliminado_en')->orderBy('nombre')->get();
    }

    public function crear(array $datos): Equipo
    {
        return DB::transaction(function () use ($datos): Equipo {
            $this->verificarCategoriaDisponible((int) $datos['categoria_id']);

            return Equipo::create([
                'categoria_id' => (int) $datos['categoria_id'],
                'codigo' => $datos['codigo'],
                'nombre' => $datos['nombre'],
                'estado' => $datos['estado'],
            ]);
        });
    }

    public function actualizar(int $id, array $datos): Equipo
    {
        return DB::transaction(function () use ($id, $datos): Equipo {
            $equipo = $this->bloquearEquipo($id, (int) $datos['version']);

            $this->verificarCategoriaDisponible((int) $datos['categoria_id']);

            $equipo->fill([
                'categoria_id' => (int) $datos['categoria_id'],
                'codigo' => $datos['codigo'],
                'nombre' => $datos['nombre'],
                'estado' => $datos['estado'],
            ]);
            $equipo->version = $equipo->version + 1;
            $equipo->save();

            return $equipo;
        });
    }

    public function eliminar(int $id, int $version): void
    {
        DB::transaction(function () use ($id, $version): void {
            $equipo = $this->bloquearEquipo($id, $version);

            $tienePrestamosActivos = DB::table('prestamo_detalle')
                ->join('prestamos', 'prestamos.id', '=', 'prestamo_detalle.prestamo_id')
                ->where('prestamo_detalle.equipo_id', $equipo->id)
                ->whereIn('prestamos.estado', self::ESTADOS_PRESTAMO_ACTIVO)
                ->whereNull('prestamo_detalle.fecha_devolucion')
                ->exists();

            if ($tienePrestamosActivos) {
                throw new DomainException('No puede eliminar un equipo con prestamos activos.');
            }

            $equipo->eliminado_en = now();
            $equipo->version = $equipo->version + 1;
            $equipo->save();
        });
    }

    private function bloquearEquipo(int $id, int $version): Equipo
    {
        $equipo = Equipo::whereNull('eliminado_en')
            ->lockForUpdate()
            ->findOrFail($id);

        if ($equipo->version !== $version) {
            throw new DomainException('El equipo cambio. Regrese al listado y vuelva a intentarlo.');
        }

        return $equipo;
    }

    private function verificarCategoriaDisponible(int $categoriaId): void
    {
        $existe = Categoria::whereNull('eliminado_en')
            ->whereKey($categoriaId)
            ->lockForUpdate()
            ->exists();

        if (! $existe) {
            throw new DomainException('Seleccione una categoria disponible.');
        }
    }
}
