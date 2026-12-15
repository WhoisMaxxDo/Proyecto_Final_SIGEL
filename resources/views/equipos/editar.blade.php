<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar equipo</title>
</head>
<body>
    <x-cerrar-sesion />

    <h1>Editar equipo</h1>

    <p><a href="{{ route('equipos.index') }}">Volver al listado</a></p>

    @error('general')
        <p>{{ $message }}</p>
    @enderror

    @error('version')
        <p>{{ $message }}</p>
    @enderror

    <form method="POST" action="{{ route('equipos.update', $equipo->id) }}">
        @csrf
        @method('PUT')

        <input type="hidden" name="version" value="{{ old('version', $equipo->version) }}">

        @include('equipos._formulario', ['equipo' => $equipo])

        <button type="submit">Guardar cambios</button>
    </form>
</body>
</html>
