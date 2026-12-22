<x-pagina :p="$p" :pagina="$pagina">
    <x-slot:menu>
        <li class="nav-item"><a class="nav-link" href="{{ $p->url('inicio', 'contacto') }}">Contacto</a></li>
        <li class="nav-item"><button class="btn btn-tema" type="button" data-cambiar-tema aria-pressed="false" aria-label="Tema oscuro"><i class="bi bi-circle-half" aria-hidden="true"></i></button></li>
    </x-slot:menu>

    <article class="caso">
        <div class="container">
            <h1>Kilómetro: planear una ruta en tres toques</h1>
            <p class="lead col-lg-7">Una app para ciclistas urbanos que tenía muchas funciones y pocas personas que terminaran de crear una ruta.</p>
            <img class="caso-imagen" src="{{ $p->recurso('kilometro.svg') }}" alt="Tres pantallas de la app Kilómetro: mapa, detalle de ruta y resumen" width="1200" height="520" fetchpriority="high">

            <div class="row g-5 mt-1">
                <aside class="col-lg-3">
                    <dl class="ficha">
                        <dt>Rol</dt><dd>Investigación, diseño y front-end</dd>
                        <dt>Duración</dt><dd>10 semanas</dd>
                        <dt>Herramientas</dt><dd>Papel, prototipos y Bootstrap 5</dd>
                    </dl>
                    <x-enlace-externo href="https://github.com/">Ver el código</x-enlace-externo>
                </aside>
                <div class="col-lg-7 offset-lg-1 texto">
                    <h2>El problema</h2>
                    <p>Crear una ruta pedía nueve datos antes de mostrar el mapa. En las entrevistas, casi todos querían lo contrario: ver primero por dónde ir y ajustar después.</p>
                    <h2>La decisión principal</h2>
                    <p>Invertimos el orden. La app propone una ruta con lo que ya sabe y deja los ajustes a mano. El formulario desapareció y quedaron tres opciones: más corta, más llana o con más ciclovía.</p>
                    <blockquote>El mapa dejó de ser el resultado y pasó a ser el punto de partida.</blockquote>
                    <h2>El resultado</h2>
                    <p>Crear una ruta pasó de nueve campos a tres toques. Usa este espacio para contar tus propios datos: qué mediste, cómo y qué cambió.</p>
                    <a class="btn btn-principal btn-lg mt-3" href="{{ $p->url('inicio', 'contacto') }}">Cuéntame tu proyecto</a>
                </div>
            </div>
        </div>
    </article>
</x-pagina>
