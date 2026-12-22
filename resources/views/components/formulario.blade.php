{{-- Formulario de contacto. En Laravel guarda el mensaje; en el HTML estático hay que conectarlo a un servicio --}}
@props(['p', 'etiqueta' => 'Mensaje', 'boton' => 'Enviar mensaje'])
@php
    $errores = $p->estatico ? null : $errors;
    $campos = [
        'nombre' => ['Nombre', 'text', 'name', 100],
        'correo' => ['Correo electrónico', 'email', 'email', 150],
    ];
@endphp
@if (! $p->estatico && session('enviado'))
    <div class="alert alert-success" role="status">Mensaje enviado. Te responderemos por correo.</div>
@endif
<form method="post" action="{{ $p->estatico ? '#contacto' : route('contacto', $p->slug) }}" @if ($p->estatico) data-sin-conectar @endif>
    @unless ($p->estatico)
        @csrf
    @endunless
    @foreach ($campos as $campo => [$texto, $tipo, $autocompletar, $maximo])
        @php($error = $errores?->first($campo))
        <div class="mb-3">
            <label class="form-label" for="{{ $campo }}">{{ $texto }}</label>
            <input @class(['form-control', 'is-invalid' => $error]) id="{{ $campo }}" name="{{ $campo }}" type="{{ $tipo }}" autocomplete="{{ $autocompletar }}" maxlength="{{ $maximo }}" value="{{ $p->estatico ? '' : old($campo) }}" required @if ($error) aria-describedby="{{ $campo }}-error" @endif>
            @if ($error)<div class="invalid-feedback" id="{{ $campo }}-error">{{ $error }}</div>@endif
        </div>
    @endforeach
    @php($error = $errores?->first('mensaje'))
    <div class="mb-3">
        <label class="form-label" for="mensaje">{{ $etiqueta }}</label>
        <textarea @class(['form-control', 'is-invalid' => $error]) id="mensaje" name="mensaje" rows="4" maxlength="2000" required @if ($error) aria-describedby="mensaje-error" @endif>{{ $p->estatico ? '' : old('mensaje') }}</textarea>
        @if ($error)<div class="invalid-feedback" id="mensaje-error">{{ $error }}</div>@endif
    </div>
    <div class="d-none" aria-hidden="true">
        <label for="sitio_web">No rellenes este campo</label>
        <input id="sitio_web" name="sitio_web" type="text" tabindex="-1" autocomplete="off">
    </div>
    <button class="btn btn-principal" type="submit">{{ $boton }}</button>
</form>
