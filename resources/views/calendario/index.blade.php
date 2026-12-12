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
    <x-calendario-semanal :dias="$dias" />
</body>
</html>