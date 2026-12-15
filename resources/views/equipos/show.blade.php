<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $equipo->nombre }}</title>
</head>
<body>
    <x-cerrar-sesion />

    <h1>{{ $equipo->nombre }}</h1>

    <p><a href="{{ route('equipos.index') }}">Volver a equipos</a></p>

    <dl>
        <dt>Código</dt>
        <dd>{{ $equipo->codigo }}</dd>

        <dt>Categoría</dt>
        <dd>{{ $equipo->categoria?->nombre }}</dd>

        <dt>Estado</dt>
        <dd>{{ $equipo->estado }}</dd>
    </dl>

    <section aria-labelledby="titulo-imagenes">
        <h2 id="titulo-imagenes">Imágenes</h2>

        @if ($imagenes->isEmpty())
            <p>Este equipo no tiene imagenes.</p>
        @endif
    </section>
</body>
</html>
