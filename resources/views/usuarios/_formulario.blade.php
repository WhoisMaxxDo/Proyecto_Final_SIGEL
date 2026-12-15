@php
    $usuario = $usuario ?? null;
    $esEdicion = $usuario !== null;
    $activoActual = $esEdicion ? ($usuario->activo ? '1' : '0') : '1';
@endphp

<p>
    <label for="name">Nombre</label>
    <input type="text" id="name" name="name" maxlength="255"
        value="{{ old('name', $usuario?->name) }}" required>
    @error('name')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="email">Correo</label>
    <input type="email" id="email" name="email" maxlength="255"
        value="{{ old('email', $usuario?->email) }}" required>
    @error('email')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="rol_id">Rol</label>
    <select id="rol_id" name="rol_id" required>
        <option value="">Seleccione un rol</option>
        @foreach ($roles as $rol)
            <option value="{{ $rol->id }}" @selected((string) old('rol_id', $usuario?->rol_id) === (string) $rol->id)>
                {{ $rol->nombre }}
            </option>
        @endforeach
    </select>
    @error('rol_id')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password"
        minlength="8" maxlength="72" autocomplete="new-password" @required(! $esEdicion)>
    @if ($esEdicion)
        <small>Dejala vacia para no cambiarla</small>
    @endif
    @error('password')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="password_confirmation">Confirmar contraseña</label>
    <input type="password" id="password_confirmation" name="password_confirmation"
        minlength="8" maxlength="72" autocomplete="new-password" @required(! $esEdicion)>
</p>

<p>
    <input type="hidden" name="activo" value="0">
    <label>
        <input type="checkbox" name="activo" value="1" @checked((string) old('activo', $activoActual) === '1')>
        Activo
    </label>
    @error('activo')
        <span>{{ $message }}</span>
    @enderror
</p>
