<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class EquipoController extends Controller
{
    /**
     * Muestra la vista principal con el listado de equipos y contadores.
     */
    public function index()
    {
        // 1. Obtenemos todos los registros de la tabla herramientas_maquinaria
        // Usamos Query Builder para asegurar compatibilidad si no tienes los Modelos Eloquent mapeados
        $equipos = DB::table('herramientas_maquinaria')
            ->leftJoin('proveedores', 'herramientas_maquinaria.id_proveedor', '=', 'proveedores.id_proveedor')
            ->select('herramientas_maquinaria.*', 'proveedores.nombre_proveedor')
            ->get();

        // 2. Traemos la lista de proveedores para llenar el selector del modal "Nuevo Equipo"
        $proveedores = DB::table('proveedores')->get();

        // 3. Retornamos la vista pasando las variables correspondientes
        return view('admin.equipos', compact('equipos', 'proveedores'));
    }

    /**
     * Registra una nueva herramienta o maquinaria en la base de datos.
     */
    public function store(Request $request)
    {
        // Validamos estrictamente basándonos en las restricciones del archivo muebles_quinto.sql
        $request->validate([
            'codigo_interno'    => 'required|string|max:50|unique:herramientas_maquinaria,codigo_interno',
            'nombre'            => 'required|string|max:100',
            'marca'             => 'nullable|string|max:50',
            'categoria'         => 'required|in:Herramienta,Maquinaria',
            'fecha_adquisicion' => 'nullable|date',
            'estado_operativo'  => 'required|in:Disponible,En Reparación,Dañada',
            'id_proveedor'      => 'required|integer|exists:proveedores,id_proveedor',
        ], [
            'codigo_interno.unique' => 'El código interno ya se encuentra registrado.',
            'categoria.in'          => 'La categoría seleccionada no es válida.',
            'estado_operativo.in'   => 'El estado operativo seleccionado no es válido.'
        ]);

        try {
            // Insertamos el registro en la base de datos
            DB::table('herramientas_maquinaria')->insert([
                'codigo_interno'    => $request->input('codigo_interno'),
                'nombre'            => $request->input('nombre'),
                'marca'             => $request->input('marca'),
                'categoria'         => $request->input('categoria'),
                'fecha_adquisicion' => $request->input('fecha_adquisicion'),
                'estado_operativo'  => $request->input('estado_operativo'),
                'id_proveedor'      => $request->input('id_proveedor'),
            ]);

            return redirect()->route('admin.equipos.index')
                             ->with('success', '¡Equipo registrado exitosamente!');

        } catch (Exception $e) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Ocurrió un error al registrar el equipo: ' . $e->getMessage());
        }
    }

    /**
     * Actualiza únicamente el estado operativo desde la misma tabla.
     */
    public function updateStatus(Request $request, $id)
    {
        // Validamos que el estado modificado corresponda al ENUM de la base de datos
        $request->validate([
            'estado_operativo' => 'required|in:Disponible,En Reparación,Dañada'
        ]);

        try {
            // Buscamos el equipo y realizamos el UPDATE correspondiente
            $affected = DB::table('herramientas_maquinaria')
                ->where('id_equipo', $id)
                ->update([
                    'estado_operativo' => $request->input('estado_operativo')
                ]);

            if ($affected === 0) {
                return redirect()->route('admin.equipos.index')
                                 ->with('error', 'No se pudo encontrar el equipo seleccionado.');
            }

            return redirect()->route('admin.equipos.index')
                             ->with('success', 'Estado operativo actualizado correctamente.');

        } catch (Exception $e) {
            return redirect()->route('admin.equipos.index')
                             ->with('error', 'Error al actualizar el estado: ' . $e->getMessage());
        }
    }

    /**
     * Elimina el equipo de la base de datos.
     */
    public function destroy($id)
    {
        try {
            // Verificamos si existen restricciones de clave foránea antes de eliminar
            // Por ejemplo en tu base de datos la tabla `mantenimientos_preventivos` depende de esta.
            // Si la regla en la migración es ON DELETE CASCADE pasará directo, sino dará excepción.
            DB::table('herramientas_maquinaria')->where('id_equipo', $id)->delete();

            return redirect()->route('admin.equipos.index')
                             ->with('success', 'El equipo ha sido eliminado correctamente del sistema.');

        } catch (Exception $e) {
            return redirect()->route('admin.equipos.index')
                             ->with('error', 'No se puede eliminar este equipo porque tiene un historial de mantenimiento asignado.');
        }
    }
}