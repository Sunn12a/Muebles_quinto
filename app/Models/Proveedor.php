<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';
    
    protected $primaryKey = 'id_proveedor';
    
    public $timestamps = false;

    protected $fillable = [
        'nombre_proveedor',
        'nit_cc', // Ajustado al nombre real en la DB
        'telefono',
        'correo',
        'direccion'
    ];

    // Relación: Un proveedor puede surtir muchas materias primas
    // (ahora a través de la tabla puente proveedor_materia_prima, que
    // además guarda la unidad_medida propia de esa relación)
    public function materiasPrimas()
    {
        return $this->belongsToMany(
            MateriaPrima::class,
            'proveedor_materia_prima',
            'id_proveedor',
            'id_material'
        )->withPivot('unidad_medida');
    }

    // Relación: Un proveedor puede vender múltiples herramientas/maquinarias
    // (ahora a través de la tabla puente proveedor_herramienta, que además
    // guarda la fecha_adquisicion propia de esa relación)
    public function herramientasMaquinaria()
    {
        return $this->belongsToMany(
            HerramientaMaquinaria::class,
            'proveedor_herramienta',
            'id_proveedor',
            'id_equipo'
        )->withPivot('fecha_adquisicion');
    }
}