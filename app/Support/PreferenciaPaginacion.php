<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Cookie as CookieRespuesta;

class PreferenciaPaginacion
{
    public const OPCIONES = [5, 10, 20, 50];

    public const POR_DEFECTO = 10;

    private const MINUTOS_COOKIE = 60 * 24 * 365;

    public static function leer(Request $request, string $nombreCookie): int
    {
        $valor = $request->cookie($nombreCookie);
        $permitidos = array_map('strval', self::OPCIONES);

        if (! is_string($valor) || ! in_array($valor, $permitidos, true)) {
            return self::POR_DEFECTO;
        }

        return (int) $valor;
    }

    public static function crearCookie(string $nombreCookie, int $cantidad): CookieRespuesta
    {
        return Cookie::make(
            $nombreCookie,
            (string) $cantidad,
            self::MINUTOS_COOKIE,
            '/',
            null,
            null,
            true,
            false,
            'lax',
        );
    }
}
