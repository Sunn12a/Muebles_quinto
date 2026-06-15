<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\DB;

class RegistrarInicioSesion
{
    public function __construct()
    {
        //
    }

    public function handle(Login $event): void
    {
        $user = $event->user;

        DB::table('bitacora_auditoria')->insert([
            'fecha'            => now()->toDateString(),
            'hora'             => now()->toTimeString(),
            'id_usuario'       => $user->id_usuario, // Lee la PK de tu modelo User.php
            'tipo_accion'      => 'LOGIN',
            'tabla_afectada'   => 'usuarios',
            'accion_realizada' => "El usuario '{$user->nombre_usuario}' inició sesión exitosamente en el sistema."
        ]);
    }
}