<?php

namespace App\Support;

use App\Models\Equipo;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Cookie as CookieRespuesta;

class EquiposRecientes
{
    public const COOKIE = 'sigel_equipos_recientes';

    public const MAXIMO = 5;

    private const LARGO_MAXIMO = 54;

    private const MINUTOS_COOKIE = 60 * 24 * 30;

    /**
     * Devuelve los ids guardados en la cookie, o una lista vacia si el
     * contenido no es valido. No se confia en lo que envia el navegador.
     *
     * @return list<int>
     */
    public static function leer(Request $request): array
    {
        $cookie = $request->cookie(self::COOKIE);

        if (! is_string($cookie) || $cookie === '' || strlen($cookie) > self::LARGO_MAXIMO) {
            return [];
        }

        $valores = explode(',', $cookie);

        if (count($valores) > self::MAXIMO) {
            return [];
        }

        $ids = [];

        foreach ($valores as $valor) {
            $id = filter_var($valor, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1, 'max_range' => 4294967295],
            ]);

            if ($id === false) {
                return [];
            }

            if (! in_array($id, $ids, true)) {
                $ids[] = $id;
            }
        }

        return $ids;
    }

    public static function registrar(Request $request, int $equipoId): CookieRespuesta
    {
        $ids = array_values(array_filter(
            self::leer($request),
            fn (int $id): bool => $id !== $equipoId,
        ));

        array_unshift($ids, $equipoId);

        $ids = array_slice($ids, 0, self::MAXIMO);

        return Cookie::make(
            self::COOKIE,
            implode(',', $ids),
            self::MINUTOS_COOKIE,
            '/',
            null,
            null,
            true,
            false,
            'lax',
        );
    }

    /**
     * Equipos de la cookie que siguen sin eliminar, en el mismo orden.
     *
     * @return Collection<int, Equipo>
     */
    public static function consultar(Request $request): Collection
    {
        $ids = self::leer($request);

        if ($ids === []) {
            return collect();
        }

        $encontrados = Equipo::whereNull('eliminado_en')
            ->whereIn('id', $ids)
            ->get(['id', 'codigo', 'nombre'])
            ->keyBy('id');

        return collect($ids)
            ->filter(fn (int $id): bool => $encontrados->has($id))
            ->map(fn (int $id): Equipo => $encontrados->get($id))
            ->values();
    }
}
