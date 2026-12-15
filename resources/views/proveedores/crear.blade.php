<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar proveedor</title>
</head>
<body>
    <h1>Agregar proveedor</h1>

    <form method="POST" action="{{ route('proveedores.store') }}">
        @csrf
        @include('proveedores.campos')
        <button type="submit">Guardar</button>
    </form>

    <a href="{{ route('proveedores.index') }}">Volver a la lista</a>
</body>
</html>