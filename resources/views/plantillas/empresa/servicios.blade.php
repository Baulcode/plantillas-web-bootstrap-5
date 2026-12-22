@php
    $planes = [
        ['Inicial', 'Para negocios que recién empiezan', '180', ['Hasta 30 comprobantes al mes', 'Declaración mensual', 'Consultas por correo'], false],
        ['Pyme', 'Para empresas con personal', '390', ['Hasta 150 comprobantes al mes', 'Planilla de hasta 10 personas', 'Resumen financiero mensual', 'Consultas por teléfono'], true],
        ['Empresa', 'Para operaciones con más movimiento', '790', ['Comprobantes sin límite', 'Planilla de hasta 40 personas', 'Flujo de caja proyectado', 'Reunión mensual con tu contador'], false],
    ];
    $preguntas = [
        ['¿Puedo cambiar de plan?', 'Sí. El cambio se aplica desde el mes siguiente y no tiene costo.'],
        ['¿Qué pasa si tengo meses atrasados?', 'Los revisamos primero y te damos un presupuesto aparte antes de empezar.'],
        ['¿Necesito un sistema de facturación?', 'No para empezar. Si ya usas uno, trabajamos con los archivos que exporta.'],
    ];
@endphp
<x-pagina :p="$p" :pagina="$pagina">
    <x-slot:menu>
        <li class="nav-item"><a class="nav-link" href="{{ $p->url('inicio', 'proceso') }}">Cómo trabajamos</a></li>
        <li class="nav-item ms-lg-2"><a class="btn btn-principal" href="{{ $p->url('inicio', 'contacto') }}">Agendar reunión</a></li>
    </x-slot:menu>

    <section class="seccion pb-0">
        <div class="container">
            <h1>Servicios contables con precio fijo</h1>
            <p class="lead col-lg-7">Elige según tu volumen de comprobantes y el tamaño de tu equipo. Los precios son mensuales, en soles y sin impuestos.</p>
        </div>
    </section>

    <section class="seccion" aria-label="Planes">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                @foreach ($planes as [$nombre, $para, $precio, $incluye, $destacado])
                    <div class="col-lg-4">
                        <article @class(['plan h-100', 'plan-destacado' => $destacado])>
                            <h2 class="h4">{{ $nombre }}</h2>
                            <p>{{ $para }}</p>
                            <p class="precio">S/ {{ $precio }}<small> al mes</small></p>
                            <ul class="list-unstyled">
                                @foreach ($incluye as $punto)
                                    <li><i class="bi bi-check2" aria-hidden="true"></i>{{ $punto }}</li>
                                @endforeach
                            </ul>
                            <a class="btn {{ $destacado ? 'btn-acento' : 'btn-outline-dark' }} mt-auto" href="{{ $p->url('inicio', 'contacto') }}">Elegir {{ $nombre }}</a>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="seccion seccion-suave">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4"><h2>Preguntas frecuentes</h2></div>
                <div class="col-lg-8">
                    <div class="accordion accordion-flush" id="preguntas">
                        @foreach ($preguntas as [$pregunta, $respuesta])
                            <div class="accordion-item">
                                <h3 class="accordion-header">
                                    <button @class(['accordion-button', 'collapsed' => ! $loop->first]) type="button" data-bs-toggle="collapse" data-bs-target="#p{{ $loop->index }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="p{{ $loop->index }}">{{ $pregunta }}</button>
                                </h3>
                                <div id="p{{ $loop->index }}" @class(['accordion-collapse collapse', 'show' => $loop->first]) data-bs-parent="#preguntas"><div class="accordion-body">{{ $respuesta }}</div></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-pagina>
