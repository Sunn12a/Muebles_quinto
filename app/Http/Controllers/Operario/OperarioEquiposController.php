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
    public function index(Request $request)
    {
        // JOIN a través de la tabla puente proveedor_herramienta
        // (id_proveedor y fecha_adquisicion ya no viven en herramientas_maquinaria)
        $query = DB::table('herramientas_maquinaria')
            ->leftJoin('proveedor_herramienta', 'herramientas_maquinaria.id_equipo', '=', 'proveedor_herramienta.id_equipo')
            ->leftJoin('proveedores', 'proveedor_herramienta.id_proveedor', '=', 'proveedores.id_proveedor')
            ->select(
                'herramientas_maquinaria.*',
                'proveedor_herramienta.id_proveedor',
                'proveedor_herramienta.fecha_adquisicion',
                'proveedores.nombre_proveedor'
            );

        // Búsqueda libre por los campos relevantes del operario
        if ($request->filled('search')) {
            $buscar = $request->input('search');
            $query->where(function ($q) use ($buscar) {
                $q->where('herramientas_maquinaria.codigo_interno', 'like', "%{$buscar}%")
                  ->orWhere('herramientas_maquinaria.nombre', 'like', "%{$buscar}%")
                  ->orWhere('herramientas_maquinaria.estado_operativo', 'like', "%{$buscar}%")
                  ->orWhere('herramientas_maquinaria.categoria', 'like', "%{$buscar}%")
                  ->orWhere('proveedores.nombre_proveedor', 'like', "%{$buscar}%");
            });
        }

        $equipos = $query->paginate(10)->withQueryString();

        $buscar = $request->input('search', '');

        return view('operario.equipos', compact('equipos', 'buscar'));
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
                             ->with('exito', '¡Estado del equipo actualizado con éxito!');

        } catch (Exception $e) {
            logger("Error al actualizar estado de equipo (operario): " . $e->getMessage());
            return redirect()->route('operario.equipos.index')
                             ->with('error', 'Ocurrió un error al actualizar el estado del equipo. Intenta nuevamente.');
        }
    }
}