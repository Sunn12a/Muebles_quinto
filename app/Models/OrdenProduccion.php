<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdenProduccion extends Model
{
    protected $table = 'ordenes_produccion';

    protected $primaryKey = 'id_orden';

    public $timestamps = false;

    protected $fillable = [
        'fecha_registro',
        'fecha_limite',
        'id_cliente',
        'descripcion_pedido',
        'valor_total_cotizado',
        'estado_pedido'
    ];

    // Relación: Una orden pertenece a un cliente
    public function cliente()
    {
        // Vincula id_cliente de esta tabla con id_cliente de la tabla clientes
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }
}