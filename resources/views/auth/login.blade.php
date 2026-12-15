@extends('layouts.sigel')

@section('titulo', 'Iniciar sesión')
@section('pagina', 'pagina-acceso')

@section('contenido')
    <h1>Iniciar sesión</h1>
    <p class="descripcion">Ingresá con tu cuenta para usar el sistema de préstamos.</p>

    @if (session('mensaje'))
        <p class="aviso" role="status">{{ session('mensaje') }}</p>
    @endif

    @if ($errors->any())
        <p class="aviso aviso-error" role="alert">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <p>
            <label for="email">Correo</label>
            <input type="email" id="email" name="email"
                value="{{ old('email') }}" required autofocus autocomplete="username">
        </p>

        <p>
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password"
                required autocomplete="current-password">
        </p>

        <p>
            <label>
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Recordarme
            </label>
        </p>

        <button type="submit">Ingresar</button>
    </form>
@endsection
