<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MantenimientoController extends Controller
{
    /**
     * Muestra la vista con la lista de mantenimientos y los equipos disponibles para programar.
     */
    public function index()
    {
        // 1. Obtener los mantenimientos con los datos cruzados de la maquinaria
        $mantenimientos = DB::table('mantenimientos_preventivos')
            ->join('herramientas_maquinaria', 'mantenimientos_preventivos.id_equipo', '=', 'herramientas_maquinaria.id_equipo')
            ->select(
                'mantenimientos_preventivos.*',
                'herramientas_maquinaria.codigo_interno',
                'herramientas_maquinaria.nombre as equipo_nombre'
            )
            ->orderBy('mantenimientos_preventivos.fecha_programada', 'asc')
            ->get();

        // 2. Obtener los equipos disponibles para llenar el select del modal
        $equipos = DB::table('herramientas_maquinaria')
            ->select('id_equipo', 'codigo_interno', 'nombre')
            ->where('estado_operativo', '!=', 'Dañada')
            ->get();

        // 3. Calcular mantenimientos en los próximos 7 días para la tarjeta informativa
        $proximos7Dias = DB::table('mantenimientos_preventivos')
            ->whereNull('fecha_finalizacion') // Corregido a minúscula
            ->whereBetween('fecha_programada', [Carbon::today(), Carbon::today()->addDays(7)])
            ->count();

         return view('admin.mantenimientos', compact('mantenimientos', 'equipos', 'proximos7Dias'));
    }

    /**
     * Guarda un nuevo mantenimiento preventivo programado.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_equipo' => 'required|exists:herramientas_maquinaria,id_equipo',
            'fecha_programada' => 'required|date|after_or_equal:today',
            'costo' => 'required|numeric|min:0',
            'notas_tecnicas' => 'nullable|string'
        ]);

        DB::table('mantenimientos_preventivos')->insert([
            'id_equipo' => $request->id_equipo,
            'fecha_programada' => $request->fecha_programada,
            'costo' => $request->costo,
            'notas_tecnicas' => $request->notas_tecnicas,
            'fecha_finalizacion' => null // Corregido a minúscula
        ]);

        return redirect()->route('admin.mantenimientos.index')
            ->with('success', 'Mantenimiento preventivo programado correctamente.');
    }

    /**
     * Actualiza únicamente las notas técnicas desde el modal de visualización.
     */
    public function updateNotas(Request $request, $id)
    {
        $request->validate([
            'notas_tecnicas' => 'required|string'
        ]);

        DB::table('mantenimientos_preventivos')
            ->where('id_mantenimiento', $id)
            ->update([
                'notas_tecnicas' => $request->notas_tecnicas
            ]);

        return redirect()->route('admin.mantenimientos.index')
            ->with('success', 'Notas técnicas actualizadas con éxito.');
    }

    /**
     * Elimina un mantenimiento programado.
     */
    public function destroy($id)
    {
        DB::table('mantenimientos_preventivos')
            ->where('id_mantenimiento', $id)
            ->delete();

        return redirect()->route('admin.mantenimientos.index')
            ->with('success', 'El mantenimiento programado fue eliminado de forma definitiva.');
    }

    /**
     * Actualiza un mantenimiento preventivo existente.
     */
    public function update(Request $request, $id)
    {
        // 1. Validar los datos con mensajes personalizados en español
        $request->validate([
            'id_equipo'          => 'required|exists:herramientas_maquinaria,id_equipo',
            'fecha_programada'   => 'required|date',
            'fecha_finalizacion' => 'nullable|date|after_or_equal:fecha_programada',
            'costo'              => 'required|numeric|min:0',
            'notas_tecnicas'     => 'nullable|string',
        ], [
            // Mensaje específico para la regla after_or_equal
            'fecha_finalizacion.after_or_equal' => 'El campo :attribute debe ser una fecha posterior o igual a la :date.',
        ], [
            // Traducir los nombres de los campos para que se vean bien en el error
            'fecha_finalizacion' => 'fecha de finalización',
            'fecha_programada'   => 'fecha programada',
        ]);

        // 2. Ejecutar la actualización en la tabla mediante Query Builder
        DB::table('mantenimientos_preventivos')
            ->where('id_mantenimiento', $id)
            ->update([
                'id_equipo'          => $request->id_equipo,
                'fecha_programada'   => $request->fecha_programada,
                'fecha_finalizacion' => $request->fecha_finalizacion, // Corregido a minúscula
                'costo'              => $request->costo,
                'notas_tecnicas'     => $request->notas_tecnicas,
            ]);

        // 3. Redireccionar de vuelta al módulo con un mensaje de éxito limpio
        return redirect()->route('admin.mantenimientos.index')
            ->with('success', 'Mantenimiento preventivo actualizado correctamente.');
    }
}