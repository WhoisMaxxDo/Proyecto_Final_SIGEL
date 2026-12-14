<?php

namespace App\Services;

use App\Models\Prestamo;
use DomainException;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Carbon\CarbonImmutable;
use App\Events\PrestamoCambiado;

class PrestamoService
{
    public function permiteTransicion(Prestamo $prestamo, string $nuevoEstado): bool
    {
        $transiciones = [
            'solicitado' => ['aprobado', 'cancelado'],
            'aprobado' => ['entregado', 'cancelado'],
            'entregado' => ['devuelto'],
            'devuelto' => [],
            'cancelado' => [],
        ];

        $estadosPermitidos = $transiciones[$prestamo->estado] ?? [];

        return in_array($nuevoEstado, $estadosPermitidos, true);
    }
    public function puedeAprobar(Prestamo $prestamo, int $actorId): bool
    {
        return $this->permiteTransicion($prestamo, 'aprobado')
            && (int) $prestamo->operador_id !== $actorId;
    }
    public function validarCambioEstado(Prestamo $prestamo, string $nuevoEstado, int $actorId): void 
    {

        if (!$this->permiteTransicion($prestamo, $nuevoEstado)) {
            throw new DomainException('El cambio de estado no esta permitido.');
        }
        if ($nuevoEstado === 'aprobado' && !$this->puedeAprobar($prestamo, $actorId)) {
            throw new DomainException('Quien registra el prestamo no puede aprobarlo.');
        }
    }
    public function cancelar(int $prestamoId, int $actorId): void
    {
        DB::transaction(function () use ($prestamoId, $actorId): void {
            $prestamo = Prestamo::query()->lockForUpdate()->findOrFail($prestamoId);

            $this->validarCambioEstado($prestamo, 'cancelado', $actorId);

            $this->guardarCambioDeEstado($prestamo, 'cancelado', $actorId);
        });
    }
    public function aprobar(int $prestamoId, int $actorId): void
    {
        DB::transaction(function () use ($prestamoId, $actorId): void {
            [$prestamo] = $this->revisarEquiposParaCambio($prestamoId, 'aprobado', $actorId);

            $prestamo->estado = 'aprobado';
            $prestamo->aprobado_por = $actorId;
            $prestamo->save();
        });
    }

    public function entregar(int $prestamoId, int $actorId): void
    {
        DB::transaction(function () use ($prestamoId, $actorId): void {
            [$prestamo, $equipoIds] = $this->revisarEquiposParaCambio($prestamoId, 'entregado', $actorId);

            $equipoSinDevolver = DB::table('prestamo_detalle')
                ->join('prestamos', 'prestamos.id', '=', 'prestamo_detalle.prestamo_id')
                ->whereIn('prestamo_detalle.equipo_id', $equipoIds)
                ->where('prestamos.id', '<>', $prestamoId)
                ->where('prestamos.estado', 'entregado')
                ->whereNull('prestamo_detalle.fecha_devolucion')
                ->lockForUpdate()
                ->first(['prestamo_detalle.equipo_id']);

            if ($equipoSinDevolver !== null) {
                throw new DomainException('Uno de los equipos sigue prestado y no lo han devuelto.');
            }

            $prestamo->estado = 'entregado';
            $prestamo->save();
        });
    }
    public function devolver(int $prestamoId, int $actorId): void
    {
        DB::transaction(function () use ($prestamoId, $actorId): void {
            $equipoIds = DB::table('prestamo_detalle')
                ->where('prestamo_id', $prestamoId)
                ->pluck('equipo_id')
                ->all();

            if ($equipoIds === []) {
                throw new DomainException('El prestamo no tiene equipos para devolver.');
            }

            DB::table('equipos')
                ->whereIn('id', $equipoIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get(['id']);

            $prestamo = Prestamo::query()->lockForUpdate()->findOrFail($prestamoId);

            $this->validarCambioEstado($prestamo, 'devuelto', $actorId);

            $fechaDevolucion = CarbonImmutable::now('America/Costa_Rica')->toDateTimeString();

            DB::table('prestamo_detalle')
                ->where('prestamo_id', $prestamoId)
                ->whereNull('fecha_devolucion')
                ->update(['fecha_devolucion' => $fechaDevolucion]);

            $prestamo->estado = 'devuelto';
            $prestamo->save();
        });
    }
    private function guardarCambioDeEstado(Prestamo $prestamo, string $nuevoEstado, int $actorId): void
    {
        $estadoAnterior = $prestamo->estado;

        $prestamo->estado = $nuevoEstado;

        if ($nuevoEstado === 'aprobado') {
            $prestamo->aprobado_por = $actorId;
        }

        $prestamo->save();

        event(new PrestamoCambiado(
            $prestamo->id,
            $actorId,
            'cambiar_estado',
            ['estado' => $estadoAnterior],
            [
                'estado' => $prestamo->estado,
                'aprobado_por' => $prestamo->aprobado_por,
            ]
        ));
    }
    private function revisarEquiposParaCambio(int $prestamoId, string $nuevoEstado, int $actorId): array
    {
        $equipoIds = DB::table('prestamo_detalle')
            ->where('prestamo_id', $prestamoId)
            ->orderBy('equipo_id')
            ->pluck('equipo_id')
            ->all();

        if ($equipoIds === []) {
            throw new DomainException('El prestamo no tiene equipos.');
        }

        $equipos = $this->bloquearEquiposPrestables($equipoIds);
        $prestamo = Prestamo::query()->lockForUpdate()->findOrFail($prestamoId);

        $this->validarCambioEstado($prestamo, $nuevoEstado, $actorId);

        $inicio = CarbonImmutable::parse($prestamo->getRawOriginal('fecha_inicio'), 'America/Costa_Rica');
        $fin = CarbonImmutable::parse($prestamo->getRawOriginal('fecha_fin'), 'America/Costa_Rica');

        $this->validarDuracionPorCategoria($equipos, $inicio, $fin);

        if ($this->existeTraslape($equipoIds, $inicio, $fin, $prestamoId)) {
            throw new DomainException('Uno de los equipos ya esta reservado en ese horario.');
        }

        return [$prestamo, $equipoIds];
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
    public function registrar(
        int $usuarioId,
        int $operadorId,
        array $equipoIds,
        CarbonImmutable $inicio,
        CarbonImmutable $fin
    ): Prestamo {
        $inicio = $inicio->setTimezone('America/Costa_Rica');
        $fin = $fin->setTimezone('America/Costa_Rica');

        if ($inicio->lte(CarbonImmutable::now('America/Costa_Rica'))) {
            throw new DomainException('El inicio del préstamo debe estar en el futuro.');
        }

        if ($fin->lte($inicio)) {
            throw new DomainException('El fin del préstamo debe ser después del inicio.');
        }

        return DB::transaction(function () use ($usuarioId, $operadorId, $equipoIds, $inicio, $fin) {
            $usuario = DB::table('users')
                ->where('id', $usuarioId)
                ->lockForUpdate()
                ->first(['id']);

            if ($usuario === null) {
                throw new DomainException('El usuario seleccionado no existe.');
            }

            $equipos = $this->bloquearEquiposPrestables($equipoIds);
            $this->validarDuracionPorCategoria($equipos, $inicio, $fin);

            if ($this->existeTraslape($equipoIds, $inicio, $fin)) {
                throw new DomainException('Uno de los equipos ya está reservado en ese horario.');
            }

            $prestamo = new Prestamo();
            $prestamo->usuario_id = $usuarioId;
            $prestamo->operador_id = $operadorId;
            $prestamo->estado = 'solicitado';
            $prestamo->fecha_inicio = $inicio->toDateTimeString();
            $prestamo->fecha_fin = $fin->toDateTimeString();
            $prestamo->save();

            $detalles = [];

            foreach ($equipoIds as $equipoId) {
                $detalles[] = [
                    'prestamo_id' => $prestamo->id,
                    'equipo_id' => $equipoId,
                ];
            }

            DB::table('prestamo_detalle')->insert($detalles);
            event(new PrestamoCambiado(
                $prestamo->id,
                $operadorId,
                'crear',
                null,
                [
                    'estado' => $prestamo->estado,
                    'usuario_id' => $usuarioId,
                    'equipos' => $equipoIds,
                    'fecha_inicio' => $inicio->toDateTimeString(),
                    'fecha_fin' => $fin->toDateTimeString(),
                ]
            ));
            return $prestamo;
        });
    }
}