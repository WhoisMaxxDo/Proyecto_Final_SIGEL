@extends('layouts.sigel')

@section('titulo', 'Crear equipo')
@section('pagina', 'pagina-formulario')

@section('contenido')
    <h1>Crear equipo</h1>

    <p><a href="{{ route('equipos.index') }}">Volver al listado</a></p>

    @error('general')
        <p class="aviso aviso-error" role="alert">{{ $message }}</p>
    @enderror

    <form method="POST" action="{{ route('equipos.store') }}">
        @csrf

        @include('equipos._formulario')

        <button type="submit">Guardar</button>
    </form>
@endsection
