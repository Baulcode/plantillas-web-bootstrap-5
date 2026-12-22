<x-pagina :p="$p" :pagina="$pagina">
    <x-slot:menu>
        <li class="nav-item"><a class="nav-link" href="{{ $p->url('inicio', 'proceso') }}">Cómo trabajamos</a></li>
        <li class="nav-item ms-lg-2"><a class="btn btn-principal" href="{{ $p->url('inicio', 'contacto') }}">Agendar reunión</a></li>
    </x-slot:menu>

    <section class="portada">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h1>Cierra cada mes con las cuentas claras</h1>
                    <p class="lead">Llevamos la contabilidad, las planillas y los impuestos de tu pyme. Tú recibes un resumen que se entiende y sabes cuánto debes pagar y cuándo.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a class="btn btn-acento btn-lg" href="{{ $p->url('inicio', 'contacto') }}">Agendar reunión</a>
                        <a class="btn btn-outline-light btn-lg" href="{{ $p->url('servicios') }}">Ver servicios</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="cierre" role="img" aria-label="Ejemplo de cierre mensual con cuatro tareas, tres de ellas terminadas">
                        <div class="d-flex justify-content-between align-items-baseline mb-3">
                            <strong class="fs-5">Cierre de marzo</strong><span>3 de 4 listas</span>
                        </div>
                        <div class="cierre-barra mb-4"><span></span></div>
                        <ul class="list-unstyled mb-0">
                            <li class="hecha"><i class="bi bi-check-circle-fill"></i>Facturas registradas<span>4 abr</span></li>
                            <li class="hecha"><i class="bi bi-check-circle-fill"></i>Bancos conciliados<span>6 abr</span></li>
                            <li class="hecha"><i class="bi bi-check-circle-fill"></i>Planilla enviada<span>8 abr</span></li>
                            <li><i class="bi bi-circle"></i>Declaración mensual<span>vence 15 abr</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="seccion">
        <div class="container">
            <h2>Un solo equipo para tus números</h2>
            <div class="row g-4 mt-2">
                <div class="col-lg-6">
                    <article class="bloque bloque-grande h-100">
                        <i class="bi bi-journal-check" aria-hidden="true"></i>
                        <h3>Contabilidad mensual</h3>
                        <p>Registramos compras y ventas, conciliamos tus bancos y te enviamos los estados financieros con una explicación breve de lo que cambió.</p>
                        <a href="{{ $p->url('servicios') }}">Ver qué incluye cada plan</a>
                    </article>
                </div>
                <div class="col-lg-6 d-grid gap-4">
                    <article class="bloque">
                        <i class="bi bi-people" aria-hidden="true"></i>
                        <h3>Planillas</h3>
                        <p class="mb-0">Boletas, aportes y contratos al día para cada trabajador.</p>
                    </article>
                    <article class="bloque">
                        <i class="bi bi-calendar2-check" aria-hidden="true"></i>
                        <h3>Impuestos</h3>
                        <p class="mb-0">Declaraciones presentadas antes del vencimiento, con aviso previo del monto.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="seccion seccion-suave" id="proceso">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <h2>Así empezamos a trabajar</h2>
                    <p>El traspaso toma unas dos semanas y no detiene tu operación.</p>
                </div>
                <div class="col-lg-8">
                    <ol class="pasos">
                        <li><h3>Revisamos tu situación</h3><p>Miramos tus últimos tres meses y te decimos qué está bien y qué falta.</p></li>
                        <li><h3>Ordenamos lo pendiente</h3><p>Pedimos los documentos una sola vez, con una lista clara.</p></li>
                        <li><h3>Cerramos el primer mes</h3><p>Recibes tu primer resumen y una llamada para resolver dudas.</p></li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="seccion" id="contacto">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5">
                    <h2>Hablemos de tu empresa</h2>
                    <p>Cuéntanos a qué te dedicas y cuántas facturas emites al mes. Con eso preparamos la primera reunión, que es gratuita.</p>
                    <p>Si tienes dudas sobre tus obligaciones, consulta también el portal de <x-enlace-externo href="https://www.gob.pe/sunat">SUNAT</x-enlace-externo>.</p>
                </div>
                <div class="col-lg-6 offset-lg-1"><x-formulario :p="$p" etiqueta="¿Qué necesita tu empresa?" boton="Solicitar reunión" /></div>
            </div>
        </div>
    </section>
</x-pagina>
