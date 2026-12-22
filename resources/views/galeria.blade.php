<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>3 plantillas web Bootstrap 5 gratis | Demostración</title>
    <meta name="description" content="Prueba tres plantillas web hechas con Bootstrap 5: empresa de servicios, restaurante y portafolio. Código abierto, adaptables y con SEO básico.">
    <link rel="canonical" href="{{ route('galeria') }}">
    <x-recursos-bootstrap />
    <style>
        body { background: #f4f5f7; color: #1d2230; }
        .tarjeta { background: #fff; border-radius: .75rem; overflow: hidden; }
        .tarjeta img { width: 100%; height: auto; display: block; border-bottom: 1px solid #e3e6eb; }
        h1 { max-width: 18ch; letter-spacing: -.02em; }
    </style>
</head>
<body>
<main class="container py-5">
    <h1 class="display-5 fw-bold">Tres plantillas web con Bootstrap 5</h1>
    <p class="lead mb-5">Abre cada demostración, revisa sus dos páginas y quédate con la que necesites.</p>
    <div class="row g-4">
        @foreach ($plantillas as $p)
            <div class="col-lg-4">
                <article class="tarjeta h-100 d-flex flex-column">
                    <img src="{{ $p->recurso('og.jpg') }}" alt="Portada de la plantilla {{ $p->titulo }}" width="1200" height="630">
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h2 class="h4">{{ $p->titulo }}</h2>
                        <p>{{ $p->para }}.</p>
                        <div class="mt-auto d-flex flex-wrap gap-2">
                            @foreach ($p->paginas as $clave => $pagina)
                                <a class="btn {{ $loop->first ? 'btn-dark' : 'btn-outline-dark' }}" href="{{ $p->url($clave) }}">{{ $loop->first ? 'Ver plantilla' : $pagina['menu'] }}</a>
                            @endforeach
                        </div>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
    <p class="mt-5 mb-0">Código fuente en <x-enlace-externo href="https://github.com/Baulcode/plantillas-web-bootstrap-5">GitHub</x-enlace-externo>.</p>
</main>
</body>
</html>
