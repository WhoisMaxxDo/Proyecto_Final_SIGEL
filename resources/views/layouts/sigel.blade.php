<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') | SIGEL</title>
    <link rel="stylesheet" href="{{ asset('css/sigel.css') }}">
</head>
<body class="sigel @yield('pagina')">
    <a class="saltar-contenido" href="#contenido">Ir al contenido</a>

    <header class="barra-superior">
        <div class="barra-interior">
            <a class="marca" href="{{ url('/') }}">
                <span class="marca-icono" aria-hidden="true">S</span>
                <span>
                    <strong>SIGEL</strong>
                    <small>Gestión de equipos de laboratorio</small>
                </span>
            </a>

            @auth
                <nav class="barra-acciones" aria-label="Navegación general">
                    <a href="{{ route('panel') }}">Panel principal</a>
                    <x-cerrar-sesion />
                </nav>
            @endauth
        </div>
    </header>

    <main class="contenido" id="contenido" tabindex="-1">
        @yield('contenido')
    </main>
</body>
</html>
