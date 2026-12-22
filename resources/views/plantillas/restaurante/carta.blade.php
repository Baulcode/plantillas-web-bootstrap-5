@php
    $carta = [
        'Para empezar' => [
            ['Ceviche de la casa', 'Pescado del día, limón, ají limo y camote', 42, 'pescado'],
            ['Causa de cangrejo', 'Papa amarilla, palta y mayonesa de la casa', 34, 'crustáceos, huevo'],
            ['Conchas a la parmesana', 'Seis piezas gratinadas', 38, 'moluscos, lácteos'],
            ['Ensalada de tomates', 'Tomate, cebolla encurtida y albahaca', 24, null],
        ],
        'Arroces y pastas' => [
            ['Arroz con mariscos', 'Calamar, conchas y langostinos', 54, 'moluscos, crustáceos'],
            ['Arroz negro', 'Tinta de calamar y alioli', 52, 'moluscos, huevo'],
            ['Tallarines con almejas', 'Ajo, vino blanco y perejil', 46, 'gluten, moluscos'],
        ],
        'A la brasa' => [
            ['Pescado entero para dos', 'Según la compra del día, con papas y ensalada', 96, 'pescado'],
            ['Pulpo con papas', 'Pimentón ahumado y aceite de oliva', 58, 'moluscos'],
            ['Verduras de estación', 'Con salsa de ají y maní', 36, 'frutos secos'],
        ],
        'Postres' => [
            ['Suspiro de limón', 'Merengue y crema de limón', 20, 'huevo, lácteos'],
            ['Flan de coco', 'Con caramelo salado', 18, 'huevo, lácteos'],
            ['Fruta del mercado', 'Cortada al momento', 16, null],
        ],
    ];
@endphp
<x-pagina :p="$p" :pagina="$pagina">
    <x-slot:menu>
        <li class="nav-item"><a class="nav-link" href="{{ $p->url('inicio', 'horario') }}">Horario y mapa</a></li>
        <li class="nav-item ms-lg-2"><a class="btn btn-principal" href="{{ $p->url('inicio', 'contacto') }}">Reservar mesa</a></li>
    </x-slot:menu>

    <div class="azulejos" aria-hidden="true"></div>
    <section class="seccion">
        <div class="container">
            <h1>La carta</h1>
            <p class="lead">Precios en soles, impuestos incluidos. Si tienes alguna alergia, avísanos antes de pedir.</p>
            <div class="row gx-5">
                @foreach ($carta as $grupo => $platos)
                    <section class="col-lg-6 mt-5">
                        <h2>{{ $grupo }}</h2>
                        <ul class="list-unstyled platos">
                            @foreach ($platos as [$nombre, $detalle, $precio, $alergenos])
                                <li>
                                    <div class="d-flex justify-content-between gap-3"><h3>{{ $nombre }}</h3><span class="precio">S/ {{ $precio }}</span></div>
                                    <p>{{ $detalle }}@if ($alergenos)<span class="alergenos">Contiene {{ $alergenos }}</span>@endif</p>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>
            <a class="btn btn-principal btn-lg mt-5" href="{{ $p->url('inicio', 'contacto') }}">Reservar mesa</a>
        </div>
    </section>
</x-pagina>
