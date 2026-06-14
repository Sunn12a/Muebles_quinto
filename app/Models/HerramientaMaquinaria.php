<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HerramientaMaquinaria extends Model
{
    protected $table = 'herramientas_maquinaria';

    protected $primaryKey = 'id_equipo';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'estado_operativo',
        'fecha_adquisicion',
        'id_proveedor'
    ];
}