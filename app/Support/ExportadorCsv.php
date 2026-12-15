<?php

namespace App\Support;

use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportadorCsv
{
    private const BOM_UTF8 = "\xEF\xBB\xBF";

    /**
     * @param  list<string>  $encabezados
     * @param  iterable<int, list<string|int|null>>  $filas
     */
    public static function descargar(string $nombreArchivo, array $encabezados, iterable $filas): StreamedResponse
    {
        return response()->streamDownload(function () use ($encabezados, $filas): void {
            $salida = fopen('php://output', 'w');

            if ($salida === false) {
                throw new RuntimeException('No se pudo abrir la salida CSV.');
            }

            fwrite($salida, self::BOM_UTF8);

            self::escribirFila($salida, $encabezados);

            foreach ($filas as $fila) {
                self::escribirFila($salida, array_map(
                    fn ($celda): string => self::neutralizarCelda((string) $celda),
                    $fila,
                ));
            }

            fclose($salida);
        }, $nombreArchivo, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Migrado de neutralizarCeldaCsv() del Proyecto 1: evita que Excel
     * interprete la celda como formula.
     */
    public static function neutralizarCelda(string $texto): string
    {
        if (preg_match('/\A(?:[\x00-\x20]*[=+\-@]|[\t\r\n])/', $texto) === 1) {
            return "'".$texto;
        }

        return $texto;
    }

    /**
     * @param  resource  $salida
     * @param  list<string>  $fila
     */
    private static function escribirFila($salida, array $fila): void
    {
        if (fputcsv($salida, $fila, ',', '"', '') === false) {
            throw new RuntimeException('No se pudo escribir una fila CSV.');
        }
    }
}
