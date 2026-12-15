<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios</title>
</head>
<body>
    <x-cerrar-sesion />

    <h1>Usuarios</h1>

    <p><a href="{{ route('panel') }}">Volver al panel</a></p>

    <p><a href="{{ route('usuarios.create') }}">Nuevo usuario</a></p>

    @if (session('mensaje'))
        <p>{{ session('mensaje') }}</p>
    @endif

    @if ($errors->any())
        <p>{{ $errors->first() }}</p>
    @endif

    <form method="GET" action="{{ route('usuarios.index') }}">
        <label for="buscar">Buscar por nombre o correo</label>
        <input type="search" id="buscar" name="buscar" maxlength="100" value="{{ $busqueda }}">
        <button type="submit">Buscar</button>
        <a href="{{ route('usuarios.index') }}">Limpiar</a>
    </form>

    <form method="POST" action="{{ route('usuarios.preferencia') }}">
        @csrf
        <label for="por_pagina">Registros por página</label>
        <select id="por_pagina" name="por_pagina">
            @foreach ($opcionesPorPagina as $opcion)
                <option value="{{ $opcion }}" @selected($opcion === $porPagina)>{{ $opcion }}</option>
            @endforeach
        </select>
        <button type="submit">Aplicar</button>
    </form>

    <p>Registros encontrados: {{ $usuarios->total() }}</p>

    <table>
        <caption>Usuarios registrados</caption>
        <thead>
            <tr>
                <th scope="col">Nombre</th>
                <th scope="col">Correo</th>
                <th scope="col">Rol</th>
                <th scope="col">Estado</th>
                <th scope="col">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->name }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>{{ $usuario->rol->nombre }}</td>
                    <td>{{ $usuario->activo ? 'Activo' : 'Inactivo' }}</td>
                    <td>
                        <a href="{{ route('usuarios.edit', $usuario->id) }}">Editar</a>
                        @if ($usuario->id !== auth()->id())
                            <form method="POST" action="{{ route('usuarios.destroy', $usuario->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('¿Eliminar este usuario?')">Eliminar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No se encontraron usuarios.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <nav aria-label="Paginación">
        @if ($usuarios->onFirstPage())
            <span>Anterior</span>
        @else
            <a href="{{ $usuarios->previousPageUrl() }}">Anterior</a>
        @endif

        <span>Página {{ $usuarios->currentPage() }} de {{ $usuarios->lastPage() }}</span>

        @if ($usuarios->hasMorePages())
            <a href="{{ $usuarios->nextPageUrl() }}">Siguiente</a>
        @else
            <span>Siguiente</span>
        @endif
    </nav>
</body>
</html>
