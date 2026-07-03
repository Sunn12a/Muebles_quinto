<?php

namespace App\Console\Commands;

use App\Traits\SincronizaEstadosEquipo;
use Illuminate\Console\Command;

class ActualizarEstadosMantenimiento extends Command
{
    use SincronizaEstadosEquipo;

    /**
     * php artisan mantenimientos:actualizar-estados
     */
    protected $signature = 'mantenimientos:actualizar-estados';

    protected $description = 'Actualiza el estado operativo de la maquinaria según las fechas de sus mantenimientos preventivos (En Reparación / Disponible).';

    public function handle(): int
    {
        $this->actualizarEstadosEquipos();
        $this->info('Estados de maquinaria sincronizados correctamente.');

        return self::SUCCESS;
    }
}
