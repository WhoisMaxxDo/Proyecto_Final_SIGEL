@extends('layouts.sigel')

@section('titulo', 'Reportes')

@section('contenido')
    <h1>Reportes</h1>

    <p><a href="{{ route('panel') }}">Volver al panel</a></p>

    <ul class="menu-reportes">
        <li>
            <a href="{{ route('reportes.prestados') }}">Equipos más prestados</a>:
            préstamos entregados o devueltos cuya fecha de inicio pertenece al rango seleccionado.
        </li>
        <li>
            <a href="{{ route('reportes.solicitados') }}">Equipos más solicitados</a>:
            todos los préstamos registrados en el rango, incluidos los cancelados.
        </li>
        <li>
            <a href="{{ route('reportes.reservados') }}">Equipos reservados por usuario</a>:
            préstamos no cancelados en el rango, agrupados por la persona que recibe y el equipo.
        </li>
    </ul>
@endsection
