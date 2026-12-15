<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proveedores</title>
</head>
<body>
    <h1>Proveedores</h1>
    @if (session('mensaje'))
        <p>{{ session('mensaje') }}</p>
    @endif

    <a href="{{ route('proveedores.create') }}">Agregar proveedor</a>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Telefono</th>
                <th>Informacion</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($proveedores as $proveedor)
                <tr>
                    <td>{{ $proveedor->nombre }}</td>
                    <td>{{ $proveedor->correo ?? 'Sin correo' }}</td>
                    <td>{{ $proveedor->telefono ?? 'Sin telefono' }}</td>
                    <td>{{ $proveedor->informacion ?? 'Sin informacion' }}</td>
                    <td>
                        <a href="{{ route('proveedores.edit', ['proveedor' => $proveedor->id]) }}">Editar</a>

                        <form method="POST" action="{{ route('proveedores.destroy', ['proveedor' => $proveedor->id]) }}">
                            @csrf
                            @method('DELETE')

                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Todavia no hay proveedores registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $proveedores->links() }}
</body>
</html>