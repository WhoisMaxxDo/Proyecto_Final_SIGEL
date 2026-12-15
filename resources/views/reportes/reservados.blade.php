@extends('layouts.sigel')

@section('titulo', 'Equipos reservados por usuario')
@section('pagina', 'pagina-reporte')

@section('contenido')
    <h1>Equipos reservados por usuario</h1>

    <p class="no-imprimir"><a href="{{ route('panel') }}">Volver al panel</a> | <a href="{{ route('reportes.index') }}">Reportes</a></p>

    @if ($errors->any())
        <p class="aviso aviso-error no-imprimir" role="alert">{{ $errors->first() }}</p>
    @endif

    <form method="GET" action="{{ route('reportes.reservados') }}">
        @include('reportes._fechas')

        <label for="usuario_id">Usuario</label>
        <select id="usuario_id" name="usuario_id">
            <option value="">Todos</option>
            @foreach ($usuarios as $usuario)
                <option value="{{ $usuario->id }}" @selected($usuario->id === $usuarioId)>{{ $usuario->name }} ({{ $usuario->email }})</option>
            @endforeach
        </select>

        <label for="estado">Estado</label>
        <select id="estado" name="estado">
            <option value="">Todos</option>
            @foreach ($estados as $opcion)
                <option value="{{ $opcion }}" @selected($opcion === $estado)>{{ $opcion }}</option>
            @endforeach
        </select>

        <button type="submit">Consultar</button>
        <a href="{{ route('reportes.reservados') }}">Limpiar</a>
    </form>

    <p class="no-imprimir">Préstamos no cancelados cuya fecha de inicio pertenece al rango, agrupados por la persona que recibe y el equipo.</p>

    @include('reportes._acciones')

    <h2>Del {{ $rango['desde'] }} al {{ $rango['hasta'] }}</h2>
    <p>Generado el {{ $generado }}</p>

    <x-tabla etiqueta="Resultados de reservas por usuario">
        <thead>
            <tr>
                <th scope="col">Usuario</th>
                <th scope="col">Correo</th>
                <th scope="col">Código</th>
                <th scope="col">Equipo</th>
                <th scope="col">Cantidad de reservas</th>
                <th scope="col">Última fecha de inicio</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($filas as $fila)
                <tr>
                    <td>{{ $fila->usuario }}</td>
                    <td>{{ $fila->correo }}</td>
                    <td>{{ $fila->codigo }}</td>
                    <td>{{ $fila->nombre }}</td>
                    <td>{{ $fila->cantidad }}</td>
                    <td>{{ $fila->ultima_fecha }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay datos para el rango seleccionado.</td>
                </tr>
            @endforelse
        </tbody>
    </x-tabla>

    @include('reportes._paginacion')
@endsection
