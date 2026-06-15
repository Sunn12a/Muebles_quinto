<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AuditoriaObserver
{
    private function registrar(Model $model, string $tipoAccion, string $descripcion)
    {
        // Captura el ID del usuario actual. Si es null, le asigna el ID 1 por defecto para no romper el flujo
        $idUsuario = \Illuminate\Support\Facades\Auth::id() ?? 1; 

        \Illuminate\Support\Facades\DB::table('bitacora_auditoria')->insert([
            'fecha' => now()->toDateString(),
            'hora' => now()->toTimeString(),
            'id_usuario' => $idUsuario,
            'tipo_accion' => $tipoAccion,
            'tabla_afectada' => $model->getTable(),
            'accion_realizada' => $descripcion
        ]);
    }

    public function created(Model $model)
    {
        // BLINDAJE: Si la tabla afectada es usuarios, ignorar para evitar duplicados con los listeners
        if ($model->getTable() === 'usuarios') {
            return;
        }

        $id = $model->getKey();
        $this->registrar($model, 'INSERT', "Se creó un nuevo registro en la tabla con ID o Llave: {$id}");
    }

    public function updated(Model $model)
    {
        // BLINDAJE: Si la tabla afectada es usuarios, ignorar para evitar duplicados con los listeners
        if ($model->getTable() === 'usuarios') {
            return;
        }

        $id = $model->getKey();
        $cambios = array_keys($model->getChanges());
        $camposAfectados = implode(', ', $cambios);
        
        $this->registrar($model, 'UPDATE', "Se actualizó el registro con ID {$id}. Campos modificados: [{$camposAfectados}]");
    }

    public function deleted(Model $model)
    {
        // BLINDAJE: Si la tabla afectada es usuarios, ignorar para evitar duplicados con los listeners
        if ($model->getTable() === 'usuarios') {
            return;
        }

        $id = $model->getKey();
        $this->registrar($model, 'DELETE', "Se eliminó el registro con ID o Llave: {$id}");
    }
}