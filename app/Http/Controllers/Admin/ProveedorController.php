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
/**
     * Muestra el listado de proveedores con paginación y estadísticas.
     */
    public function index(Request $request)
    {
        $buscar = $request->input('search');

        $query = DB::table('proveedores');

        if (!empty($buscar)) {
            $query->where('nombre_proveedor', 'LIKE', "%{$buscar}%")
                  ->orWhere('nit_cc', 'LIKE', "%{$buscar}%");
        }

        // 🌟 CAMBIO: Reemplazamos ->get() por paginación de 10 registros
        $proveedores = $query->paginate(10);

        // ESTADÍSTICAS EN BASE A TUS LLAVES FORÁNEAS (Se mantienen intactas)
        $totalProveedores = DB::table('proveedores')->count();
        $proveedoresMateriales = DB::table('materias_primas')->distinct()->count('id_proveedor');
        $proveedoresMaquinaria = DB::table('herramientas_maquinaria')->distinct()->count('id_proveedor');

        return view('admin.proveedores', compact(
            'proveedores', 'buscar', 'totalProveedores', 'proveedoresMateriales', 'proveedoresMaquinaria'
        ));
    }

    /**
     * Registrar proveedor
     */
    /**
     * Registrar proveedor
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre_proveedor' => 'required|string|max:100',
            // 🌟 Aplicando tu regex para el NIT
            'nit_cc'           => ['required', 'max:15', 'regex:/^\d{4,10}-\d{1}$/'],
            // 🌟 Aplicando tu regex para el Teléfono
            'telefono'         => ['required', 'max:15', 'regex:/^\+?\d{7,14}$/'],
            'correo'           => 'nullable|email|max:100',
            'direccion'        => 'nullable|string|max:255',
        ], [
            // Mensajes personalizados opcionales para que el usuario entienda el error
            'nit_cc.regex'     => 'El formato del NIT debe ser válido (Ej: 1234-5 o 1234567890-1).',
            'telefono.regex'   => 'El teléfono solo debe contener números y opcionalmente el símbolo + (Ej: +573124567890 o 3124567).',
        ]);

        DB::table('proveedores')->insert([
            'nombre_proveedor' => $request->input('nombre_proveedor'),
            'nit_cc'          => $request->input('nit_cc'),
            'telefono'         => $request->input('telefono'),
            'correo'           => $request->input('correo'),
            'direccion'        => $request->input('direccion'),
        ]);

        return redirect()->route('admin.proveedores')->with('exito', 'Proveedor registrado correctamente.');
    }

    /**
     * Actualizar proveedor
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_proveedor' => 'required|string|max:100',
            // 🌟 Aplicando tu regex para el NIT
            'nit_cc'           => ['required', 'max:15', 'regex:/^\d{4,10}-\d{1}$/'],
            // 🌟 Aplicando tu regex para el Teléfono
            'telefono'         => ['required', 'max:15', 'regex:/^\+?\d{7,14}$/'],
            'correo'           => 'nullable|email|max:100',
            'direccion'        => 'nullable|string|max:255',
        ], [
            'nit_cc.regex'     => 'El formato del NIT debe ser válido (Ej: 1234-5 o 1234567890-1).',
            'telefono.regex'   => 'El teléfono solo debe contener números y opcionalmente el símbolo +.',
        ]);

        DB::table('proveedores')
            ->where('id_proveedor', $id)
            ->update([
                'nombre_proveedor' => $request->input('nombre_proveedor'),
                'nit_cc'          => $request->input('nit_cc'),
                'telefono'         => $request->input('telefono'),
                'correo'           => $request->input('correo'),
                'direccion'        => $request->input('direccion'),
            ]);

        return redirect()->route('admin.proveedores')->with('exito', 'Información del proveedor actualizada con éxito.');
    }

    
    
}