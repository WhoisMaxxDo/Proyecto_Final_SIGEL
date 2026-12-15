<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Préstamos</title>
</head>
<body>
    <x-cerrar-sesion />

    <p><a href="{{ route('panel') }}">Volver al panel</a></p>

    <h1>Préstamos</h1>
    @if (session('mensaje'))
        <p>{{ session('mensaje') }}</p>
    @endif

    @error('prestamo')
        <p>{{ $message }}</p>
    @enderror

    <a href="{{ route('prestamos.create') }}">Registrar préstamo</a>

    <table>
        <thead>
            <tr>
                <th>Número</th>
                <th>Persona</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Estado</th>
                <th>Acciones</th>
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
                    <td>
                        @if ($aprobables[$prestamo->id])
                            <form method="POST" action="{{ route('prestamos.aprobar', ['prestamo' => $prestamo->id]) }}">
                                @csrf
                                <button type="submit">Aprobar</button>
                            </form>
                        @endif
                        @if ($entregables[$prestamo->id])
                            <form method="POST" action="{{ route('prestamos.entregar', ['prestamo' => $prestamo->id]) }}">
                                @csrf
                                <button type="submit">Entregar</button>
                            </form>
                        @endif
                        @if ($devolvibles[$prestamo->id])
                            <form method="POST" action="{{ route('prestamos.devolver', ['prestamo' => $prestamo->id]) }}">
                                @csrf
                                <button type="submit">Devolver</button>
                            </form>
                        @endif
                        @if ($cancelables[$prestamo->id])
                            <form method="POST" action="{{ route('prestamos.cancelar', ['prestamo' => $prestamo->id]) }}">
                                @csrf
                                <button type="submit">Cancelar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Todavía no hay préstamos registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $prestamos->links() }}
</body>
</html>