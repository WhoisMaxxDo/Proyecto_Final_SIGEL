<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Préstamos</title>
</head>
<body>
    <h1>Préstamos</h1>
    @if (session('mensaje'))
    <p>{{ session('mensaje') }}</p>
    @endif
    <a href="{{ route('prestamos.create') }}">Registrar préstamo</a>

    <table>
        <thead>
            <tr>
                <th>Número</th>
                <th>Persona</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($prestamos as $prestamo)
                <tr>
                    <td>{{ $prestamo->id }}</td>
                    <td>{{ $prestamo->usuario?->name ?? 'Usuario no disponible' }}</td>
                    <td>{{ $prestamo->fecha_inicio->format('d/m/Y H:i') }}</td>
                    <td>{{ $prestamo->fecha_fin->format('d/m/Y H:i') }}</td>
                    <td>{{ $prestamo->estado }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Todavía no hay préstamos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $prestamos->links() }}
</body>
</html>