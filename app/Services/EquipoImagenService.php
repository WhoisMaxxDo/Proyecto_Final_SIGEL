<?php

namespace App\Services;

use App\Models\Equipo;
use App\Models\EquipoImagen;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class EquipoImagenService
{
    private const DISCO = 'local';

    private const PATRON_NOMBRE = '/\A[a-f0-9]{32}\.(jpg|png|webp)\z/';

    public function subir(int $equipoId, UploadedFile $archivo): EquipoImagen
    {
        $mime = $archivo->getMimeType();

        if (! isset(EquipoImagen::PERMITIDOS[$mime])) {
            throw new RuntimeException('El tipo de la imagen no es valido.');
        }

        $nombreArchivo = bin2hex(random_bytes(16)).'.'.EquipoImagen::PERMITIDOS[$mime][0];
        $ruta = EquipoImagen::CARPETA.'/'.$nombreArchivo;
        $disco = Storage::disk(self::DISCO);
        $archivoGuardado = false;

        try {
            return DB::transaction(function () use ($equipoId, $archivo, $nombreArchivo, $mime, $disco, $ruta, &$archivoGuardado): EquipoImagen {
                $equipo = Equipo::whereNull('eliminado_en')
                    ->lockForUpdate()
                    ->findOrFail($equipoId);

                if ($disco->exists($ruta)) {
                    throw new RuntimeException('El nombre generado ya existe.');
                }

                if ($disco->putFileAs(EquipoImagen::CARPETA, $archivo, $nombreArchivo) === false) {
                    throw new RuntimeException('No se pudo guardar la imagen.');
                }

                $archivoGuardado = true;

                return EquipoImagen::create([
                    'equipo_id' => $equipo->id,
                    'nombre_archivo' => $nombreArchivo,
                    'mime' => $mime,
                ]);
            });
        } catch (Throwable $error) {
            if ($archivoGuardado && $disco->exists($ruta)) {
                $disco->delete($ruta);
            }

            throw $error;
        }
    }

    /**
     * @return array{ruta: string, mime: string, nombre: string}
     */
    public function obtener(int $imagenId): array
    {
        $imagen = EquipoImagen::query()
            ->join('equipos', 'equipos.id', '=', 'equipo_imagenes.equipo_id')
            ->where('equipo_imagenes.id', $imagenId)
            ->whereNull('equipos.eliminado_en')
            ->firstOrFail(['equipo_imagenes.nombre_archivo', 'equipo_imagenes.mime']);

        if (
            preg_match(self::PATRON_NOMBRE, $imagen->nombre_archivo) !== 1
            || ! isset(EquipoImagen::PERMITIDOS[$imagen->mime])
        ) {
            abort(404);
        }

        $ruta = EquipoImagen::CARPETA.'/'.$imagen->nombre_archivo;
        $disco = Storage::disk(self::DISCO);

        if (! $disco->exists($ruta)) {
            abort(404);
        }

        return [
            'ruta' => $disco->path($ruta),
            'mime' => $imagen->mime,
            'nombre' => $imagen->nombre_archivo,
        ];
    }
}
