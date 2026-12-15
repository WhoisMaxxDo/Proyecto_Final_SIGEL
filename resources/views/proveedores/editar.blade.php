@extends('layouts.sigel')

@section('titulo', 'Editar proveedor')
@section('pagina', 'pagina-formulario')

@section('contenido')
    <h1>Editar proveedor</h1>

    <form method="POST" action="{{ route('proveedores.update', ['proveedor' => $proveedor->id]) }}">
        @csrf
        @method('PUT')
        @include('proveedores.campos')

        <button type="submit">Guardar cambios</button>
    </form>

    <a href="{{ route('proveedores.index') }}">Volver a la lista</a>
@endsection
