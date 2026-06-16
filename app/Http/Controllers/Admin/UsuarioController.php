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
        // Obtener todos los usuarios del sistema
        $usuarios = DB::table('usuarios')->get();

        // Calcular métricas para los KPI cards superiores
        $totalUsuarios = $usuarios->count();
        $totalAdministradores = $usuarios->where('rol', 'Administrador')->count();
        $totalOperarios = $usuarios->where('rol', 'Operario')->count();
        
        // Ajustado para contar los que tienen 3 o más intentos (Bloqueados)
        $conIntentosFallidos = $usuarios->where('intentos_fallidos', '>=', 3)->count();
        $rolesDisponibles = 2; // Administrador y Operario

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
        // Validación en el servidor (Capa de seguridad obligatoria)
        $request->validate([
            'nombre_usuario' => 'required|string|max:50|unique:usuarios,nombre_usuario',
            'contrasena' => 'required|string|min:6|confirmed',
            'rol' => 'required|in:Administrador,Operario',
        ], [
            'nombre_usuario.required' => 'El nombre de usuario es obligatorio.',
            'nombre_usuario.unique'   => 'El nombre de usuario ya se encuentra registrado.',
            'contrasena.required'     => 'La contraseña es obligatoria.',
            'contrasena.min'          => 'La contraseña debe tener al menos 6 caracteres.', // <<< ¡Esta es la línea que cambia el mensaje a español!
            'contrasena.confirmed'    => 'Las contraseñas no coinciden.',
            'rol.required'            => 'Debe seleccionar un rol para el usuario.',
        ]);

        // Insertar en la tabla 'usuarios' usando Query Builder según tu estructura .sql
        DB::table('usuarios')->insert([
            'nombre_usuario' => $request->nombre_usuario,
            'contrasena' => Hash::make($request->contrasena), // Encriptación segura
            'rol' => $request->rol,
            'intentos_fallidos' => 0
        ]);

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario creado correctamente.');
    }

    // ──────────────────────────────────────────────────────────────
    // ¡AÑADE ESTA FUNCIÓN AQUÍ (ANTES DE LA ÚLTIMA LLAVE)!
    // ──────────────────────────────────────────────────────────────
    public function destroy($id)
    {
        // Buscar y eliminar el registro en la tabla 'usuarios'
        $eliminado = DB::table('usuarios')->where('id_usuario', $id)->delete();

        if ($eliminado) {
            return redirect()->route('admin.usuarios.index')->with('success', 'Usuario eliminado permanentemente del sistema.');
        }

        return redirect()->route('admin.usuarios.index')->with('error', 'No se pudo encontrar al usuario para eliminarlo.');
    }
    // Actualizar nombre de usuario y su estado de bloqueo
public function update(Request $request, $id)
{
    $request->validate([
        'nombre_usuario' => 'required|string|max:50|unique:usuarios,nombre_usuario,' . $id . ',id_usuario',
        'estado' => 'required|in:Normal,Bloqueado',
    ], [
        'nombre_usuario.required' => 'El nombre de usuario no puede quedar vacío.',
        'nombre_usuario.unique'   => 'Este nombre de usuario ya está siendo usado por otra persona.',
    ]);

    $intentos = ($request->estado === 'Bloqueado') ? 3 : 0;

    DB::table('usuarios')
        ->where('id_usuario', $id)
        ->update([
            'nombre_usuario' => $request->nombre_usuario,
            'intentos_fallidos' => $intentos
        ]);

    return redirect()->route('admin.usuarios.index')->with('success', 'Usuario actualizado correctamente.');
}

} // <--- Esta es la última llave que cierra la clase UsuarioController