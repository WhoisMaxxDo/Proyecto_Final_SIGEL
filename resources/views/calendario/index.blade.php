<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calendario de disponibilidad</title>
</head>
<body>
    <x-cerrar-sesion />

    <p><a href="{{ route('panel') }}">Volver al panel</a></p>

    <h1>Calendario de disponibilidad</h1>
    <form method="GET" action="{{ route('calendario.index') }}">
        <input type="hidden" name="semana" value="{{ $dias[0]->toDateString() }}">

        <label for="buscar">Nombre del equipo</label>
        <input type="text" id="buscar" name="buscar" value="{{ $buscar }}" maxlength="150">

        <button type="submit">Buscar</button>
    </form>
    <nav aria-label="Navegación del calendario">
        <a href="{{ route('calendario.index', ['semana' => $semanaAnterior, 'buscar' => $buscar]) }}">
            Semana anterior
        </a>

        <a href="{{ route('calendario.index', ['semana' => $semanaSiguiente, 'buscar' => $buscar]) }}">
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