@extends('layouts.sigel')

@section('titulo', 'Panel principal')

@section('contenido')
    <p class="sobre-titulo">Panel principal</p>
    <h1>Bienvenido, {{ $usuario->name }}</h1>
    <p class="descripcion">Elegí una sección para continuar. <span class="estado">{{ $usuario->rol->nombre }}</span></p>

        <nav aria-label="Navegación principal">
            <ul class="menu-modulos">
                @can('administrar')
                    @if (Route::has('categorias.index'))
                        <li><a href="{{ route('categorias.index') }}">Gestionar categorías</a></li>
                    @endif

                    <li><a href="{{ route('usuarios.index') }}">Gestionar usuarios</a></li>
                    <li><a href="{{ route('proveedores.index') }}">Gestionar proveedores</a></li>
                    @if (Route::has('reportes.index'))
                        <li><a href="{{ route('reportes.index') }}">Consultar reportes</a></li>
                    @endif
                @endcan

                @if (Route::has('equipos.index'))
                    <li><a href="{{ route('equipos.index') }}">Consultar equipos</a></li>
                @endif

                @can('prestamos.registrar')
                    <li><a href="{{ route('prestamos.index') }}">Gestionar préstamos</a></li>
                @endcan

                <li><a href="{{ route('calendario.index') }}">Calendario de disponibilidad</a></li>
            </ul>
        </nav>

@endsection
