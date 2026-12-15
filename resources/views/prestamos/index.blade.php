@extends('layouts.sigel')

@section('titulo', 'Préstamos')

@section('contenido')
    <h1>Préstamos</h1>
    @if (session('mensaje'))
        <p class="aviso" role="status">{{ session('mensaje') }}</p>
    @endif

    @error('prestamo')
        <p class="aviso aviso-error" role="alert">{{ $message }}</p>
    @enderror

    <a class="boton" href="{{ route('prestamos.create') }}">Registrar préstamo</a>

    <x-tabla etiqueta="Listado de préstamos">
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
                    <td><span class="estado estado-{{ $prestamo->estado }}">{{ $prestamo->estado }}</span></td>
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
                                <button class="boton-peligro" type="submit">Cancelar</button>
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
    </x-tabla>

    {{ $prestamos->links('components.paginacion-simple') }}
@endsection
