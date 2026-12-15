@extends('layouts.sigel')

@section('titulo')
    {{ $equipo->nombre }}
@endsection

@section('contenido')
    <h1>{{ $equipo->nombre }}</h1>

    <p><a href="{{ route('equipos.index') }}">Volver a equipos</a></p>

    <dl>
        <dt>Código</dt>
        <dd>{{ $equipo->codigo }}</dd>

        <dt>Categoría</dt>
        <dd>{{ $equipo->categoria?->nombre }}</dd>

        <dt>Estado</dt>
        <dd><span class="estado estado-{{ $equipo->estado }}">{{ $equipo->estado }}</span></dd>
    </dl>

    @if (session('mensaje'))
        <p class="aviso" role="status">{{ session('mensaje') }}</p>
    @endif

    <section class="galeria" aria-labelledby="titulo-imagenes">
        <h2 id="titulo-imagenes">Imágenes</h2>

        @forelse ($imagenes as $imagen)
            <img src="{{ route('imagenes.show', $imagen->id) }}" alt="Imagen de {{ $equipo->nombre }}" loading="lazy">
        @empty
            <p>Este equipo no tiene imagenes.</p>
        @endforelse
    </section>

    @can('administrar')
        <form method="POST" action="{{ route('equipos.imagenes.store', $equipo->id) }}" enctype="multipart/form-data">
            @csrf

            <p>
                <label for="imagen">Agregar imagen</label>
                <input type="file" id="imagen" name="imagen" accept=".jpg,.jpeg,.png,.webp" required>
                <small>JPG, PNG o WebP. Máximo 2 MiB por imagen.</small>
                @error('imagen')
                    <span>{{ $message }}</span>
                @enderror
            </p>

            <button type="submit">Subir imagen</button>
        </form>
    @endcan
@endsection
