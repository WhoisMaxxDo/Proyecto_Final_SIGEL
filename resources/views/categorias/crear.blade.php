@extends('layouts.sigel')

@section('titulo', 'Crear categoría')
@section('pagina', 'pagina-formulario')

@section('contenido')
    <h1>Crear categoría</h1>

    <p><a href="{{ route('categorias.index') }}">Volver al listado</a></p>

    <form method="POST" action="{{ route('categorias.store') }}">
        @csrf

        @include('categorias._formulario')

        <button type="submit">Guardar</button>
    </form>
@endsection
