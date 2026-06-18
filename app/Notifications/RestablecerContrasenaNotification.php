<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class RestablecerContrasenaNotification extends Notification
{
    use Queueable;

    public $token;

    /**
     * Crear una nueva instancia de la notificación.
     */
    public function __construct($token)
    {
        $this->token = $token;
    }

    /**
     * Determinar los canales de envío.
     * Cambiado de 'channels' a 'via' para cumplir con los requerimientos de Laravel.
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Construir el mensaje de correo electrónico con un diseño limpio.
     */
    public function toMail($notifiable)
    {
        // Generamos la URL dinámica apuntando a tu ruta de reset de contraseña
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->correo_electronico
        ], false));

        return (new MailMessage)
            ->subject('Muebles Quinto - Restablecer Contraseña')
            ->greeting('¡Hola, ' . $notifiable->nombre_usuario . '!')
            ->line('Recibiste este correo porque solicitaste un enlace de restablecimiento de contraseña para tu cuenta en el Sistema de Gestión.')
            ->action('Restablecer Contraseña', $url)
            ->line('Este enlace de recuperación expirará en 60 minutos.')
            ->line('Si tú no realizaste esta solicitud, puedes ignorar este mensaje de forma segura.')
            ->salutation('Saludos cordiales, El equipo de Muebles Quinto.');
    }
}