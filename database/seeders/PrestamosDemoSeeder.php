<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Prestamos historicos (octubre y noviembre de 2026) para probar los reportes.
 * Solo usa los estados devuelto y cancelado, para no bloquear el calendario,
 * las entregas ni la eliminacion de equipos. Inserta directo con DB::table
 * porque PrestamoService no acepta fechas pasadas. Es idempotente: un
 * prestamo se reconoce por quien recibe, quien registra y sus fechas.
 */
class PrestamosDemoSeeder extends Seeder
{
    private const REGISTRADO_POR = 'admin@sigel.utn.ac.cr';

    /**
     * [correo de quien recibe, codigos de equipos, fecha de inicio, horas, estado]
     */
    private const PRESTAMOS = [
        ['operador@sigel.utn.ac.cr', ['COM-001'], '2026-10-01 08:00:00', 4, 'devuelto'],
        ['operador2@sigel.utn.ac.cr', ['COM-001', 'AUD-001'], '2026-10-02 09:00:00', 3, 'devuelto'],
        ['prueba.operador@sigel.utn.ac.cr', ['COM-002'], '2026-10-05 13:00:00', 2, 'devuelto'],
        ['operador@sigel.utn.ac.cr', ['AUD-002'], '2026-10-06 10:00:00', 5, 'cancelado'],
        ['operador2@sigel.utn.ac.cr', ['ELE-001', 'ELE-002'], '2026-10-08 08:00:00', 6, 'devuelto'],
        ['prueba.operador@sigel.utn.ac.cr', ['COM-001'], '2026-10-09 14:00:00', 3, 'devuelto'],
        ['operador@sigel.utn.ac.cr', ['COM-003'], '2026-10-12 08:00:00', 2, 'cancelado'],
        ['operador2@sigel.utn.ac.cr', ['AUD-001'], '2026-10-14 15:00:00', 2, 'devuelto'],
        ['operador@sigel.utn.ac.cr', ['COM-001', 'COM-002'], '2026-10-16 08:00:00', 8, 'devuelto'],
        ['prueba.operador@sigel.utn.ac.cr', ['AUD-003'], '2026-10-19 09:00:00', 1, 'cancelado'],
        ['operador2@sigel.utn.ac.cr', ['ELE-002'], '2026-10-21 10:00:00', 4, 'devuelto'],
        ['operador@sigel.utn.ac.cr', ['AUD-001', 'AUD-002'], '2026-10-23 13:00:00', 3, 'devuelto'],
        ['prueba.operador@sigel.utn.ac.cr', ['ELE-001'], '2026-10-27 08:00:00', 2, 'cancelado'],
        ['operador2@sigel.utn.ac.cr', ['COM-002'], '2026-10-30 09:00:00', 5, 'devuelto'],
        ['operador@sigel.utn.ac.cr', ['COM-001'], '2026-11-02 08:00:00', 4, 'devuelto'],
        ['prueba.operador@sigel.utn.ac.cr', ['AUD-001'], '2026-11-04 10:00:00', 2, 'devuelto'],
        ['operador2@sigel.utn.ac.cr', ['COM-001', 'ELE-001'], '2026-11-06 13:00:00', 3, 'cancelado'],
        ['operador@sigel.utn.ac.cr', ['ELE-002'], '2026-11-09 08:00:00', 6, 'devuelto'],
        ['prueba.operador@sigel.utn.ac.cr', ['COM-002', 'AUD-002'], '2026-11-11 09:00:00', 4, 'devuelto'],
        ['operador2@sigel.utn.ac.cr', ['COM-003'], '2026-11-13 14:00:00', 2, 'devuelto'],
        ['operador@sigel.utn.ac.cr', ['AUD-003'], '2026-11-17 08:00:00', 3, 'cancelado'],
        ['prueba.operador@sigel.utn.ac.cr', ['ELE-001'], '2026-11-19 10:00:00', 5, 'devuelto'],
        ['operador2@sigel.utn.ac.cr', ['AUD-001'], '2026-11-23 08:00:00', 2, 'devuelto'],
        ['operador@sigel.utn.ac.cr', ['COM-001'], '2026-11-26 13:00:00', 3, 'cancelado'],
        ['prueba.operador@sigel.utn.ac.cr', ['COM-002', 'ELE-002'], '2026-11-30 09:00:00', 4, 'devuelto'],
    ];

    public function run(): void
    {
        $usuarios = DB::table('users')->pluck('id', 'email');
        $equipos = DB::table('equipos')->pluck('id', 'codigo');
        $registradoPor = $this->buscarId($usuarios->all(), self::REGISTRADO_POR, 'usuario');

        $insertados = 0;

        DB::transaction(function () use ($usuarios, $equipos, $registradoPor, &$insertados): void {
            foreach (self::PRESTAMOS as [$correo, $codigos, $inicio, $horas, $estado]) {
                $usuarioId = $this->buscarId($usuarios->all(), $correo, 'usuario');
                $fin = date('Y-m-d H:i:s', strtotime($inicio.' +'.$horas.' hours'));

                $existe = DB::table('prestamos')
                    ->where('usuario_id', $usuarioId)
                    ->where('operador_id', $registradoPor)
                    ->where('fecha_inicio', $inicio)
                    ->where('fecha_fin', $fin)
                    ->exists();

                if ($existe) {
                    continue;
                }

                $prestamoId = DB::table('prestamos')->insertGetId([
                    'usuario_id' => $usuarioId,
                    'operador_id' => $registradoPor,
                    'aprobado_por' => $estado === 'devuelto' ? $registradoPor : null,
                    'estado' => $estado,
                    'fecha_inicio' => $inicio,
                    'fecha_fin' => $fin,
                    'creado_en' => date('Y-m-d H:i:s', strtotime($inicio.' -2 days')),
                ]);

                foreach ($codigos as $codigo) {
                    DB::table('prestamo_detalle')->insert([
                        'prestamo_id' => $prestamoId,
                        'equipo_id' => $this->buscarId($equipos->all(), $codigo, 'equipo'),
                        'fecha_devolucion' => $estado === 'devuelto' ? $fin : null,
                    ]);
                }

                $insertados++;
            }
        });

        $this->command?->info('Prestamos de demostracion insertados: '.$insertados);
    }

    private function buscarId(array $ids, string $clave, string $tipo): int
    {
        if (! isset($ids[$clave])) {
            throw new RuntimeException('No existe el '.$tipo.' '.$clave.'. Corra primero los seeders base.');
        }

        return (int) $ids[$clave];
    }
}
