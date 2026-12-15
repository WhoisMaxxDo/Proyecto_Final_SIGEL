@extends('layouts.sigel')

@section('titulo', 'Editar categoría')
@section('pagina', 'pagina-formulario')

@section('contenido')
    <h1>Editar categoría</h1>

    <p><a href="{{ route('categorias.index') }}">Volver al listado</a></p>

    <form method="POST" action="{{ route('categorias.update', $categoria->id) }}">
        @csrf
        @method('PUT')

        @include('categorias._formulario', ['categoria' => $categoria])

        <button type="submit">Guardar cambios</button>
    </form>
@endsection
