<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class EquipoController extends Controller
{
    public function index(Request $request)
    {
        // 🌟 Estadísticas calculadas sobre el TOTAL real de la tabla (no solo la página actual)
        $totalEquipos      = DB::table('herramientas_maquinaria')->count();
        $equiposDisponible = DB::table('herramientas_maquinaria')->where('estado_operativo', 'Disponible')->count();
        $equiposReparacion = DB::table('herramientas_maquinaria')->where('estado_operativo', 'En Reparación')->count();
        $equiposDanada     = DB::table('herramientas_maquinaria')->where('estado_operativo', 'Dañada')->count();

        // 🌟 Listado paginado de 10 en 10, igual que el resto de las tablas del sistema
        $equipos = DB::table('herramientas_maquinaria')
            ->leftJoin('proveedores', 'herramientas_maquinaria.id_proveedor', '=', 'proveedores.id_proveedor')
            ->select('herramientas_maquinaria.*', 'proveedores.nombre_proveedor')
            ->orderBy('herramientas_maquinaria.id_equipo', 'desc')
            ->paginate(10);

        $proveedores = DB::table('proveedores')->get();

        return view('admin.equipos', compact(
            'equipos', 'proveedores', 'totalEquipos', 'equiposDisponible', 'equiposReparacion', 'equiposDanada'
        ));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'codigo_interno'    => 'required|string|max:30|unique:herramientas_maquinaria,codigo_interno',
                'nombre'            => 'required|string|max:100',
                'marca'             => 'nullable|string|max:50',
                'categoria'         => 'required|in:Herramienta,Maquinaria',
                'fecha_adquisicion' => 'nullable|date',
                'estado_operativo'  => 'required|in:Disponible,En Reparación,Dañada',
                'id_proveedor'      => 'required|integer|exists:proveedores,id_proveedor',
            ], [
                'codigo_interno.unique' => 'Ya existe un equipo registrado con ese código interno.',
                'categoria.in'          => 'La categoría seleccionada no es válida.',
                'estado_operativo.in'   => 'El estado operativo seleccionado no es válida.',
                'id_proveedor.exists'   => 'El proveedor seleccionado no existe.'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Tomamos el primer mensaje de validación (incluye el de código duplicado)
            // y lo enviamos por el mismo canal session('error') que usa el resto del módulo
            return redirect()->back()
                             ->withInput()
                             ->with('error', collect($e->errors())->flatten()->first());
        }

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
            logger("Error al registrar equipo: " . $e->getMessage());
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Ocurrió un error al registrar el equipo. Intenta nuevamente.');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'marca'             => 'nullable|string|max:50',
                'categoria'         => 'required|in:Herramienta,Maquinaria',
                'fecha_adquisicion' => 'nullable|date',
                'estado_operativo'  => 'required|in:Disponible,En Reparación,Dañada',
                'id_proveedor'      => 'required|integer|exists:proveedores,id_proveedor',
            ], [
                'categoria.in'        => 'La categoría seleccionada no es válida.',
                'estado_operativo.in' => 'El estado operativo seleccionado no es válida.',
                'id_proveedor.exists' => 'El proveedor seleccionado no existe en el sistema.'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('admin.equipos.index')
                             ->with('error', collect($e->errors())->flatten()->first());
        }

        try {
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
            logger("Error al actualizar equipo: " . $e->getMessage());
            return redirect()->route('admin.equipos.index')
                             ->with('error', 'Ocurrió un error al actualizar el equipo. Intenta nuevamente.');
        }
    }

    // Deshabilitado por requerimientos del sistema
    public function destroy($id)
    {
        return redirect()->route('admin.equipos.index')
                         ->with('error', 'La acción de eliminar equipos está deshabilitada en esta versión del sistema.');
    }
}