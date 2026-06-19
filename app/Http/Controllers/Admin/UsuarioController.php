<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = DB::table('usuarios')->get();

        $totalUsuarios = $usuarios->count();
        $totalAdministradores = $usuarios->where('rol', 'Administrador')->count();
        $totalOperarios = $usuarios->where('rol', 'Operario')->count();
        
        $conIntentosFallidos = $usuarios->where('estado', 'Inactivo')->count();
        $rolesDisponibles = 2; 

        return view('admin.usuarios', compact(
            'usuarios', 
            'totalUsuarios', 
            'totalAdministradores', 
            'totalOperarios', 
            'conIntentosFallidos',
            'rolesDisponibles'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_usuario' => 'required|string|max:50|unique:usuarios,nombre_usuario',
            'correo_electronico' => 'required|email|max:100|unique:usuarios,correo_electronico',
            'contrasena' => 'required|string|min:6|confirmed',
            'rol' => 'required|in:Administrador,Operario',
        ], [
            'nombre_usuario.required' => 'El nombre de usuario es obligatorio.',
            'nombre_usuario.unique'   => 'El nombre de usuario ya se encuentra registrado.',
            'correo_electronico.required' => 'El correo electrónico es obligatorio.',
            'correo_electronico.email' => 'Ingrese un formato de correo válido.',
            'correo_electronico.unique' => 'Este correo ya está registrado.',
            'contrasena.required'     => 'La contraseña es obligatoria.',
            'contrasena.min'          => 'La contraseña debe tener al menos 6 caracteres.',
            'contrasena.confirmed'    => 'Las contraseñas no coinciden.',
            'rol.required'            => 'Debe seleccionar un rol para el usuario.',
        ]);

        DB::table('usuarios')->insert([
            'nombre_usuario' => $request->nombre_usuario,
            'contrasena' => Hash::make($request->contrasena), 
            'rol' => $request->rol,
            'correo_electronico' => $request->correo_electronico,
            'estado' => 'Activo'
        ]);

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario creado correctamente.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_usuario' => 'required|string|max:50|unique:usuarios,nombre_usuario,' . $id . ',id_usuario',
            'correo_electronico' => 'required|email|max:100|unique:usuarios,correo_electronico,' . $id . ',id_usuario',
            'estado' => 'required|in:Activo,Inactivo',
        ], [
            'nombre_usuario.required' => 'El nombre de usuario no puede quedar vacío.',
            'nombre_usuario.unique'   => 'Este nombre de usuario ya está siendo usado por otra persona.',
            'correo_electronico.required' => 'El correo electrónico es requerido.',
        ]);

        DB::table('usuarios')
            ->where('id_usuario', $id)
            ->update([
                'nombre_usuario' => $request->nombre_usuario,
                'correo_electronico' => $request->correo_electronico,
                'estado' => $request->estado
            ]);

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }
}