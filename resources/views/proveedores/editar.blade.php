<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar proveedor</title>
</head>
<body>
    <h1>Editar proveedor</h1>

    <form method="POST" action="{{ route('proveedores.update', ['proveedor' => $proveedor->id]) }}">
        @csrf
        @method('PUT')
        @include('proveedores.campos')

        <button type="submit">Guardar cambios</button>
    </form>

    <a href="{{ route('proveedores.index') }}">Volver a la lista</a>
</body>
</html>