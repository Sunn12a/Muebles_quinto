<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Usamos DB query builder para máxima compatibilidad

class ClienteController extends Controller
{

    /**
     * Muestra el directorio de clientes
     */
    public function index()
    {
        // Trae todos los clientes
        $clientes = DB::table('clientes')->get();

        // Al no existir 'created_at', tomamos como "Nuevos" los últimos 5 registros añadidos 
        // basándonos en el orden descendente de su ID primario.
        $clientesMes = DB::table('clientes')
            ->orderBy('id_cliente', 'desc') // Ordena del más nuevo al más viejo
            ->take(5) // Toma los últimos 5
            ->count();

        return view('admin.clientes', compact('clientes', 'clientesMes'));
    }
    /**
     * Registra un nuevo cliente
     */
    public function store(Request $request)
    {
        $request->validate([
            'cedula_nit'      => 'required|string|max:20',
            'nombre_completo' => 'required|string|max:100',
            'telefono'        => 'required|string|max:20',
            'correo_electronico'  => 'required|email|max:100',
        ]);

        DB::table('clientes')->insert([
            'cedula_nit'      => $request->cedula_nit,
            'nombre_completo' => $request->nombre_completo,
            'telefono'        => $request->telefono,
            'correo_electronico'  => $request->correo_electronico,
            // Si tu tabla usa timestamps automáticos (created_at/updated_at), descomenta las siguientes líneas:
            // 'created_at'   => now(),
            // 'updated_at'   => now(),
        ]);

        return redirect()->route('admin.clientes')->with('exito', '¡Cliente registrado correctamente!');
    }

    /**
     * Actualiza los datos de un cliente existente
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'cedula_nit'      => 'required|string|max:20',
            'nombre_completo' => 'required|string|max:100',
            'telefono'        => 'required|string|max:20',
            'correo_electronico'  => 'required|email|max:100',
        ]);

        // Ajusta 'id_cliente' si la llave primaria de tu tabla se llama de otra forma
        DB::table('clientes')->where('id_cliente', $id)->update([
            'cedula_nit'      => $request->cedula_nit,
            'nombre_completo' => $request->nombre_completo,
            'telefono'        => $request->telefono,
            'correo_electronico'  => $request->correo_electronico,
            // 'updated_at'   => now(),
        ]);

        return redirect()->route('admin.clientes')->with('exito', '¡Datos del cliente actualizados con éxito!');
    }

    /**
     * Elimina un cliente del sistema
     */
    public function destroy($id)
    {
        // Ajusta 'id_cliente' según tu llave primaria
        DB::table('clientes')->where('id_cliente', $id)->delete();

        return redirect()->route('admin.clientes')->with('exito', 'El cliente ha sido eliminado del directorio.');
    }
}