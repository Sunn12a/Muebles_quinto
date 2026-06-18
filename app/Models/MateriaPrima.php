<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriaPrima extends Model
{
    protected $table = 'materias_primas';

    protected $primaryKey = 'id_material';

    public $timestamps = false;

    protected $fillable = [
        'nombre_material',
        'unidad_medida',
        'stock_actual',
        'stock_minimo',
        'id_proveedor'
    ];

    // Relación: La materia prima pertenece a un proveedor
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'id_proveedor', 'id_proveedor');
    }
}