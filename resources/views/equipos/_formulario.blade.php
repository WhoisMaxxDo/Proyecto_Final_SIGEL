@php
    $equipo = $equipo ?? null;
@endphp

<p>
    <label for="codigo">Código</label>
    <input type="text" id="codigo" name="codigo" maxlength="50"
        value="{{ old('codigo', $equipo?->codigo) }}" required>
    @error('codigo')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" maxlength="150"
        value="{{ old('nombre', $equipo?->nombre) }}" required>
    @error('nombre')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="categoria_id">Categoría</label>
    <select id="categoria_id" name="categoria_id" required>
        <option value="">Seleccionar categoría</option>
        @foreach ($categorias as $categoria)
            <option value="{{ $categoria->id }}" @selected((string) old('categoria_id', $equipo?->categoria_id) === (string) $categoria->id)>
                {{ $categoria->nombre }}
            </option>
        @endforeach
    </select>
    @error('categoria_id')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="estado">Estado</label>
    <select id="estado" name="estado" required>
        @foreach ($estados as $estado)
            <option value="{{ $estado }}" @selected(old('estado', $equipo?->estado ?? 'disponible') === $estado)>
                {{ $estado }}
            </option>
        @endforeach
    </select>
    @error('estado')
        <span>{{ $message }}</span>
    @enderror
</p>
