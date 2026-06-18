<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\RestablecerContrasenaNotification; //

class Usuario extends Authenticatable
{
    use Notifiable; //[cite: 7]

    /**
     * La tabla asociada con el modelo en la base de datos de XAMPP.
     *
     * @var string
     */
    protected $table = 'usuarios'; //[cite: 7]

    /**
     * La clave primaria utilizada por la tabla personalizada.
     *
     * @var string
     */
    protected $primaryKey = 'id_usuario'; //[cite: 7]

    /**
     * Indica si el ID de la clave primaria es autoincrementable.
     *
     * @var bool
     */
    public $incrementing = true; //[cite: 7]

    /**
     * El tipo de datos de la clave primaria autoincrementable.
     *
     * @var string
     */
    protected $keyType = 'int'; //[cite: 7]

    /**
     * Desactiva los timestamps automáticos (created_at / updated_at) 
     * ya que tu tabla 'usuarios' actual en el SQL no cuenta con ellos.
     *
     * @var bool
     */
    public $timestamps = false; //[cite: 7]

    /**
     * Los atributos que son asignables de forma masiva (Mass Assignment).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombre_usuario',
        'contrasena',
        'rol',
        'correo_electronico',
        'estado',
    ]; //[cite: 7]

    /**
     * Los atributos que deben ocultarse de las serializaciones (como respuestas JSON).
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'contrasena',
    ]; //[cite: 7]

    /**
     * Devuelve la contraseña del usuario necesaria para los procesos de autenticación.
     * Reemplaza el campo predeterminado 'password' de Laravel por tu campo 'contrasena'.
     *
     * @return string
     */
    public function getAuthPassword()
    {
        return $this->contrasena; //[cite: 7]
    }

    /**
     * Obtiene la dirección de correo electrónico donde se deben enviar los enlaces de recuperación.
     * Reemplaza el campo predeterminado 'email' de Laravel por tu campo 'correo_electronico'.
     *
     * @return string
     */
    public function getEmailForPasswordReset()
    {
        return $this->correo_electronico; //[cite: 7]
    }

    /**
     * Especifica explícitamente el correo electrónico para el envío de notificaciones por mail.
     * Esto soluciona el problema de que el canal de notificaciones no encuentre destinatario.
     *
     * @return string
     */
    public function routeNotificationForMail($notification)
    {
        return $this->correo_electronico; //[cite: 7]
    }

    /**
     * Sobrescribimos el método nativo para obligar a Laravel a usar
     * tu diseño personalizado en lugar del predeterminado.
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new RestablecerContrasenaNotification($token)); //[cite: 7]
    }
}