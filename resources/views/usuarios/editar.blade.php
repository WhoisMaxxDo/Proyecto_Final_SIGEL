@extends('layouts.sigel')

@section('titulo', 'Editar usuario')
@section('pagina', 'pagina-formulario')

@section('contenido')
    <h1>Editar usuario</h1>

    <p><a href="{{ route('usuarios.index') }}">Volver al listado</a></p>

    @error('general')
        <p class="aviso aviso-error" role="alert">{{ $message }}</p>
    @enderror

    <form method="POST" action="{{ route('usuarios.update', $usuario->id) }}">
        @csrf
        @method('PUT')

        @include('usuarios._formulario', ['usuario' => $usuario])

        <button type="submit">Guardar cambios</button>
    </form>
@endsection
