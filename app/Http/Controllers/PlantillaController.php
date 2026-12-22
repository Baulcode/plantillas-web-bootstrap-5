<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use App\Plantillas\Exportador;
use App\Plantillas\Plantilla;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PlantillaController extends Controller
{
    public function galeria(): View
    {
        return view('galeria', ['plantillas' => Plantilla::todas()]);
    }

    public function mostrar(string $slug, string $pagina = 'inicio'): View|RedirectResponse
    {
        $plantilla = Plantilla::buscar($slug);
        abort_unless($plantilla->tienePagina($pagina), 404);

        // /empresa/inicio duplicaría /empresa: una sola URL por página
        if ($pagina === 'inicio' && request()->route()->hasParameter('pagina')) {
            return redirect()->to($plantilla->url(), 301);
        }

        return view("plantillas.{$slug}.{$pagina}", ['p' => $plantilla, 'pagina' => $pagina]);
    }

    public function contacto(Request $request, string $slug): RedirectResponse
    {
        $volver = Plantilla::buscar($slug)->url('inicio', 'contacto');
        $gracias = fn () => redirect()->to($volver)->with('enviado', true);

        // Campo trampa: las personas no lo ven; los bots lo rellenan
        if ($request->filled('sitio_web')) {
            return $gracias();
        }

        $validador = validator($request->all(), [
            'nombre' => ['required', 'string', 'max:100'],
            'correo' => ['required', 'email', 'max:150'],
            'mensaje' => ['required', 'string', 'max:2000'],
        ], [
            'required' => 'Completa este campo.',
            'email' => 'Escribe un correo válido, como nombre@dominio.com.',
            'max' => 'Usa como máximo :max caracteres.',
        ]);
        if ($validador->fails()) {
            return redirect()->to($volver)->withErrors($validador)->withInput();
        }

        Mensaje::create($validador->validated() + ['plantilla' => $slug]);

        return $gracias();
    }

    public function sitemap(): Response
    {
        $urls = [route('galeria')];
        foreach (Plantilla::todas() as $plantilla) {
            foreach (array_keys($plantilla->paginas) as $pagina) {
                $urls[] = $plantilla->canonica($pagina);
            }
        }

        return response(Exportador::sitemap($urls), 200, ['Content-Type' => 'application/xml']);
    }

    public function robots(): Response
    {
        return response(Exportador::robots(route('sitemap')), 200, ['Content-Type' => 'text/plain']);
    }
}
