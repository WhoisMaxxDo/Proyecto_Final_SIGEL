@php
    $categoria = $categoria ?? null;
@endphp

<p>
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" maxlength="100"
        value="{{ old('nombre', $categoria?->nombre) }}" required>
    @error('nombre')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="dias_max_prestamo">Máximo de días de préstamo</label>
    <input type="number" id="dias_max_prestamo" name="dias_max_prestamo" min="1" max="3650" step="1"
        value="{{ old('dias_max_prestamo', $categoria?->dias_max_prestamo) }}" required>
    @error('dias_max_prestamo')
        <span>{{ $message }}</span>
    @enderror
</p>
