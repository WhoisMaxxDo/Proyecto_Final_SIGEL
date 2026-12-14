<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Prestamo;
use Illuminate\Support\Facades\Log;

class RevisarPrestamosAtrasados implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $ahora = now('America/Costa_Rica')->toDateTimeString();

        $total = Prestamo::query()
            ->where('estado', 'entregado')
            ->where('fecha_fin', '<', $ahora)
            ->count();

        Log::info('Prestamos entregados que ya vencieron: ' . $total);
    }
}
