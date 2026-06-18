<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdenProduccion extends Model
{
    protected $table = 'ordenes_produccion';

    protected $primaryKey = 'id_orden';

    public $timestamps = false;

    protected $fillable = [
        'id_cliente',
        'especificaciones_mueble',
        'fecha_entrega',
        'valor_total_cotizado',
        'estado_pedido'
    ];

    // Relación: Una orden pertenece a un cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }

    // Relación: Una orden puede registrar múltiples transacciones de abonos
    public function transaccionesAbonos()
    {
        return $this->hasMany(TransaccionAbono::class, 'id_orden', 'id_orden');
    }
}