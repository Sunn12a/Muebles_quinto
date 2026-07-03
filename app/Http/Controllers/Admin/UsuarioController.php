<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $totalUsuarios        = DB::table('usuarios')->count();
        $totalAdministradores = DB::table('usuarios')->where('rol', 'Administrador')->count();
        $totalOperarios       = DB::table('usuarios')->where('rol', 'Operario')->count();
        $conIntentosFallidos  = DB::table('usuarios')->where('estado', 'Inactivo')->count();
        $rolesDisponibles     = 2;

        $query = DB::table('usuarios')->orderBy('id_usuario', 'desc');

        if ($request->filled('search')) {
            $query->where('nombre_usuario', 'like', '%' . $request->get('search') . '%');
        }

        if ($request->filled('rol')) {
            $query->where('rol', $request->get('rol'));
        }

        if ($request->filled('estado_usr')) {
            $query->where('estado', $request->get('estado_usr'));
        }

        $usuarios = $query->paginate(10)->withQueryString();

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
        try {
            $request->validate([
                'nombre_usuario' => 'required|string|max:50',
                'correo_electronico' => [
                    'required',
                    'email',
                    'max:100',
                    'regex:/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/', // Exige dominio completo con extensión (ej: .com, .co)
                    'unique:usuarios,correo_electronico',
                ],
                'contrasena' => 'required|string|min:8|confirmed',
                'rol' => 'required|in:Administrador,Operario',
            ], [
                'nombre_usuario.required' => 'El nombre de usuario es obligatorio.',
                'correo_electronico.required' => 'El correo electrónico es obligatorio.',
                'correo_electronico.email' => 'Ingrese un formato de correo válido.',
                'correo_electronico.regex' => 'El correo electrónico debe incluir un dominio completo (ej: usuario@correo.com).',
                'correo_electronico.unique' => 'Ya existe un usuario registrado con ese correo electrónico.',
                'contrasena.required'     => 'La contraseña es obligatoria.',
                'contrasena.min'          => 'La contraseña debe tener al menos 6 caracteres.',
                'contrasena.confirmed'    => 'Las contraseñas no coinciden.',
                'rol.required'            => 'Debe seleccionar un rol para el usuario.',
                'nombre_usuario.max'      => 'El nombre de usuario no puede superar los 50 caracteres.',
                'correo_electronico.max' => 'El correo no puede superar los 100 caracteres.',
                'rol.in'                  => 'El rol seleccionado no es válido.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Enrutamos el primer mensaje de validación (incluye duplicados de nombre/correo)
            // por el mismo canal session('error') que usa el resto de módulos
            return redirect()->route('admin.usuarios.index')
                             ->withInput()
                             ->with('error', collect($e->errors())->flatten()->first());
        }

        DB::table('usuarios')->insert([
            'nombre_usuario' => $request->nombre_usuario,
            'contrasena' => Hash::make($request->contrasena), 
            'rol' => $request->rol,
            'correo_electronico' => $request->correo_electronico,
            'estado' => 'Activo'
        ]);

        return redirect()->route('admin.usuarios.index')->with('exito', 'Usuario creado correctamente.');
    }

    public function update(Request $request, $id)
    {
        // Evitar que el admin logueado se desactive a sí mismo
        if ((int)$id === Auth::id() && $request->input('estado') === 'Inactivo') {
            return redirect()->back()->with('error', 'No puedes desactivar tu propia cuenta.');
        }

        try {
            $request->validate([
                'nombre_usuario' => 'required|string|max:50',
                'correo_electronico' => [
                    'required',
                    'email',
                    'max:100',
                    'regex:/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/', // Exige dominio completo con extensión (ej: .com, .co)
                    'unique:usuarios,correo_electronico,' . $id . ',id_usuario',
                ],
                'estado' => 'required|in:Activo,Inactivo',
            ], [
                'nombre_usuario.required' => 'El nombre de usuario no puede quedar vacío.',
                'correo_electronico.required' => 'El correo electrónico es requerido.',
                'correo_electronico.email' => 'Ingrese un formato de correo válido.',
                'correo_electronico.regex' => 'El correo electrónico debe incluir un dominio completo (ej: usuario@correo.com).',
                'correo_electronico.unique' => 'Ya existe un usuario registrado con ese correo electrónico.',
                'nombre_usuario.max'      => 'El nombre de usuario no puede superar los 50 caracteres.',
                'correo_electronico.max' => 'El correo no puede superar los 100 caracteres.',
                'estado.required'        => 'Debe seleccionar un estado.',
                'estado.in'               => 'El estado seleccionado no es válido.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('admin.usuarios.index')
                             ->with('error', collect($e->errors())->flatten()->first());
        }

        DB::table('usuarios')
            ->where('id_usuario', $id)
            ->update([
                'nombre_usuario' => $request->nombre_usuario,
                'correo_electronico' => $request->correo_electronico,
                'estado' => $request->estado
            ]);

        return redirect()->route('admin.usuarios.index')->with('exito', 'Usuario actualizado correctamente.');
    }
}