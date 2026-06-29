<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use App\Models\Usuario; // Importamos tu modelo personalizado

class ForgotPasswordController extends Controller
{
    /**
     * Muestra el formulario para solicitar el enlace de restablecimiento.
     */
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Envía el enlace de restablecimiento de contraseña al correo proporcionado.
     */
    public function sendResetLinkEmail(Request $request)
        {
            // 1. Validar correo en tu tabla y columna real
            $request->validate([
                'email' => 'required|email|exists:usuarios,correo_electronico',
            ], [
                'email.required' => 'El campo de correo electrónico es obligatorio.',
                'email.email'    => 'Por favor, ingresa una dirección de correo válida.',
                'email.exists'   => 'Este correo electrónico no se encuentra registrado en nuestro sistema.',
            ]);

            // 2. Pasamos únicamente tu columna real
            $status = Password::broker()->sendResetLink([
                'correo_electronico' => $request->email
            ]);

            if ($status === Password::RESET_LINK_SENT) {
                return back()->with('status', '¡Hemos enviado por correo electrónico el enlace para restablecer tu contraseña!');
            }

            return back()->withErrors(['email' => __($status)]);
        }

    /**
     * Muestra la vista para ingresar la nueva contraseña.
     */
    public function showResetForm(Request $request, $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email
        ]);
    }

    /**
     * Procesa la actualización de la contraseña en la base de datos.
     */
public function updatePassword(Request $request)
    {
        // 1. Validar campos
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email|exists:usuarios,correo_electronico',
            'password' => 'required|min:8|confirmed',
        ], [
            'password.required'  => 'La nueva contraseña es obligatoria.',
            'password.min'       => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas de confirmación no coinciden.',
            'email.exists'       => 'Este correo electrónico no está registrado.',
            'token.required'     => 'El token de restablecimiento es obligatorio.',
            'email.required'     => 'El campo de correo electrónico es obligatorio.',
        ]);

        // 2. Credenciales limpias mapeadas a tus campos reales
        $credentials = [
            'correo_electronico'    => $request->email,
            'password'              => $request->password,
            'password_confirmation' => $request->password_confirmation,
            'token'                 => $request->token
        ];

        // 3. Ejecutar restablecimiento
        $status = Password::broker()->reset(
            $credentials,
            function ($user, $password) {
                $user->contrasena = Hash::make($password);
                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', '¡Tu contraseña ha sido restablecida con éxito! Ya puedes iniciar sesión.');
        }

        return back()->withErrors(['email' => __($status)]);
    }
}