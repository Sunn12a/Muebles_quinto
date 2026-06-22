<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuario; 

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1. Validar los campos de entrada
        $request->validate([
            'nombre_usuario' => 'required|string',
            'contrasena'     => 'required|string',
        ]);

        // 2. Preparar las credenciales para Auth::attempt
        $credenciales = [
            'nombre_usuario' => $request->nombre_usuario,
            'password'       => $request->contrasena, 
        ];

        // 3. Intentar autenticar en el sistema
        if (Auth::attempt($credenciales)) {
            $request->session()->regenerate();

            // OBTENER EL USUARIO AUTENTICADO
            $usuario = Auth::user();

            // REDIRECCIÓN DINÁMICA SEGÚN EL ROL
            if ($usuario->rol === 'Administrador') {
                return redirect()->intended(route('admin.dashboard'));
            } elseif ($usuario->rol === 'Operario') {
                return redirect()->intended(route('operario.dashboard'));
            }

            // Redirección por defecto si no coincide ninguno (por seguridad)
            return redirect('/');
        }

        // 4. Si falla, verificar si el usuario existe para personalizar la alerta
        $usuarioExiste = Usuario::where('nombre_usuario', $request->nombre_usuario)->exists();
        
        $mensaje = $usuarioExiste 
            ? 'Contraseña incorrecta.' 
            : 'El usuario no está registrado.';

        return back()
            ->withErrors(['nombre_usuario' => $mensaje])
            ->withInput($request->only('nombre_usuario'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}