<?php

namespace App\Http\Controllers;

use App\Http\Requests\FiltroReporteRequest;
use App\Services\ReporteService;
use App\Support\ExportadorCsv;
use Carbon\CarbonImmutable;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReporteController extends Controller
{
    private const ESTADOS_RESERVADOS = ['solicitado', 'aprobado', 'entregado', 'devuelto'];

    public function __construct(private ReporteService $reporteService)
    {
    }

    public function index(): View
    {
        return view('reportes.index');
    }

    public function prestados(FiltroReporteRequest $request): View
    {
        return view('reportes.prestados', [
            'filas' => $this->reporteService->masPrestados($request->rango(), $request->pagina()),
            'rango' => $request->rango(),
            'generado' => $this->fechaGeneracion(),
            'urlCsv' => route('reportes.prestados.csv', $request->filtros()),
        ]);
    }

    public function prestadosCsv(FiltroReporteRequest $request): StreamedResponse
    {
        $rango = $request->rango();

        $filas = $this->reporteService->masPrestadosCompleto($rango)
            ->map(fn ($fila): array => [$fila->codigo, $fila->nombre, $fila->cantidad]);

        return ExportadorCsv::descargar(
            'sigel-equipos-'.$rango['desde'].'-'.$rango['hasta'].'.csv',
            ['Codigo', 'Equipo', 'Cantidad de prestamos'],
            $filas,
        );
    }

    public function solicitados(FiltroReporteRequest $request): View
    {
        return view('reportes.solicitados', [
            'filas' => $this->reporteService->masSolicitados(
                $request->rango(),
                $request->categoriaId(),
                $request->estado(),
                $request->pagina(),
            ),
            'rango' => $request->rango(),
            'generado' => $this->fechaGeneracion(),
            'categorias' => $this->reporteService->categoriasDisponibles(),
            'estados' => FiltroReporteRequest::ESTADOS,
            'categoriaId' => $request->categoriaId(),
            'estado' => $request->estado(),
            'urlCsv' => route('reportes.solicitados.csv', $request->filtros(['categoria_id', 'estado'])),
        ]);
    }

    public function solicitadosCsv(FiltroReporteRequest $request): StreamedResponse
    {
        $rango = $request->rango();

        $filas = $this->reporteService
            ->masSolicitadosCompleto($rango, $request->categoriaId(), $request->estado())
            ->map(fn ($fila): array => [
                $fila->codigo,
                $fila->nombre,
                $fila->categoria,
                $fila->total,
                $fila->prestados,
                $fila->cancelados,
            ]);

        return ExportadorCsv::descargar(
            'sigel-solicitudes-'.$rango['desde'].'-'.$rango['hasta'].'.csv',
            ['Codigo', 'Equipo', 'Categoria', 'Total de solicitudes', 'Entregadas o devueltas', 'Canceladas'],
            $filas,
        );
    }

    public function reservados(FiltroReporteRequest $request): View
    {
        return view('reportes.reservados', [
            'filas' => $this->reporteService->reservadosPorUsuario(
                $request->rango(),
                $request->usuarioId(),
                $request->estado(),
                $request->pagina(),
            ),
            'rango' => $request->rango(),
            'generado' => $this->fechaGeneracion(),
            'usuarios' => $this->reporteService->usuariosDisponibles(),
            'estados' => self::ESTADOS_RESERVADOS,
            'usuarioId' => $request->usuarioId(),
            'estado' => $request->estado(),
            'urlCsv' => route('reportes.reservados.csv', $request->filtros(['usuario_id', 'estado'])),
        ]);
    }

    public function reservadosCsv(FiltroReporteRequest $request): StreamedResponse
    {
        $rango = $request->rango();

        $filas = $this->reporteService
            ->reservadosPorUsuarioCompleto($rango, $request->usuarioId(), $request->estado())
            ->map(fn ($fila): array => [
                $fila->usuario,
                $fila->correo,
                $fila->codigo,
                $fila->nombre,
                $fila->cantidad,
                $fila->ultima_fecha,
            ]);

        return ExportadorCsv::descargar(
            'sigel-reservas-por-usuario-'.$rango['desde'].'-'.$rango['hasta'].'.csv',
            ['Usuario', 'Correo', 'Codigo', 'Equipo', 'Cantidad de reservas', 'Ultima fecha de inicio'],
            $filas,
        );
    }

    private function fechaGeneracion(): string
    {
        return CarbonImmutable::now(FiltroReporteRequest::ZONA_HORARIA)->format('Y-m-d H:i');
    }
}
