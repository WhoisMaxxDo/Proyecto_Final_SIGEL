<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubirImagenEquipoRequest;
use App\Services\EquipoImagenService;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class EquipoImagenController extends Controller
{
    public function __construct(private EquipoImagenService $equipoImagenService)
    {
    }

    public function store(SubirImagenEquipoRequest $request, int $equipo): RedirectResponse
    {
        $this->equipoImagenService->subir($equipo, $request->file('imagen'));

        return redirect()
            ->route('equipos.show', $equipo)
            ->with('mensaje', 'Imagen agregada correctamente.');
    }

    public function show(int $imagen): BinaryFileResponse
    {
        $archivo = $this->equipoImagenService->obtener($imagen);

        return response()->file($archivo['ruta'], [
            'Content-Type' => $archivo['mime'],
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'inline; filename="'.$archivo['nombre'].'"',
        ]);
    }
}
