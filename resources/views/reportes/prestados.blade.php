<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Equipos más prestados | SIGEL</title>
    @include('reportes._impresion')
</head>
<body>
    <x-cerrar-sesion />

    <h1>Equipos más prestados</h1>

    <p class="no-imprimir"><a href="{{ route('panel') }}">Volver al panel</a> | <a href="{{ route('reportes.index') }}">Reportes</a></p>

    @if ($errors->any())
        <p class="no-imprimir">{{ $errors->first() }}</p>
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

    <table>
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
    </table>

    @include('reportes._paginacion')
</body>
</html>
