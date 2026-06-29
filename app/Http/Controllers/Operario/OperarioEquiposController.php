<?php

namespace App\Http\Controllers\Operario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class OperarioEquiposController extends Controller
{
    /**
     * Muestra el listado de equipos para el rol de operario.
     */
    public function index()
    {
    $equipos = DB::table('herramientas_maquinaria')
        ->leftJoin('proveedores', 'herramientas_maquinaria.id_proveedor', '=', 'proveedores.id_proveedor')
        ->select('herramientas_maquinaria.*', 'proveedores.nombre_proveedor')
        ->paginate(10); // Cambiado para segmentar de 10 en 10

    return view('operario.equipos', compact('equipos'));
    }
    /**
     * Actualiza EXCLUSIVAMENTE el estado operativo del equipo.
     */
    public function updateEstado(Request $request, $id)
    {
        // El operario solo tiene permitido alterar el estado operativo
        $request->validate([
            'estado_operativo' => 'required|in:Disponible,En Reparación,Dañada',
        ], [
            'estado_operativo.in' => 'El estado operativo seleccionado no es válido.',
            'estado_operativo.required' => 'Debe seleccionar un estado operativo.',
        ]);

        try {
            DB::table('herramientas_maquinaria')
                ->where('id_equipo', $id)
                ->update([
                    'estado_operativo' => $request->input('estado_operativo'),
                ]);

            return redirect()->route('operario.equipos.index')
                             ->with('success', '¡Estado del equipo actualizado con éxito!');

        } catch (Exception $e) {
            logger("Error al actualizar estado de equipo (operario): " . $e->getMessage());
            return redirect()->route('operario.equipos.index')
                             ->with('error', 'Ocurrió un error al actualizar el estado del equipo. Intenta nuevamente.');
        }
    }
}