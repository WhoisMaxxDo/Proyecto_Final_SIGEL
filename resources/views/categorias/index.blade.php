@extends('layouts.sigel')

@section('titulo', 'Categorías')

@section('contenido')
    <h1>Categorías</h1>

    <p><a href="{{ route('panel') }}">Volver al panel</a></p>

    <p><a class="boton" href="{{ route('categorias.create') }}">Crear categoría</a></p>

    @if (session('mensaje'))
        <p class="aviso" role="status">{{ session('mensaje') }}</p>
    @endif

    @if ($errors->any())
        <p class="aviso aviso-error" role="alert">{{ $errors->first() }}</p>
    @endif

    <form method="GET" action="{{ route('categorias.index') }}">
        <label for="buscar">Buscar por nombre</label>
        <input type="search" id="buscar" name="buscar" maxlength="100" value="{{ $busqueda }}">
        <button type="submit">Buscar</button>
        <a href="{{ route('categorias.index') }}">Limpiar</a>
    </form>

    <form class="preferencia" method="POST" action="{{ route('categorias.preferencia') }}">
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

    <x-tabla etiqueta="Categorías registradas">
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
                            <button class="boton-peligro" type="submit" onclick="return confirm('¿Eliminar esta categoría?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No se encontraron categorías.</td>
                </tr>
            @endforelse
        </tbody>
    </x-tabla>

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
@endsection
