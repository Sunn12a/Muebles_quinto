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
        'stock_actual',
        'stock_minimo',
    ];

    // Relación: La materia prima puede tener uno o varios proveedores
    // (unidad_medida y fecha_adquisicion ya no viven en esta tabla, ahora
    // se guardan en la tabla puente proveedor_materia_prima)
    public function proveedores()
    {
        return $this->belongsToMany(
            Proveedor::class,
            'proveedor_materia_prima',
            'id_material',
            'id_proveedor'
        )->withPivot('unidad_medida');
    }
}