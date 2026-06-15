<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MantenimientoPreventivo extends Model
{
    protected $table = 'mantenimientos_preventivos';
    protected $primaryKey = 'id_mantenimiento';
    public $timestamps = false;

    protected $fillable = [
        'id_equipo',
        'fecha_programada',
        'notas_tecnicas',
        'Fecha_finalizacion',
        'costo'
    ];

    // Relación: Un mantenimiento pertenece a una herramienta o maquinaria
    public function herramientaMaquinaria()
    {
        return $this->belongsTo(HerramientaMaquinaria::class, 'id_equipo', 'id_equipo');
    }
}