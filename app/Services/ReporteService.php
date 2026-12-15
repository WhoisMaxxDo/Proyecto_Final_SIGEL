<?php

namespace App\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReporteService
{
    public const POR_PAGINA = 10;

    private const ESTADOS_PRESTADOS = ['entregado', 'devuelto'];

    private const ESTADOS_RESERVADOS = ['solicitado', 'aprobado', 'entregado', 'devuelto'];

    /**
     * Migrado de consultarEquiposMasPrestados() del Proyecto 1.
     */
    public function masPrestados(array $rango, int $pagina): LengthAwarePaginator
    {
        return $this->paginar($this->consultaMasPrestados($rango), $pagina);
    }

    public function masPrestadosCompleto(array $rango): Collection
    {
        return $this->consultaMasPrestados($rango)->get();
    }

    public function masSolicitados(array $rango, ?int $categoriaId, ?string $estado, int $pagina): LengthAwarePaginator
    {
        return $this->paginar($this->consultaMasSolicitados($rango, $categoriaId, $estado), $pagina);
    }

    public function masSolicitadosCompleto(array $rango, ?int $categoriaId, ?string $estado): Collection
    {
        return $this->consultaMasSolicitados($rango, $categoriaId, $estado)->get();
    }

    public function reservadosPorUsuario(array $rango, ?int $usuarioId, ?string $estado, int $pagina): LengthAwarePaginator
    {
        return $this->paginar($this->consultaReservadosPorUsuario($rango, $usuarioId, $estado), $pagina);
    }

    public function reservadosPorUsuarioCompleto(array $rango, ?int $usuarioId, ?string $estado): Collection
    {
        return $this->consultaReservadosPorUsuario($rango, $usuarioId, $estado)->get();
    }

    public function categoriasDisponibles(): Collection
    {
        return DB::table('categorias')
            ->whereNull('eliminado_en')
            ->orderBy('nombre')
            ->get(['id', 'nombre']);
    }

    public function usuariosDisponibles(): Collection
    {
        return DB::table('users')
            ->whereNull('eliminado_en')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
    }

    private function consultaMasPrestados(array $rango): Builder
    {
        return $this->prestamosEnRango($rango)
            ->whereIn('prestamos.estado', self::ESTADOS_PRESTADOS)
            ->select([
                'equipos.id',
                'equipos.codigo',
                'equipos.nombre',
                DB::raw('COUNT(DISTINCT prestamos.id) AS cantidad'),
            ])
            ->groupBy('equipos.id', 'equipos.codigo', 'equipos.nombre')
            ->orderByDesc('cantidad')
            ->orderBy('equipos.id');
    }

    private function consultaMasSolicitados(array $rango, ?int $categoriaId, ?string $estado): Builder
    {
        return $this->prestamosEnRango($rango)
            ->join('categorias', 'categorias.id', '=', 'equipos.categoria_id')
            ->when($categoriaId !== null, fn (Builder $consulta) => $consulta->where('equipos.categoria_id', $categoriaId))
            ->when($estado !== null, fn (Builder $consulta) => $consulta->where('prestamos.estado', $estado))
            ->select([
                'equipos.id',
                'equipos.codigo',
                'equipos.nombre',
                'categorias.nombre AS categoria',
                DB::raw('COUNT(DISTINCT prestamos.id) AS total'),
                DB::raw("COUNT(DISTINCT CASE WHEN prestamos.estado IN ('entregado', 'devuelto') THEN prestamos.id END) AS prestados"),
                DB::raw("COUNT(DISTINCT CASE WHEN prestamos.estado = 'cancelado' THEN prestamos.id END) AS cancelados"),
            ])
            ->groupBy('equipos.id', 'equipos.codigo', 'equipos.nombre', 'categorias.nombre')
            ->orderByDesc('total')
            ->orderBy('equipos.id');
    }

    private function consultaReservadosPorUsuario(array $rango, ?int $usuarioId, ?string $estado): Builder
    {
        return $this->prestamosEnRango($rango)
            ->join('users', 'users.id', '=', 'prestamos.usuario_id')
            ->whereIn('prestamos.estado', self::ESTADOS_RESERVADOS)
            ->when($usuarioId !== null, fn (Builder $consulta) => $consulta->where('prestamos.usuario_id', $usuarioId))
            ->when($estado !== null, fn (Builder $consulta) => $consulta->where('prestamos.estado', $estado))
            ->select([
                'users.name AS usuario',
                'users.email AS correo',
                'equipos.codigo',
                'equipos.nombre',
                DB::raw('COUNT(DISTINCT prestamos.id) AS cantidad'),
                DB::raw('MAX(prestamos.fecha_inicio) AS ultima_fecha'),
            ])
            ->groupBy('users.id', 'users.name', 'users.email', 'equipos.id', 'equipos.codigo', 'equipos.nombre')
            ->orderBy('users.name')
            ->orderBy('users.id')
            ->orderByDesc('cantidad')
            ->orderBy('equipos.id');
    }

    /**
     * Prestamos con fecha_inicio en [inicio, fin): la fecha final se incluye completa.
     */
    private function prestamosEnRango(array $rango): Builder
    {
        return DB::table('prestamos')
            ->join('prestamo_detalle', 'prestamo_detalle.prestamo_id', '=', 'prestamos.id')
            ->join('equipos', 'equipos.id', '=', 'prestamo_detalle.equipo_id')
            ->where('prestamos.fecha_inicio', '>=', $rango['inicio_sql'])
            ->where('prestamos.fecha_inicio', '<', $rango['fin_sql']);
    }

    private function paginar(Builder $consulta, int $pagina): LengthAwarePaginator
    {
        $resultado = (clone $consulta)->paginate(self::POR_PAGINA, ['*'], 'pagina', $pagina);

        if ($pagina > $resultado->lastPage()) {
            $resultado = $consulta->paginate(self::POR_PAGINA, ['*'], 'pagina', $resultado->lastPage());
        }

        return $resultado->withQueryString();
    }
}
