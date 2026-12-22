{{--
    Enlace a otro sitio web. Siempre lleva rel="noopener noreferrer" y se abre en otra pestaña.
    tipo: "patrocinado" (pagado o de afiliado), "usuario" (contenido de usuarios) o "sin-aval" (no lo recomiendas).
--}}
@props(['href', 'tipo' => null])
@php
    $rel = trim('noopener noreferrer '.match ($tipo) {
        null => '',
        'patrocinado' => 'sponsored',
        'usuario' => 'ugc',
        'sin-aval' => 'nofollow',
    });
@endphp
<a href="{{ $href }}" target="_blank" rel="{{ $rel }}" {{ $attributes->except(['target', 'rel']) }}>{{ $slot }}<span class="visually-hidden"> (se abre en otra pestaña)</span></a>