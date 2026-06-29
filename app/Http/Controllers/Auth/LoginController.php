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
        // 1. Validar los campos de entrada utilizando formato email
        $request->validate([
            'correo_electronico' => 'required|email',
            'contrasena'         => 'required|string',
        ], [
            'correo_electronico.required' => 'El correo electrónico es obligatorio.',
            'correo_electronico.email'    => 'Ingresa un correo electrónico válido.',
            'contrasena.required'         => 'La contraseña es obligatoria.',
        ]);

        // 2. Preparar las credenciales utilizando la columna 'correo_electronico'
        $credenciales = [
            'correo_electronico' => $request->correo_electronico,
            'password'           => $request->contrasena, 
        ];

        // 3. Verificar si el usuario existe y está inactivo antes de autenticar
        $usuario = Usuario::where('correo_electronico', $request->correo_electronico)->first();

        if ($usuario && strtolower($usuario->estado) === 'inactivo') {
            return back()
                ->withErrors(['correo_electronico' => 'Su usuario esta inactivo.'])
                ->withInput($request->only('correo_electronico'));
        }

        // 4. Intentar autenticar en el sistema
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

        // 4. Si falla, mostramos siempre el mismo mensaje genérico (sin revelar
        // si el correo existe o no, para no facilitar enumeración de usuarios)
        return back()
            ->withErrors(['correo_electronico' => 'Correo electrónico o contraseña incorrectos.'])
            ->withInput($request->only('correo_electronico'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}