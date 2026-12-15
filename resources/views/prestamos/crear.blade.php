<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Solicitar préstamo</title>
</head>
<body>
    <x-cerrar-sesion />

    <p><a href="{{ route('panel') }}">Volver al panel</a></p>

    <h1>Solicitar préstamo</h1>

    @if (session('mensaje'))
        <p>{{ session('mensaje') }}</p>
    @endif
    @error('prestamo')
        <p>{{ $message }}</p>
    @enderror

    <form method="POST" action="{{ route('prestamos.store') }}">
        @csrf
        <p>
            <label for="usuario_id">Persona que recibe los equipos</label>
            <select id="usuario_id" name="usuario_id">
                <option value="">Seleccioná una persona</option>
                @foreach ($usuarios ?? [] as $usuario)
                    <option value="{{ $usuario->id }}"
                            @selected(old('usuario_id') === (string) $usuario->id)>
                        {{ $usuario->name }}
                    </option>
                @endforeach
            </select>

            @error('usuario_id')
                <span>{{ $message }}</span>
            @enderror
        </p>

        <fieldset>
            <legend>Equipos para reservar</legend>

            @forelse ($equipos ?? [] as $equipo)
                <label>
                    <input type="checkbox" name="equipo_ids[]" value="{{ $equipo->id }}"
                        @checked(in_array((string) $equipo->id, (array) old('equipo_ids', []), true))>
                    {{ $equipo->nombre }}
                </label>
            @empty
                <p>No hay equipos para seleccionar.</p>
            @endforelse

            @error('equipo_ids')
                <p>{{ $message }}</p>
            @enderror

            @error('equipo_ids.*')
                <p>{{ $message }}</p>
            @enderror
        </fieldset>
        <p>
            <label for="fecha_inicio">Fecha y hora de inicio</label>
            <input type="datetime-local" id="fecha_inicio" name="fecha_inicio"
                value="{{ old('fecha_inicio') }}">
            @error('fecha_inicio')
                <span>{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="fecha_fin">Fecha y hora de fin</label>
            <input type="datetime-local" id="fecha_fin" name="fecha_fin"
                value="{{ old('fecha_fin') }}">
            @error('fecha_fin')
                <span>{{ $message }}</span>
            @enderror
        </p>

        <button type="submit">Verificar fechas</button>
    </form>
</body>
</html>