<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel | SIGEL</title>
</head>
<body>
    <header>
        <h1>SIGEL</h1>
        <p>Gestión de préstamos de equipos de laboratorio</p>
    </header>

    <main>
        <h2>Bienvenido {{ $usuario->name }}</h2>

        <p>Rol: {{ $usuario->rol->nombre }}</p>

        <nav aria-label="Navegación principal">
            <ul>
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

        <x-cerrar-sesion />
    </main>
</body>
</html>
