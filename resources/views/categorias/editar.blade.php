<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar categoría</title>
</head>
<body>
    <x-cerrar-sesion />

    <h1>Editar categoría</h1>

    <p><a href="{{ route('categorias.index') }}">Volver al listado</a></p>

    <form method="POST" action="{{ route('categorias.update', $categoria->id) }}">
        @csrf
        @method('PUT')

        @include('categorias._formulario', ['categoria' => $categoria])

        <button type="submit">Guardar cambios</button>
    </form>
</body>
</html>
