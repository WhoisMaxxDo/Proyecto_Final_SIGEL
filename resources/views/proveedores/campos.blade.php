@if ($errors->any())
    <ul class="aviso aviso-error" role="alert">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<p>
    <label for="nombre">Nombre</label>
    <input id="nombre" name="nombre" value="{{ old('nombre', $proveedor->nombre) }}" maxlength="150">
</p>

<p>
    <label for="correo">Correo</label>
    <input type="email" id="correo" name="correo" value="{{ old('correo', $proveedor->correo) }}" maxlength="254">
</p>

<p>
    <label for="telefono">Telefono</label>
    <input type="tel" id="telefono" name="telefono" value="{{ old('telefono', $proveedor->telefono) }}" maxlength="30">
</p>

<p>
    <label for="informacion">Informacion general</label>
    <textarea id="informacion" name="informacion" maxlength="2000">{{ old('informacion', $proveedor->informacion) }}</textarea>
</p>
