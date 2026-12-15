<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo usuario</title>
</head>
<body>
    <x-cerrar-sesion />

    <h1>Nuevo usuario</h1>

    <p><a href="{{ route('usuarios.index') }}">Volver al listado</a></p>

    <form method="POST" action="{{ route('usuarios.store') }}">
        @csrf

        @include('usuarios._formulario')

        <button type="submit">Guardar</button>
    </form>
</body>
</html>
