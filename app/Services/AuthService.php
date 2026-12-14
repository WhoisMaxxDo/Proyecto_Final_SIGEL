<?php

namespace App\Services;

use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public const MAX_INTENTOS = 5;

    public const MINUTOS_BLOQUEO = 15;

    public function autenticar(string $email, string $password): User
    {
        $usuario = DB::transaction(function () use ($email, $password): ?User {
            $usuario = User::where('email', $email)
                ->where('activo', true)
                ->whereNull('eliminado_en')
                ->lockForUpdate()
                ->first();

            if ($usuario === null) {
                return null;
            }

            $intentos = $usuario->intentos_fallidos;

            if ($usuario->bloqueado_hasta !== null) {
                if ($usuario->estaBloqueado()) {
                    return null;
                }

                $intentos = 0;
            }

            if (! Hash::check($password, $usuario->password)) {
                $intentos++;

                $usuario->intentos_fallidos = $intentos;
                $usuario->bloqueado_hasta = $intentos >= self::MAX_INTENTOS
                    ? now()->addMinutes(self::MINUTOS_BLOQUEO)
                    : null;
                $usuario->save();

                return null;
            }

            $usuario->intentos_fallidos = 0;
            $usuario->bloqueado_hasta = null;
            $usuario->save();

            return $usuario;
        });

        if ($usuario === null) {
            throw new DomainException('No se pudo iniciar sesion con los datos ingresados.');
        }

        return $usuario;
    }
}
