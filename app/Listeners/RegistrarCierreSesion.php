<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\DB;

class RegistrarCierreSesion
{
    public function __construct()
    {
        //
    }

    public function handle(Logout $event): void
    {
        if ($event->user) {
            $user = $event->user;

            DB::table('bitacora_auditoria')->insert([
                'fecha'            => now()->toDateString(),
                'hora'             => now()->toTimeString(),
                'id_usuario'       => $user->id_usuario,
                'tipo_accion'      => 'LOGOUT',
                'tabla_afectada'   => 'usuarios',
                'accion_realizada' => "El usuario '{$user->nombre_usuario}' cerró sesión de forma voluntaria."
            ]);
        }
    }
}