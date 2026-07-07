<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class Bitacora
{
    /**
     * Inserta un registro manual en la bitácora de auditoría.
     * Pensado para tablas puente / hijas (proveedor_materia_prima,
     * proveedor_herramienta) que se manipulan con DB::table() y por lo
     * tanto nunca disparan el AuditoriaObserver, ya que este solo
     * escucha eventos de modelos Eloquent.
     */
    public static function registrar(string $tabla, string $tipoAccion, string $descripcion): void
    {
        DB::table('bitacora_auditoria')->insert([
            'fecha'            => now()->toDateString(),
            'hora'             => now()->toTimeString(),
            'id_usuario'       => Auth::id() ?? 1,
            'tipo_accion'      => $tipoAccion,
            'tabla_afectada'   => $tabla,
            'accion_realizada' => $descripcion,
        ]);
    }
}