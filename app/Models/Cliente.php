<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';

    protected $primaryKey = 'id_cliente';

    public $timestamps = false;

    protected $fillable = [
        'cedula_nit',
        'nombre_completo',
        'telefono',
        'correo_electronico'
    ];

    // Relación: Un cliente tiene muchas órdenes de producción
    public function ordenesProduccion()
    {
        return $this->hasMany(OrdenProduccion::class, 'id_cliente', 'id_cliente');
    }
}