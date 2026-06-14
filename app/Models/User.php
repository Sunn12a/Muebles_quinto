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

    /**
     * ACCESSOR: Genera las iniciales del usuario automáticamente.
     * Se invoca en cualquier lugar del proyecto usando: Auth::user()->iniciales
     */
    public function getInicialesAttribute(): string
    {
        // Si no hay nombre (caso extremo), usamos el valor por defecto del negocio
        $nombre = $this->nombre_usuario ?? 'Admin Quinto';
        $iniciales = '';
        
        // Divide el nombre por espacios, puntos, guiones o guiones bajos
        $chunks = preg_split('/[\s\._\-]+/', $nombre);
        
        foreach ($chunks as $chunk) {
            $iniciales .= strtoupper(substr($chunk, 0, 1));
        }
        
        // Tomamos máximo 2 letras
        $iniciales = substr($iniciales, 0, 2);
        
        // Si por alguna razón queda vacío (ej. caracteres especiales), ponemos AQ
        return empty($iniciales) ? 'AQ' : $iniciales;
    }

    /**
     * MÉTODO AUXILIAR: Verifica de forma rápida si el usuario tiene rol de Administrador.
     * Te servirá para directivas Blade como: @if(Auth::user()->isAdmin())
     */
    public function isAdmin(): bool
    {
        return $this->rol === 'Administrador';
    }
}