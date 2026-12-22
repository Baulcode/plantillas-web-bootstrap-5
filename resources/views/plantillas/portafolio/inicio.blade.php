@php
    $trabajos = [
        ['kilometro.svg', 'Kilómetro', 'App de rutas en bicicleta', 'Rediseño completo', true],
        ['monedero.svg', 'Monedero', 'Panel de gastos compartidos', 'Diseño y front-end', false],
        ['onda.svg', 'Onda', 'Reproductor de pódcast', 'Sistema de diseño', false],
    ];
@endphp
<x-pagina :p="$p" :pagina="$pagina">
    <x-slot:menu>
        <li class="nav-item"><a class="nav-link" href="{{ $p->url('inicio', 'contacto') }}">Contacto</a></li>
        <li class="nav-item"><button class="btn btn-tema" type="button" data-cambiar-tema aria-pressed="false" aria-label="Tema oscuro"><i class="bi bi-circle-half" aria-hidden="true"></i></button></li>
    </x-slot:menu>

    <section class="portada">
        <div class="container">
            <h1>Diseño interfaces que se entienden <span class="marca">sin manual</span></h1>
            <div class="row mt-4 mt-lg-5">
                <div class="col-lg-6 offset-lg-6">
                    <p class="lead">Soy Vera, diseñadora de producto en {{ $p->ciudad }}. Trabajo desde la primera entrevista con usuarios hasta el HTML y CSS que llega a producción.</p>
                    <a class="btn btn-principal btn-lg" href="{{ $p->url('inicio', 'contacto') }}">Cuéntame tu proyecto</a>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-5" aria-labelledby="trabajos">
        <div class="container">
            <h2 id="trabajos" class="mb-4">Trabajos recientes</h2>
            <div class="row g-4 g-lg-5">
                @foreach ($trabajos as [$imagen, $nombre, $que, $rol, $caso])
                    <div class="{{ $loop->first ? 'col-12' : 'col-md-6' }}">
                        <article class="trabajo">
                            <img src="{{ $p->recurso($imagen) }}" alt="Pantallas de {{ $nombre }}, {{ lcfirst($que) }}" width="{{ $loop->first ? 1200 : 600 }}" height="{{ $loop->first ? 520 : 440 }}" @unless ($loop->first) loading="lazy" @endunless>
                            <div class="d-flex flex-wrap justify-content-between gap-2 mt-3">
                                <h3>@if ($caso)<a class="stretched-link" href="{{ $p->url('proyecto') }}">{{ $nombre }}</a>@else{{ $nombre }}@endif</h3>
                                <p class="mb-0">{{ $que }}. {{ $rol }}</p>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="seccion">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6"><h2>En qué te puedo ayudar</h2></div>
                <div class="col-lg-6">
                    <dl class="ayuda">
                        <dt>Diseño de producto</dt><dd>Flujos, prototipos y pruebas con usuarios antes de programar.</dd>
                        <dt>Sistemas de diseño</dt><dd>Componentes, tokens y documentación para que tu equipo avance solo.</dd>
                        <dt>Front-end</dt><dd>HTML, CSS y JavaScript accesibles, con Bootstrap o desde cero.</dd>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    <section class="contacto" id="contacto">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <h2>¿Trabajamos juntos?</h2>
                    <p class="lead">Escríbeme con el plazo y el presupuesto aproximado. Respondo en dos días hábiles.</p>
                </div>
                <div class="col-lg-6"><x-formulario :p="$p" etiqueta="Sobre tu proyecto" boton="Enviar mensaje" /></div>
            </div>
        </div>
    </section>
</x-pagina>
