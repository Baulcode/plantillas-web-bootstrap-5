<?php

namespace App\Console\Commands;

use App\Models\Mensaje;
use Illuminate\Console\Command;

class ListarMensajes extends Command
{
    protected $signature = 'mensajes:listar {--limite=20 : Cuántos mensajes mostrar}';

    protected $description = 'Muestra los últimos mensajes recibidos por los formularios';

    public function handle(): int
    {
        $mensajes = Mensaje::latest('id')->limit((int) $this->option('limite'))->get();
        $this->table(
            ['Fecha', 'Plantilla', 'Nombre', 'Correo', 'Mensaje'],
            $mensajes->map(fn ($m) => [$m->created_at->format('d/m/Y H:i'), $m->plantilla, $m->nombre, $m->correo, str($m->mensaje)->limit(60)])
        );

        return self::SUCCESS;
    }
}
