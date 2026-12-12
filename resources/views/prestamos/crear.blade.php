<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Solicitar préstamo</title>
</head>
<body>
    <h1>Solicitar préstamo</h1>

    @if (session('mensaje'))
        <p>{{ session('mensaje') }}</p>
    @endif

    <form method="POST" action="{{ route('prestamos.store') }}">
        @csrf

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