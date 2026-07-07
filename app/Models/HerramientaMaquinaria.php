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
        'estado_operativo',
        'estado_previo',
    ];

    // Relación: El equipo puede tener uno o varios proveedores
    // (fecha_adquisicion ya no vive en esta tabla, ahora se guarda en la
    // tabla puente proveedor_herramienta)
    public function proveedores()
    {
        return $this->belongsToMany(
            Proveedor::class,
            'proveedor_herramienta',
            'id_equipo',
            'id_proveedor'
        )->withPivot('fecha_adquisicion');
    }

    // Relación: Un equipo tiene muchos mantenimientos preventivos
    public function mantenimientosPreventivos()
    {
        return $this->hasMany(MantenimientoPreventivo::class, 'id_equipo', 'id_equipo');
    }
}