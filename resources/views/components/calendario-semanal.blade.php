@props(['dias'])

<x-tabla etiqueta="Disponibilidad semanal por equipo" clase="tabla-calendario">
    <caption>Disponibilidad semanal</caption>

    <thead>
        <tr>
            <th scope="col">Equipo</th>

            @foreach ($dias as $dia)
                <th scope="col">
                    <time datetime="{{ $dia->format('Y-m-d') }}">
                        {{ $dia->locale('es')->translatedFormat('D d/m') }}
                    </time>
                </th>
            @endforeach
        </tr>
    </thead>

    <tbody>
        {{ $slot }}
    </tbody>
</x-tabla>
