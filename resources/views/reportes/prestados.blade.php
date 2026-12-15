@extends('layouts.sigel')

@section('titulo', 'Equipos más prestados')
@section('pagina', 'pagina-reporte')

@section('contenido')
    <h1>Equipos más prestados</h1>

    <p class="no-imprimir"><a href="{{ route('panel') }}">Volver al panel</a> | <a href="{{ route('reportes.index') }}">Reportes</a></p>

    @if ($errors->any())
        <p class="aviso aviso-error no-imprimir" role="alert">{{ $errors->first() }}</p>
    @endif

    <form method="GET" action="{{ route('reportes.prestados') }}">
        @include('reportes._fechas')
        <button type="submit">Consultar</button>
        <a href="{{ route('reportes.prestados') }}">Limpiar</a>
    </form>

    <p class="no-imprimir">Préstamos entregados o devueltos cuya fecha de inicio pertenece al rango seleccionado.</p>

    @include('reportes._acciones')

    <h2>Del {{ $rango['desde'] }} al {{ $rango['hasta'] }}</h2>
    <p>Generado el {{ $generado }}</p>

    <x-tabla etiqueta="Resultados de equipos más prestados">
        <thead>
            <tr>
                <th scope="col">Código</th>
                <th scope="col">Equipo</th>
                <th scope="col">Cantidad de préstamos</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($filas as $fila)
                <tr>
                    <td>{{ $fila->codigo }}</td>
                    <td>{{ $fila->nombre }}</td>
                    <td>{{ $fila->cantidad }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No hay datos para el rango seleccionado.</td>
                </tr>
            @endforelse
        </tbody>
    </x-tabla>

    @include('reportes._paginacion')
@endsection
