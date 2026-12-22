<?php

namespace Tests\Feature;

use App\Plantillas\Plantilla;
use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PlantillasTest extends TestCase
{
    public static function paginas(): array
    {
        return [
            'empresa' => ['empresa', 'inicio'], 'servicios' => ['empresa', 'servicios'],
            'restaurante' => ['restaurante', 'inicio'], 'carta' => ['restaurante', 'carta'],
            'portafolio' => ['portafolio', 'inicio'], 'proyecto' => ['portafolio', 'proyecto'],
        ];
    }

    private function xpath(string $html): DOMXPath
    {
        $dom = new DOMDocument;
        @$dom->loadHTML('<?xml encoding="UTF-8">'.$html);

        return new DOMXPath($dom);
    }

    /** Comprueba rel y target en los enlaces a otros sitios y devuelve cuántos hay. */
    private function comprobarEnlacesExternos(DOMXPath $x, ?string $propio = null): int
    {
        $externos = 0;
        foreach ($x->query('//a[starts-with(@href, "http")]') as $a) {
            $href = $a->getAttribute('href');
            if ($propio && str_starts_with($href, $propio)) {
                $this->assertFalse($a->hasAttribute('target'), "Enlace interno con target: {$href}");

                continue;
            }
            $externos++;
            $rel = explode(' ', $a->getAttribute('rel'));
            $this->assertContains('noopener', $rel, $href);
            $this->assertContains('noreferrer', $rel, $href);
            $this->assertSame('_blank', $a->getAttribute('target'), $href);
        }

        return $externos;
    }

    public function test_la_galeria_muestra_las_tres_plantillas(): void
    {
        $r = $this->get('/')->assertOk();
        foreach (Plantilla::todas() as $p) {
            $r->assertSee($p->titulo)->assertSee($p->url());
        }
        $this->assertSame(1, $this->comprobarEnlacesExternos($this->xpath($r->getContent()), url('/')));
    }

    #[DataProvider('paginas')]
    public function test_cada_pagina_tiene_el_seo_basico(string $slug, string $pagina): void
    {
        $p = Plantilla::buscar($slug);
        $x = $this->xpath($this->get($p->url($pagina))->assertOk()->getContent());

        $this->assertSame(1, $x->query('//h1')->length);
        $this->assertLessThanOrEqual(60, mb_strlen($x->evaluate('string(//title)')));
        $largo = mb_strlen($x->evaluate('string(//meta[@name="description"]/@content)'));
        $this->assertTrue($largo >= 110 && $largo <= 155, "La descripción tiene {$largo} caracteres");
        $this->assertSame($p->url($pagina), $x->evaluate('string(//link[@rel="canonical"]/@href)'));
        $this->assertSame('es', $x->evaluate('string(/html/@lang)'));
        $this->assertNotSame('', $x->evaluate('string(//meta[@property="og:image"]/@content)'));
        $this->assertSame($p->schema, json_decode($x->evaluate('string(//script[@type="application/ld+json"])'), true)['@type']);
        $this->assertSame(0, $x->query('//img[not(@alt) or not(@width) or not(@height)]')->length);
    }

    #[DataProvider('paginas')]
    public function test_todo_enlace_externo_lleva_rel(string $slug, string $pagina): void
    {
        $html = $this->get(Plantilla::buscar($slug)->url($pagina))->getContent();
        $this->assertGreaterThan(0, $this->comprobarEnlacesExternos($this->xpath($html), url('/')));
    }

    public function test_el_componente_admite_los_valores_de_rel_de_google(): void
    {
        foreach (['patrocinado' => 'sponsored', 'usuario' => 'ugc', 'sin-aval' => 'nofollow'] as $tipo => $rel) {
            $this->blade('<x-enlace-externo href="https://example.com" :tipo="$tipo">Sitio</x-enlace-externo>', ['tipo' => $tipo])
                ->assertSee('rel="noopener noreferrer '.$rel.'"', false);
        }
    }

    public function test_paginas_desconocidas_dan_404_y_no_hay_urls_duplicadas(): void
    {
        $this->get('/otra')->assertNotFound();
        $this->get('/empresa/carta')->assertNotFound();
        $this->get('/empresa/inicio')->assertStatus(301)->assertRedirect('/empresa');
    }

    public function test_sitemap_y_robots(): void
    {
        $xml = simplexml_load_string($this->get('/sitemap.xml')->assertOk()->getContent());
        $this->assertCount(7, $xml->url);
        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: '.route('sitemap'));
    }

    public function test_exporta_html_estatico_sin_rutas_de_laravel(): void
    {
        $destino = storage_path('framework/testing/html-'.uniqid());
        try {
            $this->artisan('plantillas:exportar', ['--destino' => $destino])->assertSuccessful();

            foreach (self::paginas() as [$slug, $pagina]) {
                $html = File::get("{$destino}/{$slug}/".($pagina === 'inicio' ? 'index' : $pagina).'.html');
                $this->assertStringNotContainsString(url('/'), $html);
                $this->assertStringNotContainsString('_token', $html);

                $x = $this->xpath($html);
                $this->comprobarEnlacesExternos($x);
                foreach ($x->query('//a/@href | //img/@src | //link/@href | //script/@src') as $ruta) {
                    if (preg_match('~^(https?:|mailto:|tel:|#)~', $ruta->value)) {
                        continue;
                    }
                    [$fichero, $ancla] = array_pad(explode('#', $ruta->value), 2, null);
                    $this->assertFileExists("{$destino}/{$slug}/{$fichero}");
                    if ($ancla) {
                        $this->assertStringContainsString('id="'.$ancla.'"', File::get("{$destino}/{$slug}/{$fichero}"));
                    }
                }
            }
        } finally {
            File::deleteDirectory($destino);
        }
    }

    public function test_exportar_con_dominio_completa_el_seo(): void
    {
        $destino = storage_path('framework/testing/html-'.uniqid());
        try {
            $this->artisan('plantillas:exportar', ['plantilla' => 'restaurante', '--url' => 'https://midominio.test/', '--destino' => $destino])->assertSuccessful();
            $html = File::get("{$destino}/restaurante/carta.html");
            $this->assertStringContainsString('<link rel="canonical" href="https://midominio.test/carta.html">', $html);
            $this->assertStringContainsString('content="https://midominio.test/assets/og.jpg"', $html);
            $this->assertFileExists("{$destino}/restaurante/sitemap.xml");
            $this->assertFileExists("{$destino}/restaurante/robots.txt");
        } finally {
            File::deleteDirectory($destino);
        }
    }

    public function test_exportar_rechaza_opciones_incorrectas(): void
    {
        $this->artisan('plantillas:exportar', ['plantilla' => 'otra'])->assertFailed();
        $this->artisan('plantillas:exportar', ['plantilla' => 'empresa', '--url' => 'midominio'])->assertFailed();
        $this->artisan('plantillas:exportar', ['--url' => 'https://midominio.test'])->assertFailed();
    }
}
