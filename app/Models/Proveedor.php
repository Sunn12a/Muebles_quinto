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
    public function materiasPrimas()
    {
        return $this->hasMany(MateriaPrima::class, 'id_proveedor', 'id_proveedor');
    }

    // Relación: Un proveedor puede vender múltiples herramientas/maquinarias
    public function herramientasMaquinaria()
    {
        return $this->hasMany(HerramientaMaquinaria::class, 'id_proveedor', 'id_proveedor');
    }
}