<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProveedorController extends Controller
{
    /**
     * Muestra el listado de proveedores (Vista directa admin/proveedores.blade.php)
     */
    public function index(Request $request)
{
    $buscar = $request->input('search');

    $query = DB::table('proveedores');

    if (!empty($buscar)) {
        $query->where('nombre_proveedor', 'LIKE', "%{$buscar}%")
              ->orWhere('nit_rut', 'LIKE', "%{$buscar}%");
    }

    $proveedores = $query->get();

    // 🌟 NUEVAS ESTADÍSTICAS EN BASE A TUS LLAVES FORÁNEAS
    // 1. Total general de proveedores
    $totalProveedores = DB::table('proveedores')->count();
    
    // 2. Cuenta cuántos proveedores distintos están en la tabla de materias primas
    $proveedoresMateriales = DB::table('materias_primas')->distinct()->count('id_proveedor');
    
    // 3. Cuenta cuántos proveedores distintos están en la tabla de herramientas y maquinaria
    $proveedoresMaquinaria = DB::table('herramientas_maquinaria')->distinct()->count('id_proveedor');

    // Enviamos las 3 variables nuevas a la vista
    return view('admin.proveedores', compact(
        'proveedores', 
        'totalProveedores', 
        'proveedoresMateriales', 
        'proveedoresMaquinaria', 
        'buscar'
    ));
}

    /**
     * Registrar proveedor
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre_proveedor' => 'required|string|max:255',
            'nit_rut'          => 'nullable|string|max:50',
            'telefono'         => 'nullable|string|max:50',
            'correo'           => 'nullable|email|max:255',
            'direccion'        => 'nullable|string|max:255',
        ]);

        DB::table('proveedores')->insert([
            'nombre_proveedor' => $request->input('nombre_proveedor'),
            'nit_rut'          => $request->input('nit_rut'),
            'telefono'         => $request->input('telefono'),
            'correo'           => $request->input('correo'),
            'direccion'        => $request->input('direccion'),
        ]);

        // 🌟 CORRECCIÓN: Redirección limpia
        return redirect()->route('admin.proveedores')->with('exito', 'Proveedor registrado correctamente.');
    }

    /**
     * Actualizar proveedor
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_proveedor' => 'required|string|max:255',
            'nit_rut'          => 'nullable|string|max:50',
            'telefono'         => 'nullable|string|max:50',
            'correo'           => 'nullable|email|max:255',
            'direccion'        => 'nullable|string|max:255',
        ]);

        DB::table('proveedores')
            ->where('id_proveedor', $id)
            ->update([
                'nombre_proveedor' => $request->input('nombre_proveedor'),
                'nit_rut'          => $request->input('nit_rut'),
                'telefono'         => $request->input('telefono'),
                'correo'           => $request->input('correo'),
                'direccion'        => $request->input('direccion'),
            ]);

        // 🌟 CORRECCIÓN: Redirección limpia
        return redirect()->route('admin.proveedores')->with('exito', 'Información del proveedor actualizada con éxito.');
    }

    /**
     * Eliminar proveedor
     */
    public function destroy($id)
    {
        try {
            DB::table('proveedores')->where('id_proveedor', $id)->delete();
            return redirect()->route('admin.proveedores')->with('exito', 'Proveedor eliminado con éxito.');
        } catch (\Exception $e) {
            return redirect()->route('admin.proveedores')->with('exito', 'No se puede eliminar el proveedor porque tiene materias primas asociadas.');
        }
    }
}