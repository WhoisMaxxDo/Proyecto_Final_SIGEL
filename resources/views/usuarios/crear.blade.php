@extends('layouts.sigel')

@section('titulo', 'Nuevo usuario')
@section('pagina', 'pagina-formulario')

@section('contenido')
    <h1>Nuevo usuario</h1>

    <p><a href="{{ route('usuarios.index') }}">Volver al listado</a></p>

    <form method="POST" action="{{ route('usuarios.store') }}">
        @csrf

        @include('usuarios._formulario')

        <button type="submit">Guardar</button>
    </form>
@endsection
