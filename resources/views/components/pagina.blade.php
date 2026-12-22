{{-- Documento HTML común: SEO, estilos, menú accesible y scripts --}}
@props(['p', 'pagina'])
@php
    $seo = $p->paginas[$pagina];
    $canonica = $p->canonica($pagina);
    $imagen = $p->imagenSocial();
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seo['titulo'] }}</title>
    <meta name="description" content="{{ $seo['descripcion'] }}">
@if ($canonica)
    <link rel="canonical" href="{{ $canonica }}">
    <meta property="og:url" content="{{ $canonica }}">
@endif
    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_PE">
    <meta property="og:site_name" content="{{ $p->marca }}">
    <meta property="og:title" content="{{ $seo['titulo'] }}">
    <meta property="og:description" content="{{ $seo['descripcion'] }}">
@if ($imagen)
    <meta property="og:image" content="{{ $imagen }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
@endif
    <meta name="theme-color" content="{{ $p->color }}">
    <link rel="icon" href="{{ $p->recurso('favicon.svg') }}" type="image/svg+xml">
    <x-recursos-bootstrap />
    <link href="{{ $p->recurso('estilos.css') }}" rel="stylesheet">
    <script type="application/ld+json">
{!! $p->jsonLd() !!}
    </script>
</head>
<body>
<a class="visually-hidden-focusable btn btn-dark position-absolute top-0 start-0 m-2 z-3" href="#contenido">Saltar al contenido</a>

<header class="cabecera sticky-top">
    <nav class="navbar navbar-expand-lg" aria-label="Menú principal">
        <div class="container">
            <a class="navbar-brand" href="{{ $p->url() }}">
                <img src="{{ $p->recurso('favicon.svg') }}" alt="" width="34" height="34">
                {{ $p->marca }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Abrir o cerrar el menú">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    @foreach ($p->paginas as $clave => $item)
                        <li class="nav-item"><a @class(['nav-link', 'active' => $clave === $pagina]) @if ($clave === $pagina) aria-current="page" @endif href="{{ $p->url($clave) }}">{{ $item['menu'] }}</a></li>
                    @endforeach
                    {{ $menu ?? '' }}
                </ul>
            </div>
        </div>
    </nav>
</header>

<main id="contenido">
{{ $slot }}
</main>

<footer class="pie">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-4">
        <div>
            <p class="pie-marca mb-1">{{ $p->marca }}</p>
            <p class="mb-0">{{ $p->ciudad }} · <a href="tel:{{ str_replace(' ', '', $p->telefono) }}">{{ $p->telefono }}</a> · <a href="mailto:{{ $p->correo }}">{{ $p->correo }}</a></p>
        </div>
        <ul class="list-unstyled d-flex gap-4 mb-0">
            @foreach ($p->redes as $red => $datos)
                <li><x-enlace-externo :href="$datos['url']"><i class="bi bi-{{ $datos['icono'] }}" aria-hidden="true"></i> {{ $red }}</x-enlace-externo></li>
            @endforeach
        </ul>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous" defer></script>
<script src="{{ $p->comun('plantilla.js') }}" defer></script>
</body>
</html>
