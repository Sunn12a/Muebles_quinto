<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\SincronizaEstadosEquipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class MantenimientoController extends Controller
{
    use SincronizaEstadosEquipo;

    /**
     * Muestra la vista con la lista de mantenimientos y los equipos disponibles para programar.
     */
    public function index(Request $request)
    {
        // Sincroniza automáticamente "En Reparación" / "Disponible" antes de listar
        $this->actualizarEstadosEquipos();

        $buscar = $request->input('search');

        // 1. Total real de mantenimientos en el sistema (independiente de la paginación)
        $totalMantenimientos = DB::table('mantenimientos_preventivos')->count();

        // 2. Obtener los mantenimientos con los datos cruzados de la maquinaria, paginados de 10 en 10
        $query = DB::table('mantenimientos_preventivos')
            ->join('herramientas_maquinaria', 'mantenimientos_preventivos.id_equipo', '=', 'herramientas_maquinaria.id_equipo')
            ->select(
                'mantenimientos_preventivos.*',
                'herramientas_maquinaria.codigo_interno',
                'herramientas_maquinaria.nombre as equipo_nombre'
            )
            ->orderBy('mantenimientos_preventivos.fecha_programada', 'asc');

        // Búsqueda por código interno, nombre del equipo o notas técnicas
        if (!empty($buscar)) {
            $query->where(function($q) use ($buscar) {
                $q->where('herramientas_maquinaria.codigo_interno', 'LIKE', "%{$buscar}%")
                  ->orWhere('herramientas_maquinaria.nombre', 'LIKE', "%{$buscar}%");
            });
        }

        $mantenimientos = $query->paginate(10)->withQueryString();

        // 3. Equipos disponibles para PROGRAMAR un mantenimiento nuevo. Se excluyen:
        //    - Los que ya están 'En Reparación'
        //    - Los que, sin importar su estado actual, ya tienen un mantenimiento
        //      pendiente (fecha_finalizacion NULL) hasta que ese finalice.
        $equiposConMantenimientoPendiente = DB::table('mantenimientos_preventivos')
            ->whereNull('fecha_finalizacion')
            ->pluck('id_equipo');

        $equipos = DB::table('herramientas_maquinaria')
            ->select('id_equipo', 'codigo_interno', 'nombre')
            ->where('categoria', '=', 'Maquinaria') // Columna e indicador correcto del ENUM
            ->where('estado_operativo', '!=', 'En Reparación') // Excluye solo si ya se está reparando
            ->whereNotIn('id_equipo', $equiposConMantenimientoPendiente) // Excluye si ya tiene uno pendiente
            ->get();

        // 3b. Para el modal de EDICIÓN se necesita la lista completa de maquinaria,
        //     porque el mantenimiento que se está editando pertenece a un equipo que
        //     puede haber quedado excluido de $equipos (por estar ya "En Reparación"
        //     o por ser dueño del propio mantenimiento pendiente que se está editando).
        //     La regla de negocio real se sigue validando en el servidor (store/update).
        $equiposEdicion = DB::table('herramientas_maquinaria')
            ->select('id_equipo', 'codigo_interno', 'nombre')
            ->where('categoria', '=', 'Maquinaria')
            ->orderBy('nombre')
            ->get();

        // 4. Calcular mantenimientos en los próximos 7 días para la tarjeta informativa
        $proximos7Dias = DB::table('mantenimientos_preventivos')
            ->whereNull('fecha_finalizacion') // Validado en minúsculas
            ->whereBetween('fecha_programada', [Carbon::today(), Carbon::today()->addDays(7)])
            ->count();

         return view('admin.mantenimientos', compact('mantenimientos', 'equipos', 'equiposEdicion', 'proximos7Dias', 'totalMantenimientos', 'buscar'));
    }

    /**
     * Guarda un nuevo mantenimiento preventivo programado.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_equipo' => 'required|exists:herramientas_maquinaria,id_equipo',
            'fecha_programada' => 'required|date|after_or_equal:today',
            'costo' => 'required|numeric|min:0',
            'notas_tecnicas' => 'nullable|string'
        ], [
            'id_equipo.required' => 'Debe seleccionar un equipo.',
            'id_equipo.exists'   => 'El equipo seleccionado no existe.',
            'fecha_programada.required'      => 'La fecha programada es obligatoria.',
            'fecha_programada.date'          => 'La fecha programada no es válida.',
            'fecha_programada.after_or_equal'=> 'La fecha programada no puede ser anterior a hoy.',
            'costo.required' => 'El costo es obligatorio.',
            'costo.numeric'  => 'El costo debe ser un número.',
            'costo.min'      => 'El costo no puede ser negativo.',
        ]);

        // Reglas de negocio adicionales (defensa en el servidor, más allá de lo que
        // ya se filtra en el <select> del formulario):
        //  - El equipo no puede estar actualmente "En Reparación".
        //  - El equipo no puede tener ya otro mantenimiento pendiente de finalizar.
        $validator->after(function ($validator) use ($request) {
            if (!$request->filled('id_equipo')) {
                return;
            }

            $equipo = DB::table('herramientas_maquinaria')->where('id_equipo', $request->id_equipo)->first();

            if ($equipo && $equipo->estado_operativo === 'En Reparación') {
                $validator->errors()->add('id_equipo', 'Este equipo está actualmente en reparación y no puede recibir un nuevo mantenimiento.');
            }

            $tieneMantenimientoPendiente = DB::table('mantenimientos_preventivos')
                ->where('id_equipo', $request->id_equipo)
                ->whereNull('fecha_finalizacion')
                ->exists();

            if ($tieneMantenimientoPendiente) {
                $validator->errors()->add('id_equipo', 'Este equipo ya tiene un mantenimiento programado pendiente de finalización.');
            }
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::table('mantenimientos_preventivos')->insert([
            'id_equipo' => $request->id_equipo,
            'fecha_programada' => $request->fecha_programada,
            'costo' => $request->costo,
            'notas_tecnicas' => $request->notas_tecnicas,
            'fecha_finalizacion' => null // Columna en minúscula acorde a la base de datos
        ]);

        return redirect()->route('admin.mantenimientos.index')
            ->with('exito', 'Mantenimiento preventivo programado correctamente.');
    }

    /**
     * Actualiza únicamente las notas técnicas desde el modal de visualización.
     */
    public function updateNotas(Request $request, $id)
    {
        $request->validate([
            'notas_tecnicas' => 'nullable|string'
        ], [
            'notas_tecnicas.required' => 'Las notas técnicas no pueden quedar vacías.',
        ]);

        DB::table('mantenimientos_preventivos')
            ->where('id_mantenimiento', $id)
            ->update([
                'notas_tecnicas' => $request->notas_tecnicas
            ]);

        return redirect()->route('admin.mantenimientos.index')
            ->with('exito', 'Notas técnicas actualizadas con éxito.');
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
            ->with('exito', 'El mantenimiento programado fue eliminado de forma definitiva.');
    }

    /**
     * Actualiza un mantenimiento preventivo existente.
     */
    public function update(Request $request, $id)
    {
        $mantenimientoActual = DB::table('mantenimientos_preventivos')->where('id_mantenimiento', $id)->first();

        $validator = Validator::make($request->all(), [
            'id_equipo'          => 'required|exists:herramientas_maquinaria,id_equipo',
            'fecha_programada'   => 'required|date',
            'fecha_finalizacion' => 'nullable|date|after_or_equal:fecha_programada',
            'costo'              => 'required|numeric|min:0',
            'notas_tecnicas'     => 'nullable|string',
        ], [
            'fecha_finalizacion.after_or_equal' => 'El campo :attribute debe ser una fecha posterior o igual a la :date.',
            'id_equipo.required'        => 'Debe seleccionar un equipo.',
            'id_equipo.exists'          => 'El equipo seleccionado no existe.',
            'fecha_programada.required' => 'La fecha programada es obligatoria.',
            'fecha_programada.date'     => 'La fecha programada no es válida.',
            'costo.required'            => 'El costo es obligatorio.',
            'costo.numeric'              => 'El costo debe ser un número.',
            'costo.min'                  => 'El costo no puede ser negativo.',
        ], [
            'fecha_finalizacion' => 'fecha de finalización',
            'fecha_programada'   => 'fecha programada',
        ]);

        // Mismas reglas de negocio que en store(), pero sin bloquear el propio
        // mantenimiento que se está editando: si el equipo elegido es el mismo que
        // ya tenía asignado este mantenimiento, se permite conservarlo aunque esté
        // "En Reparación" o sea el dueño del registro pendiente que se edita.
        $validator->after(function ($validator) use ($request, $id, $mantenimientoActual) {
            if (!$request->filled('id_equipo')) {
                return;
            }

            $esMismoEquipoOriginal = $mantenimientoActual
                && (int) $mantenimientoActual->id_equipo === (int) $request->id_equipo;

            $equipo = DB::table('herramientas_maquinaria')->where('id_equipo', $request->id_equipo)->first();

            if (!$esMismoEquipoOriginal && $equipo && $equipo->estado_operativo === 'En Reparación') {
                $validator->errors()->add('id_equipo', 'Este equipo está actualmente en reparación y no puede recibir un nuevo mantenimiento.');
            }

            $tieneOtroMantenimientoPendiente = DB::table('mantenimientos_preventivos')
                ->where('id_equipo', $request->id_equipo)
                ->whereNull('fecha_finalizacion')
                ->where('id_mantenimiento', '!=', $id)
                ->exists();

            if ($tieneOtroMantenimientoPendiente) {
                $validator->errors()->add('id_equipo', 'Este equipo ya tiene otro mantenimiento programado pendiente de finalización.');
            }
        });

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::table('mantenimientos_preventivos')
            ->where('id_mantenimiento', $id)
            ->update([
                'id_equipo'          => $request->id_equipo,
                'fecha_programada'   => $request->fecha_programada,
                'fecha_finalizacion' => $request->fecha_finalizacion, // Columna en minúscula
                'costo'              => $request->costo,
                'notas_tecnicas'     => $request->notas_tecnicas,
            ]);

        return redirect()->route('admin.mantenimientos.index')
            ->with('exito', 'Mantenimiento preventivo actualizado correctamente.');
    }
}