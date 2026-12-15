<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Equipos más solicitados | SIGEL</title>
    @include('reportes._impresion')
</head>
<body>
    <x-cerrar-sesion />

    <h1>Equipos más solicitados</h1>

    <p class="no-imprimir"><a href="{{ route('panel') }}">Volver al panel</a> | <a href="{{ route('reportes.index') }}">Reportes</a></p>

    @if ($errors->any())
        <p class="no-imprimir">{{ $errors->first() }}</p>
    @endif

    <form method="GET" action="{{ route('reportes.solicitados') }}">
        @include('reportes._fechas')

        <label for="categoria_id">Categoría</label>
        <select id="categoria_id" name="categoria_id">
            <option value="">Todas</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected($categoria->id === $categoriaId)>{{ $categoria->nombre }}</option>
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
        <a href="{{ route('reportes.solicitados') }}">Limpiar</a>
    </form>

    <p class="no-imprimir">Todos los préstamos registrados cuya fecha de inicio pertenece al rango, incluidos los cancelados.</p>

    @include('reportes._acciones')

    <h2>Del {{ $rango['desde'] }} al {{ $rango['hasta'] }}</h2>
    <p>Generado el {{ $generado }}</p>

    <table>
        <thead>
            <tr>
                <th scope="col">Código</th>
                <th scope="col">Equipo</th>
                <th scope="col">Categoría</th>
                <th scope="col">Total de solicitudes</th>
                <th scope="col">Entregadas o devueltas</th>
                <th scope="col">Canceladas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($filas as $fila)
                <tr>
                    <td>{{ $fila->codigo }}</td>
                    <td>{{ $fila->nombre }}</td>
                    <td>{{ $fila->categoria }}</td>
                    <td>{{ $fila->total }}</td>
                    <td>{{ $fila->prestados }}</td>
                    <td>{{ $fila->cancelados }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay datos para el rango seleccionado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @include('reportes._paginacion')
</body>
</html>
