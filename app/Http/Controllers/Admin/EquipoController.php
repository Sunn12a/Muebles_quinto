<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = DB::table('herramientas_maquinaria')
            ->leftJoin('proveedores', 'herramientas_maquinaria.id_proveedor', '=', 'proveedores.id_proveedor')
            ->select('herramientas_maquinaria.*', 'proveedores.nombre_proveedor')
            ->get();

        $proveedores = DB::table('proveedores')->get();

        return view('admin.equipos', compact('equipos', 'proveedores'));
    }

    public function store(Request $request)
    {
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
     * Actualiza únicamente los 5 campos seleccionados mediante el modal moderno
     */
    public function update(Request $request, $id)
    {
        // 1. Validar únicamente las 5 propiedades editables
        $request->validate([
            'marca'             => 'nullable|string|max:50',
            'categoria'         => 'required|in:Herramienta,Maquinaria',
            'fecha_adquisicion' => 'nullable|date',
            'estado_operativo'  => 'required|in:Disponible,En Reparación,Dañada',
            'id_proveedor'      => 'required|integer|exists:proveedores,id_proveedor',
        ], [
            'categoria.in'        => 'La categoría seleccionada no es válida.',
            'estado_operativo.in' => 'El estado operativo seleccionado no es válido.',
            'id_proveedor.exists' => 'El proveedor seleccionado no existe en el sistema.'
        ]);

        try {
            // 2. Ejecutar la actualización selectiva
            DB::table('herramientas_maquinaria')
                ->where('id_equipo', $id)
                ->update([
                    'marca'             => $request->input('marca'),
                    'categoria'         => $request->input('categoria'),
                    'fecha_adquisicion' => $request->input('fecha_adquisicion'),
                    'estado_operativo'  => $request->input('estado_operativo'),
                    'id_proveedor'      => $request->input('id_proveedor'),
                ]);

            return redirect()->route('admin.equipos.index')
                             ->with('success', '¡Equipo actualizado correctamente!');

        } catch (Exception $e) {
            return redirect()->route('admin.equipos.index')
                             ->with('error', 'Error al actualizar el equipo: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::table('herramientas_maquinaria')->where('id_equipo', $id)->delete();
            return redirect()->route('admin.equipos.index')
                             ->with('success', 'El equipo ha sido eliminado correctamente del sistema.');

        } catch (Exception $e) {
            return redirect()->route('admin.equipos.index')
                             ->with('error', 'No se puede eliminar este equipo porque tiene un historial de mantenimiento asignado.');
        }
    }
}