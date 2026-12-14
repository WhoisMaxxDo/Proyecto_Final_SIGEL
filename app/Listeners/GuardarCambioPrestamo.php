<?php

namespace App\Listeners;

use App\Events\PrestamoCambiado;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;

class GuardarCambioPrestamo
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(PrestamoCambiado $evento): void
    {
        $ip = filter_var(request()->ip(), FILTER_VALIDATE_IP) ?: null;

        DB::table('bitacora')->insert([
            'usuario_id' => $evento->actorId,
            'accion' => $evento->accion,
            'entidad' => 'prestamos',
            'entidad_id' => $evento->prestamoId,
            'valores_antes' => $evento->antes === null
                ? null
                : json_encode($evento->antes, JSON_THROW_ON_ERROR),
            'valores_despues' => json_encode($evento->despues, JSON_THROW_ON_ERROR),
            'ip' => $ip,
        ]);
    }
}
