<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // 1. Le decimos a Laravel que este modelo se conecta a la tabla 'usuarios'
    protected $table = 'usuarios';

    // 2. Definimos cuál es la clave primaria real
    protected $primaryKey = 'id_usuario';

    // 3. Habilitamos los campos para asignación masiva
    protected $fillable = [
        'nombre_usuario',
        'contrasena',
        'rol',
        'intentos_fallidos',
    ];

    // 4. Ocultamos la contraseña en las consultas automáticas por seguridad
    protected $hidden = [
        'contrasena',
        'remember_token',
    ];

    // 5. Desactivamos los timestamps si su tabla no tiene las columnas 'created_at' y 'updated_at'
    public $timestamps = false; 

    /**
     * TRUCO DE LARAVEL: Por defecto busca la columna 'password'. 
     * Con esto le indicamos que use 'contrasena'.
     */
    public function getAuthPassword()
    {
        return $this->contrasena;
    }
}
