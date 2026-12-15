<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Categorías</title>
</head>
<body>
    <x-cerrar-sesion />

    <h1>Categorías</h1>

    <p><a href="{{ route('panel') }}">Volver al panel</a></p>

    <p><a href="{{ route('categorias.create') }}">Crear categoría</a></p>

    @if (session('mensaje'))
        <p>{{ session('mensaje') }}</p>
    @endif

    @if ($errors->any())
        <p>{{ $errors->first() }}</p>
    @endif

    <form method="GET" action="{{ route('categorias.index') }}">
        <label for="buscar">Buscar por nombre</label>
        <input type="search" id="buscar" name="buscar" maxlength="100" value="{{ $busqueda }}">
        <button type="submit">Buscar</button>
        <a href="{{ route('categorias.index') }}">Limpiar</a>
    </form>

    <form method="POST" action="{{ route('categorias.preferencia') }}">
        @csrf
        <label for="por_pagina">Registros por página</label>
        <select id="por_pagina" name="por_pagina">
            @foreach ($opcionesPorPagina as $opcion)
                <option value="{{ $opcion }}" @selected($opcion === $porPagina)>{{ $opcion }}</option>
            @endforeach
        </select>
        <button type="submit">Aplicar</button>
    </form>

    <p>Registros encontrados: {{ $categorias->total() }}</p>

    <table>
        <caption>Categorías registradas</caption>
        <thead>
            <tr>
                <th scope="col">Nombre</th>
                <th scope="col">Máximo de días de préstamo</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categorias as $categoria)
                <tr>
                    <td>{{ $categoria->nombre }}</td>
                    <td>{{ $categoria->dias_max_prestamo }}</td>
                    <td>
                        <a href="{{ route('categorias.edit', $categoria->id) }}">Editar</a>
                        <form method="POST" action="{{ route('categorias.destroy', $categoria->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Eliminar esta categoría?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No se encontraron categorías.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <nav aria-label="Paginación de categorías">
        @if ($categorias->onFirstPage())
            <span>Anterior</span>
        @else
            <a href="{{ $categorias->previousPageUrl() }}">Anterior</a>
        @endif

        <span>Página {{ $categorias->currentPage() }} de {{ $categorias->lastPage() }}</span>

        @if ($categorias->hasMorePages())
            <a href="{{ $categorias->nextPageUrl() }}">Siguiente</a>
        @else
            <span>Siguiente</span>
        @endif
    </nav>
</body>
</html>
