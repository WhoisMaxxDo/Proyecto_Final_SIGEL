@extends('layouts.sigel')

@section('titulo', 'Agregar proveedor')
@section('pagina', 'pagina-formulario')

@section('contenido')
    <h1>Agregar proveedor</h1>

    <form method="POST" action="{{ route('proveedores.store') }}">
        @csrf
        @include('proveedores.campos')
        <button type="submit">Guardar</button>
    </form>

    <a href="{{ route('proveedores.index') }}">Volver a la lista</a>
@endsection
