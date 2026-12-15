@extends('layouts.sigel')

@section('titulo', 'Proveedores')

@section('contenido')
    <h1>Proveedores</h1>
    @if (session('mensaje'))
        <p class="aviso" role="status">{{ session('mensaje') }}</p>
    @endif

    <a class="boton" href="{{ route('proveedores.create') }}">Agregar proveedor</a>

    <x-tabla etiqueta="Listado de proveedores">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Telefono</th>
                <th>Informacion</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($proveedores as $proveedor)
                <tr>
                    <td>{{ $proveedor->nombre }}</td>
                    <td>{{ $proveedor->correo ?? 'Sin correo' }}</td>
                    <td>{{ $proveedor->telefono ?? 'Sin telefono' }}</td>
                    <td>{{ $proveedor->informacion ?? 'Sin informacion' }}</td>
                    <td>
                        <a href="{{ route('proveedores.edit', ['proveedor' => $proveedor->id]) }}">Editar</a>

                        <form method="POST" action="{{ route('proveedores.destroy', ['proveedor' => $proveedor->id]) }}">
                            @csrf
                            @method('DELETE')

                            <button class="boton-peligro" type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Todavia no hay proveedores registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </x-tabla>

    {{ $proveedores->links('components.paginacion-simple') }}
@endsection
