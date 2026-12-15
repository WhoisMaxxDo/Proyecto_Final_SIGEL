@extends('layouts.sigel')

@section('titulo', 'Editar equipo')
@section('pagina', 'pagina-formulario')

@section('contenido')
    <h1>Editar equipo</h1>

    <p><a href="{{ route('equipos.index') }}">Volver al listado</a></p>

    @error('general')
        <p>{{ $message }}</p>
    @enderror

    @error('version')
        <p>{{ $message }}</p>
    @enderror

    <form method="POST" action="{{ route('equipos.update', $equipo->id) }}">
        @csrf
        @method('PUT')

        <input type="hidden" name="version" value="{{ old('version', $equipo->version) }}">

        @include('equipos._formulario', ['equipo' => $equipo])

        <button type="submit">Guardar cambios</button>
    </form>
@endsection
