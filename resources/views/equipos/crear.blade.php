<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear equipo</title>
</head>
<body>
    <x-cerrar-sesion />

    <h1>Crear equipo</h1>

    <p><a href="{{ route('equipos.index') }}">Volver al listado</a></p>

    @error('general')
        <p>{{ $message }}</p>
    @enderror

    <form method="POST" action="{{ route('equipos.store') }}">
        @csrf

        @include('equipos._formulario')

        <button type="submit">Guardar</button>
    </form>
</body>
</html>
