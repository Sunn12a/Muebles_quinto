<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaccionAbono extends Model
{
    protected $table = 'transacciones_abonos';

    protected $primaryKey = 'id_transaccion';

    public $timestamps = false;

    protected $fillable = [
        'id_orden',
        'monto_abonado',
        'fecha_pago'
    ];

    // Relación: Un abono corresponde a una orden de producción específica
    public function ordenProduccion()
    {
        return $this->belongsTo(OrdenProduccion::class, 'id_orden', 'id_orden');
    }
}