<?php

namespace App\Console\Commands;

use App\Plantillas\Exportador;
use App\Plantillas\Plantilla;
use Illuminate\Console\Command;

class ExportarPlantillas extends Command
{
    protected $signature = 'plantillas:exportar
        {plantilla? : empresa, restaurante o portafolio (por defecto, todas)}
        {--url= : Dominio final, p. ej. https://tudominio.com (añade canonical, Open Graph, sitemap y robots)}
        {--destino= : Carpeta de salida (por defecto html/)}';

    protected $description = 'Genera las plantillas en HTML estático, sin PHP';

    public function handle(Exportador $exportador): int
    {
        $slug = $this->argument('plantilla');
        $dominio = $this->option('url');
        $plantillas = Plantilla::todas();

        if ($slug && ! isset($plantillas[$slug])) {
            $this->error("No existe la plantilla «{$slug}». Disponibles: ".implode(', ', array_keys($plantillas)));

            return self::FAILURE;
        }
        if ($dominio && ! (filter_var($dominio, FILTER_VALIDATE_URL) && preg_match('~^https?://~i', $dominio))) {
            $this->error('--url debe ser una dirección completa, por ejemplo https://tudominio.com');

            return self::FAILURE;
        }
        if ($dominio && ! $slug) {
            $this->error('Con --url indica también qué plantilla exportar: cada dominio usa una sola.');

            return self::FAILURE;
        }

        $base = rtrim($this->option('destino') ?: base_path('html'), '/\\');
        foreach ($slug ? [$plantillas[$slug]] : $plantillas as $plantilla) {
            $archivos = $exportador->exportar($plantilla, "{$base}/{$plantilla->slug}", $dominio);
            $this->info("{$base}/{$plantilla->slug}: ".implode(', ', $archivos));
        }

        return self::SUCCESS;
    }
}
