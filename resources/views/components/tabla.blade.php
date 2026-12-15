@props(['etiqueta', 'clase' => ''])

<div class="tabla-contenedor" role="region" aria-label="{{ $etiqueta }}" tabindex="0">
    <table class="{{ $clase }}">
        {{ $slot }}
    </table>
</div>
