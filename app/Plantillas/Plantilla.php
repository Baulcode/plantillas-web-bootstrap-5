<?php

namespace App\Plantillas;

use InvalidArgumentException;

/**
 * Una plantilla y sus datos (config/plantillas.php).
 *
 * Las mismas vistas sirven para Laravel y para el HTML estático: url() y recurso()
 * devuelven rutas de Laravel o rutas relativas según el modo.
 */
class Plantilla
{
    private function __construct(
        public readonly string $slug,
        public readonly array $datos,
        public readonly bool $estatico = false,
        private readonly ?string $dominio = null,
    ) {}

    public static function buscar(string $slug): self
    {
        $datos = config("plantillas.{$slug}");
        if (! is_array($datos)) {
            throw new InvalidArgumentException("No existe la plantilla «{$slug}».");
        }

        return new self($slug, $datos);
    }

    /** @return array<string, self> */
    public static function todas(): array
    {
        $slugs = array_keys(config('plantillas'));

        return array_combine($slugs, array_map(self::buscar(...), $slugs));
    }

    /** Copia para generar HTML estático; con $dominio añade las URL absolutas del SEO. */
    public function estatica(?string $dominio = null): self
    {
        return new self($this->slug, $this->datos, true, $dominio ? rtrim($dominio, '/') : null);
    }

    public function __get(string $campo): mixed
    {
        return $this->datos[$campo] ?? null;
    }

    public function __isset(string $campo): bool
    {
        return isset($this->datos[$campo]);
    }

    public function tienePagina(string $pagina): bool
    {
        return isset($this->datos['paginas'][$pagina]);
    }

    /** Enlace interno: url('carta') o url('inicio', 'reservas') para ir a una sección. */
    public function url(string $pagina = 'inicio', ?string $ancla = null): string
    {
        $url = $this->estatico
            ? $this->archivo($pagina)
            : route('plantilla', array_filter([$this->slug, $pagina === 'inicio' ? null : $pagina]));

        return $url.($ancla ? "#{$ancla}" : '');
    }

    public function archivo(string $pagina): string
    {
        return $pagina === 'inicio' ? 'index.html' : "{$pagina}.html";
    }

    public function recurso(string $ruta): string
    {
        return $this->estatico ? "assets/{$ruta}" : asset("plantillas/{$this->slug}/{$ruta}");
    }

    public function comun(string $ruta): string
    {
        return $this->estatico ? "assets/{$ruta}" : asset("plantillas/comun/{$ruta}");
    }

    /** URL absoluta de la página, o null en el HTML estático sin dominio. */
    public function canonica(string $pagina): ?string
    {
        if (! $this->estatico) {
            return $this->url($pagina);
        }

        return $this->dominio ? $this->dominio.'/'.($pagina === 'inicio' ? '' : $this->archivo($pagina)) : null;
    }

    public function imagenSocial(): ?string
    {
        if (! $this->estatico) {
            return $this->recurso('og.jpg');
        }

        return $this->dominio ? "{$this->dominio}/assets/og.jpg" : null;
    }

    /** Datos estructurados (schema.org) de la marca. */
    public function jsonLd(): string
    {
        $redes = array_values(array_column($this->datos['redes'], 'url'));
        $datos = [
            '@context' => 'https://schema.org',
            '@type' => $this->schema,
            'name' => $this->marca,
            'url' => $this->canonica('inicio'),
            'image' => $this->imagenSocial(),
            'email' => $this->correo,
            'telephone' => $this->telefono,
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => $this->ciudad, 'addressCountry' => $this->pais],
            'sameAs' => $redes,
        ];
        if ($this->schema === 'Restaurant') {
            $datos['servesCuisine'] = 'Pescados y mariscos';
            $datos['hasMenu'] = $this->canonica('carta');
            $datos['openingHours'] = ['Tu-Sa 12:30-23:00', 'Su 12:30-17:00'];
        }

        return json_encode(array_filter($datos), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
    }
}
