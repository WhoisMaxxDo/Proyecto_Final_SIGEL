<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Equipos</title>
</head>
<body>
    <x-cerrar-sesion />

    <h1>Equipos</h1>

    <p><a href="{{ route('panel') }}">Volver al panel</a></p>

    @can('administrar')
        <p><a href="{{ route('equipos.create') }}">Nuevo equipo</a></p>
    @endcan

    @if (session('mensaje'))
        <p>{{ session('mensaje') }}</p>
    @endif

    @if ($errors->any())
        <p>{{ $errors->first() }}</p>
    @endif

    <form method="GET" action="{{ route('equipos.index') }}">
        <label for="buscar">Buscar por nombre o código</label>
        <input type="search" id="buscar" name="buscar" maxlength="100" value="{{ $busqueda }}">
        <button type="submit">Buscar</button>
        <a href="{{ route('equipos.index') }}">Limpiar</a>
    </form>

    <form method="POST" action="{{ route('equipos.preferencia') }}">
        @csrf
        <label for="por_pagina">Registros por página</label>
        <select id="por_pagina" name="por_pagina">
            @foreach ($opcionesPorPagina as $opcion)
                <option value="{{ $opcion }}" @selected($opcion === $porPagina)>{{ $opcion }}</option>
            @endforeach
        </select>
        <button type="submit">Aplicar</button>
    </form>

    @if ($recientes->isNotEmpty())
        <section aria-labelledby="titulo-recientes">
            <h2 id="titulo-recientes">Consultados recientemente</h2>
            <ul>
                @foreach ($recientes as $reciente)
                    <li>
                        <a href="{{ route('equipos.show', $reciente->id) }}">{{ $reciente->codigo }} — {{ $reciente->nombre }}</a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <p>Registros encontrados: {{ $equipos->total() }}</p>

    <table>
        <caption>Inventario de equipos</caption>
        <thead>
            <tr>
                <th scope="col">Código</th>
                <th scope="col">Nombre</th>
                <th scope="col">Categoría</th>
                <th scope="col">Estado</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($equipos as $equipo)
                <tr>
                    <td>{{ $equipo->codigo }}</td>
                    <td>{{ $equipo->nombre }}</td>
                    <td>{{ $equipo->categoria?->nombre }}</td>
                    <td>{{ $equipo->estado }}</td>
                    <td>
                        <a href="{{ route('equipos.show', $equipo->id) }}">Ver</a>
                        @can('administrar')
                            <a href="{{ route('equipos.edit', $equipo->id) }}">Editar</a>
                            <form method="POST" action="{{ route('equipos.destroy', $equipo->id) }}">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="version" value="{{ $equipo->version }}">
                                <button type="submit" onclick="return confirm('¿Eliminar este equipo?')">Eliminar</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No se encontraron equipos.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <nav aria-label="Paginación de equipos">
        @if ($equipos->onFirstPage())
            <span>Anterior</span>
        @else
            <a href="{{ $equipos->previousPageUrl() }}">Anterior</a>
        @endif

        <span>Página {{ $equipos->currentPage() }} de {{ $equipos->lastPage() }}</span>

        @if ($equipos->hasMorePages())
            <a href="{{ $equipos->nextPageUrl() }}">Siguiente</a>
        @else
            <span>Siguiente</span>
        @endif
    </nav>
</body>
</html>
