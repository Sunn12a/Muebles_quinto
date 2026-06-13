<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // 👈 CAMBIADO: De Usuario a User

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nombre_usuario' => 'required|string',
            'contrasena'     => 'required|string',
        ]);

        // 👈 CAMBIADO: Ahora busca usando el modelo User
        $usuario = User::where('nombre_usuario', $request->nombre_usuario)->first(); 

        if ($usuario && $usuario->intentos_fallidos >= 3) {
            return back()->withErrors([
                'nombre_usuario' => 'Esta cuenta ha sido bloqueada temporalmente.',
            ])->withInput($request->only('nombre_usuario'));
        }

        $credenciales = [
            'nombre_usuario' => $request->nombre_usuario,
            'password'       => $request->contrasena, // Laravel exige que el input de validación se llame 'password' internamente aquí
        ];

        if (Auth::attempt($credenciales)) {
            $usuario->update(['intentos_fallidos' => 0]);
            $request->session()->regenerate();

            return redirect()->intended(route('admin.inventario.index'));
        }

        if ($usuario) {
            $usuario->increment('intentos_fallidos');
            $restantes = 3 - $usuario->intentos_fallidos;
            $mensaje = ($restantes <= 0) 
                ? 'Contraseña incorrecta. Cuenta bloqueada.' 
                : "Contraseña incorrecta. Quedan {$restantes} intento(s).";
        } else {
            $mensaje = 'El usuario no está registrado.';
        }

        return back()->withErrors(['nombre_usuario' => $mensaje])->withInput($request->only('nombre_usuario'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}