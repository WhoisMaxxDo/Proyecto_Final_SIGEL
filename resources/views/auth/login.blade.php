<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
</head>
<body>
    <h1>Iniciar sesión</h1>

    @if (session('mensaje'))
        <p>{{ session('mensaje') }}</p>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <p>
            <label for="email">Correo</label>
            <input type="email" id="email" name="email"
                value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')
                <span>{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password"
                required autocomplete="current-password">
            @error('password')
                <span>{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Recordarme
            </label>
        </p>

        <button type="submit">Ingresar</button>
    </form>
</body>
</html>
