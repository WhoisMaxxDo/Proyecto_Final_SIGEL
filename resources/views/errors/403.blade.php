@extends('layouts.sigel')

@section('titulo', 'Acceso denegado')
@section('pagina', 'pagina-acceso')

@section('contenido')
    <p class="sobre-titulo">Error 403</p>
    <h1>Acceso denegado</h1>

    <p>No tiene permiso para acceder a esta página.</p>

    <p><a href="{{ url('/') }}">Volver al panel</a></p>
@endsection
