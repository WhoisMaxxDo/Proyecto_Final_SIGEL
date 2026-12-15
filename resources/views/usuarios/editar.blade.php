<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar usuario</title>
</head>
<body>
    <x-cerrar-sesion />

    <h1>Editar usuario</h1>

    <p><a href="{{ route('usuarios.index') }}">Volver al listado</a></p>

    @error('general')
        <p>{{ $message }}</p>
    @enderror

    <form method="POST" action="{{ route('usuarios.update', $usuario->id) }}">
        @csrf
        @method('PUT')

        @include('usuarios._formulario', ['usuario' => $usuario])

        <button type="submit">Guardar cambios</button>
    </form>
</body>
</html>
