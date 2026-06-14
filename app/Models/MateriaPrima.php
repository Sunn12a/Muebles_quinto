<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriaPrima extends Model
{
    // Nombre real de la tabla en la base de datos
    protected $table = 'materias_primas';

    // Llave primaria personalizada
    protected $primaryKey = 'id_material';

    // Tu tabla no maneja los timestamps predeterminados (created_at/updated_at)
    public $timestamps = false;

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'nombre_material',
        'descripcion',
        'stock_actual',
        'stock_minimo',
        'unidad_medida',
        'id_proveedor'
    ];
}