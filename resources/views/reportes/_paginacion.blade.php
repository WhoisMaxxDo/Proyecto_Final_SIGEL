<nav aria-label="Paginación del reporte">
    @if ($filas->onFirstPage())
        <span>Anterior</span>
    @else
        <a href="{{ $filas->previousPageUrl() }}">Anterior</a>
    @endif

    <span>Página {{ $filas->currentPage() }} de {{ $filas->lastPage() }}</span>

    @if ($filas->hasMorePages())
        <a href="{{ $filas->nextPageUrl() }}">Siguiente</a>
    @else
        <span>Siguiente</span>
    @endif
</nav>
