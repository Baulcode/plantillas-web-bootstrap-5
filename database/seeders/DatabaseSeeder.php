<?php

namespace Database\Seeders;

use App\Models\Mensaje;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Dos mensajes de ejemplo para probar «php artisan mensajes:listar». */
    public function run(): void
    {
        Mensaje::create(['plantilla' => 'empresa', 'nombre' => 'Rosa Ejemplo', 'correo' => 'rosa@example.com', 'mensaje' => 'Quiero información sobre el plan mensual.']);
        Mensaje::create(['plantilla' => 'restaurante', 'nombre' => 'Luis Ejemplo', 'correo' => 'luis@example.com', 'mensaje' => 'Mesa para 4 el sábado a las 20:00.']);
    }
}
