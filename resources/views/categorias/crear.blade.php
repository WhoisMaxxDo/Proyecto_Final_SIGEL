<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear categoría</title>
</head>
<body>
    <x-cerrar-sesion />

    <h1>Crear categoría</h1>

    <p><a href="{{ route('categorias.index') }}">Volver al listado</a></p>

    <form method="POST" action="{{ route('categorias.store') }}">
        @csrf

        @include('categorias._formulario')

        <button type="submit">Guardar</button>
    </form>
</body>
</html>
