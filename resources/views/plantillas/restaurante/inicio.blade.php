<x-pagina :p="$p" :pagina="$pagina">
    <x-slot:menu>
        <li class="nav-item"><a class="nav-link" href="{{ $p->url('inicio', 'horario') }}">Horario y mapa</a></li>
        <li class="nav-item ms-lg-2"><a class="btn btn-principal" href="{{ $p->url('inicio', 'contacto') }}">Reservar mesa</a></li>
    </x-slot:menu>

    <section class="portada">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h1>Del muelle a la mesa, el mismo día</h1>
                    <p class="lead">Compramos en la lonja cada mañana y cocinamos lo que llega. Por eso la carta es corta y el pescado cambia a diario.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a class="btn btn-acento btn-lg" href="{{ $p->url('inicio', 'contacto') }}">Reservar mesa</a>
                        <a class="btn btn-outline-light btn-lg" href="{{ $p->url('carta') }}">Ver la carta</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img class="plato" src="{{ $p->recurso('plato.svg') }}" alt="Ilustración de un pescado entero con limón servido en un plato" width="520" height="520" fetchpriority="high">
                </div>
            </div>
        </div>
    </section>
    <div class="azulejos" aria-hidden="true"></div>

    <section class="seccion">
        <div class="container">
            <div class="row g-5 align-items-end mb-4">
                <div class="col-lg-7"><h2>Lo que más nos piden</h2></div>
                <div class="col-lg-5 text-lg-end"><a class="enlace" href="{{ $p->url('carta') }}">Ver la carta completa</a></div>
            </div>
            <div class="row g-4">
                <div class="col-md-4"><article class="especial especial-limon"><h3>Ceviche de la casa</h3><p>Pescado del día, limón, ají limo y camote glaseado.</p><strong>S/ 42</strong></article></div>
                <div class="col-md-4"><article class="especial especial-tomate"><h3>Arroz con mariscos</h3><p>Arroz meloso con calamar, conchas y langostinos.</p><strong>S/ 54</strong></article></div>
                <div class="col-md-4"><article class="especial especial-mar"><h3>Pescado a la brasa</h3><p>Pieza entera para dos, con papas y ensalada.</p><strong>S/ 96</strong></article></div>
            </div>
        </div>
    </section>

    <section class="seccion seccion-suave" id="horario">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <h2>Horario</h2>
                    <table class="table horario">
                        <tbody>
                            <tr><th scope="row">Lunes</th><td>Cerrado</td></tr>
                            <tr><th scope="row">Martes a sábado</th><td>12:30 a 23:00</td></tr>
                            <tr><th scope="row">Domingo</th><td>12:30 a 17:00</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-lg-5 offset-lg-1">
                    <h2>Cómo llegar</h2>
                    <p>Malecón de ejemplo 123, {{ $p->ciudad }}. Hay estacionamiento para bicicletas en la puerta y acceso sin escalones.</p>
                    <x-enlace-externo class="enlace" href="https://www.openstreetmap.org/">Abrir el mapa</x-enlace-externo>
                </div>
            </div>
        </div>
    </section>

    <section class="seccion" id="contacto">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5">
                    <h2>Reserva tu mesa</h2>
                    <p>Indica día, hora y número de personas. Te confirmamos por correo el mismo día.</p>
                    <p>Para grupos de más de ocho personas, llámanos al <a href="tel:{{ str_replace(' ', '', $p->telefono) }}">{{ $p->telefono }}</a>.</p>
                </div>
                <div class="col-lg-6 offset-lg-1"><x-formulario :p="$p" etiqueta="Día, hora y número de personas" boton="Pedir reserva" /></div>
            </div>
        </div>
    </section>
</x-pagina>
