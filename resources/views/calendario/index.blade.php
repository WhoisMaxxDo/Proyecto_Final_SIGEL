@extends('layouts.sigel')

@section('titulo', 'Calendario de disponibilidad')

@section('contenido')
    <h1>Calendario de disponibilidad</h1>
    <p class="descripcion">Consultá la disponibilidad de los equipos de lunes a domingo.</p>
    <form method="GET" action="{{ route('calendario.index') }}">
        <input type="hidden" name="semana" value="{{ $dias[0]->toDateString() }}">

        <label for="buscar">Nombre del equipo</label>
        <input type="text" id="buscar" name="buscar" value="{{ $buscar }}" maxlength="150">

        <button type="submit">Buscar</button>
    </form>
    <nav class="semanas" aria-label="Navegación del calendario">
        <a href="{{ route('calendario.index', ['semana' => $semanaAnterior, 'buscar' => $buscar]) }}">
            <span aria-hidden="true">‹</span> Semana anterior
        </a>

        <strong>{{ $dias[0]->format('d/m/Y') }} – {{ $dias[6]->format('d/m/Y') }}</strong>

        <a href="{{ route('calendario.index', ['semana' => $semanaSiguiente, 'buscar' => $buscar]) }}">
            Semana siguiente <span aria-hidden="true">›</span>
        </a>
    </nav>
    <div class="leyenda">
        <span class="estado estado-libre">Libre</span>
        <span class="estado estado-ocupado">Ocupado</span>
    </div>
    <x-calendario-semanal :dias="$dias">
        @forelse ($filas ?? [] as $fila)
            <tr>
                <th scope="row">{{ $fila['nombre'] }}</th>

                @foreach ($dias as $dia)
                    <td class="{{ $fila['ocupacion'][$dia->toDateString()] ? 'dia-ocupado' : 'dia-libre' }}">
                        {{ $fila['ocupacion'][$dia->toDateString()] ? 'Ocupado' : 'Libre' }}
                    </td>
                @endforeach
            </tr>
        @empty
            <tr>
                <td colspan="{{ count($dias) + 1 }}">No hay equipos para mostrar.</td>
            </tr>
        @endforelse
    </x-calendario-semanal>
@endsection
