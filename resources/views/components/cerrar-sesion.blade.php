<form method="POST" action="{{ route('logout') }}">
    @csrf
    <span>{{ auth()->user()->name }}</span>
    <button type="submit">Cerrar sesión</button>
</form>
