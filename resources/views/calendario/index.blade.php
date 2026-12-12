<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calendario de disponibilidad</title>
</head>
<body>
    <h1>Calendario de disponibilidad</h1>
    <nav aria-label="Navegación del calendario">
        <a href="{{ route('calendario.index', ['semana' => $semanaAnterior]) }}">
            Semana anterior
        </a>

        <a href="{{ route('calendario.index', ['semana' => $semanaSiguiente]) }}">
            Semana siguiente
        </a>
    </nav>
    <x-calendario-semanal :dias="$dias">
        @forelse ($filas ?? [] as $fila)
            <tr>
                <th scope="row">{{ $fila['nombre'] }}</th>

                @foreach ($dias as $dia)
                    <td>{{ $fila['ocupacion'][$dia->toDateString()] ? 'Ocupado' : 'Libre' }}</td>
                @endforeach
            </tr>
        @empty
            <tr>
                <td colspan="{{ count($dias) + 1 }}">No hay equipos para mostrar.</td>
            </tr>
        @endforelse
    </x-calendario-semanal>
</body>
</html>