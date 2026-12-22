<?php

namespace Tests\Feature;

use App\Models\Mensaje;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactoTest extends TestCase
{
    use RefreshDatabase;

    private array $datos = ['nombre' => 'Rosa Ejemplo', 'correo' => 'rosa@example.com', 'mensaje' => 'Quiero más información.'];

    public function test_guarda_el_mensaje_y_confirma(): void
    {
        $this->post('/empresa/contacto', $this->datos)->assertRedirect('/empresa#contacto');
        $this->assertDatabaseHas('mensajes', $this->datos + ['plantilla' => 'empresa']);
        $this->get('/empresa')->assertSee('Mensaje enviado');
    }

    public function test_muestra_los_errores_junto_al_campo(): void
    {
        config(['session.driver' => 'database']);
        $this->post('/portafolio/contacto', ['correo' => 'no-es-correo'] + $this->datos)->assertSessionHasErrors('correo');

        // Segunda petición como la haría el navegador: sesión releída de la base de datos
        $this->withCookie(config('session.cookie'), session()->getId());
        session()->forgetDrivers();
        $this->get('/portafolio')->assertSee('Escribe un correo válido')->assertSee('Rosa Ejemplo')->assertDontSee('Mensaje enviado');
        $this->assertSame(0, Mensaje::count());
    }

    public function test_ignora_a_los_bots(): void
    {
        $this->post('/empresa/contacto', $this->datos + ['sitio_web' => 'https://spam.test'])->assertRedirect();
        $this->assertSame(0, Mensaje::count());
    }

    public function test_limita_los_envios(): void
    {
        foreach (range(1, 5) as $i) {
            $this->post('/empresa/contacto', $this->datos)->assertRedirect();
        }
        $this->post('/empresa/contacto', $this->datos)->assertTooManyRequests();
    }
}
