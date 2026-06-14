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
        'fecha_pago',
        'monto_abonado',
        'metodo_pago'
    ];
}