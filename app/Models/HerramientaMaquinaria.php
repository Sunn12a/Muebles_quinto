<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HerramientaMaquinaria extends Model
{
    protected $table = 'herramientas_maquinaria';

    protected $primaryKey = 'id_equipo';

    public $timestamps = false;

    protected $fillable = [
        'codigo_interno',
        'nombre',
        'marca',
        'categoria',
        'fecha_adquisicion',
        'estado_operativo',
        'id_proveedor'
    ];

    // Relación: El equipo pertenece a un proveedor
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'id_proveedor', 'id_proveedor');
    }

    // Relación: Un equipo tiene muchos mantenimientos preventivos
    public function mantenimientosPreventivos()
    {
        return $this->hasMany(MantenimientoPreventivo::class, 'id_equipo', 'id_equipo');
    }
}