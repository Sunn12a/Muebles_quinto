<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use App\Support\Bitacora;

class AuditoriaObserver
{
    private function registrar(Model $model, string $tipoAccion, string $descripcion)
    {
        Bitacora::registrar($model->getTable(), $tipoAccion, $descripcion);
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