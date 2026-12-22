<?php

namespace App\Plantillas;

use Illuminate\Support\Facades\File;

/** Convierte una plantilla en HTML estático listo para subir a cualquier hosting. */
class Exportador
{
    /** @return list<string> archivos HTML y XML generados */
    public function exportar(Plantilla $plantilla, string $destino, ?string $dominio = null): array
    {
        $estatica = $plantilla->estatica($dominio);
        File::ensureDirectoryExists("{$destino}/assets");
        File::copyDirectory(public_path('plantillas/comun'), "{$destino}/assets");
        File::copyDirectory(public_path("plantillas/{$plantilla->slug}"), "{$destino}/assets");

        $archivos = [];
        foreach (array_keys($plantilla->paginas) as $pagina) {
            $html = view("plantillas.{$plantilla->slug}.{$pagina}", ['p' => $estatica, 'pagina' => $pagina])->render();
            File::put("{$destino}/".($archivos[] = $estatica->archivo($pagina)), $html);
        }

        if ($dominio) {
            $urls = array_map($estatica->canonica(...), array_keys($plantilla->paginas));
            File::put("{$destino}/".($archivos[] = 'sitemap.xml'), self::sitemap($urls));
            File::put("{$destino}/".($archivos[] = 'robots.txt'), self::robots(rtrim($dominio, '/').'/sitemap.xml'));
        }

        return $archivos;
    }

    /** @param list<string> $urls */
    public static function sitemap(array $urls): string
    {
        $filas = array_map(fn ($url) => '  <url><loc>'.e($url).'</loc></url>', $urls);

        return '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n"
            .implode("\n", $filas)."\n</urlset>\n";
    }

    public static function robots(string $sitemap): string
    {
        return "User-agent: *\nDisallow:\n\nSitemap: {$sitemap}\n";
    }
}
