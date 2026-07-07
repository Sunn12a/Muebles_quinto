<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\SincronizaEstadosEquipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Exception;

class EquipoController extends Controller
{
    use SincronizaEstadosEquipo;

    public function index(Request $request)
    {
        // Sincroniza automáticamente "En Reparación" / "Disponible" antes de listar
        $this->actualizarEstadosEquipos();

        $buscar = $request->input('search');
        $filtrarMarca = $request->input('marca');
        $filtrarCategoria = $request->input('categoria');
        $filtrarEstado = $request->input('estado_operativo');
        $filtrarProveedor = $request->input('id_proveedor');

        // Consulta base con JOIN a través de la tabla puente proveedor_herramienta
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

        // Filtro de búsqueda general por nombre, código, estado operativo o proveedor
        if (!empty($buscar)) {
            $query->where(function($q) use ($buscar) {
                $q->where('herramientas_maquinaria.nombre', 'LIKE', "%{$buscar}%")
                  ->orWhere('herramientas_maquinaria.codigo_interno', 'LIKE', "%{$buscar}%")
                  ->orWhere('proveedores.nombre_proveedor', 'LIKE', "%{$buscar}%");
            });
        }

        // Filtro por marca
        if (!empty($filtrarMarca)) {
            $query->where('herramientas_maquinaria.marca', $filtrarMarca);
        }

        // Filtro por categoría
        if (!empty($filtrarCategoria)) {
            $query->where('herramientas_maquinaria.categoria', $filtrarCategoria);
        }

        // Filtro por estado operativo
        if (!empty($filtrarEstado)) {
            $query->where('herramientas_maquinaria.estado_operativo', $filtrarEstado);
        }

        // Filtro por proveedor
        if (!empty($filtrarProveedor)) {
            $query->where('proveedor_herramienta.id_proveedor', $filtrarProveedor);
        }

        // 🌟 Listado paginado de 10 en 10
        $equipos = $query->orderBy('herramientas_maquinaria.id_equipo', 'desc')->paginate(10)->withQueryString();

        // 🌟 Estadísticas calculadas sobre el TOTAL real de la tabla (no solo la página actual)
        $totalEquipos      = DB::table('herramientas_maquinaria')->count();
        $equiposDisponible = DB::table('herramientas_maquinaria')->where('estado_operativo', 'Disponible')->count();
        $equiposReparacion = DB::table('herramientas_maquinaria')->where('estado_operativo', 'En Reparación')->count();
        $equiposDanada     = DB::table('herramientas_maquinaria')->where('estado_operativo', 'Dañada')->count();

        // Obtener listas únicas para los filtros
        $marcasDisponibles = DB::table('herramientas_maquinaria')->distinct()->whereNotNull('marca')->pluck('marca');
        $categoriasDisponibles = DB::table('herramientas_maquinaria')->distinct()->pluck('categoria');
        $estadosDisponibles = DB::table('herramientas_maquinaria')->distinct()->pluck('estado_operativo');
        $proveedores = DB::table('proveedores')
            ->select('id_proveedor', 'nombre_proveedor')
            ->where('estado', 'Activo')
            ->get();

        return view('admin.equipos', compact(
            'equipos', 'proveedores', 'totalEquipos', 'equiposDisponible', 'equiposReparacion', 'equiposDanada',
            'buscar', 'filtrarMarca', 'filtrarCategoria', 'filtrarEstado', 'filtrarProveedor',
            'marcasDisponibles', 'categoriasDisponibles', 'estadosDisponibles'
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
                'fecha_adquisicion' => 'nullable|date|before_or_equal:today',
                // Al registrar un equipo nuevo solo puede quedar Disponible o Dañada.
                // "En Reparación" es un estado que el sistema asigna automáticamente
                // cuando se programa un mantenimiento, nunca al crear el equipo.
                'estado_operativo'  => 'required|in:Disponible,Dañada',
                'id_proveedor'      => 'required|integer|exists:proveedores,id_proveedor',
            ], [
                'codigo_interno.unique' => 'Ya existe un equipo registrado con ese código interno.',
                'categoria.in'          => 'La categoría seleccionada no es válida.',
                'estado_operativo.in'   => 'El estado operativo solo puede ser Disponible o Dañada al registrar un equipo.',
                'id_proveedor.exists'   => 'El proveedor seleccionado no existe.',
                'codigo_interno.required'    => 'El código interno es obligatorio.',
                'codigo_interno.max'         => 'El código interno no puede superar los 30 caracteres.',
                'nombre.required'            => 'El nombre del equipo es obligatorio.',
                'nombre.max'                 => 'El nombre no puede superar los 100 caracteres.',
                'marca.max'                  => 'La marca no puede superar los 50 caracteres.',
                'fecha_adquisicion.date'          => 'La fecha de adquisición no es válida.',
                'fecha_adquisicion.before_or_equal' => 'La fecha de adquisición no puede ser posterior a la fecha actual.',
                'categoria.required'         => 'Debe seleccionar una categoría.',
                'estado_operativo.required'  => 'Debe seleccionar un estado operativo.',
                'id_proveedor.required'      => 'Debe seleccionar un proveedor.',
                'id_proveedor.integer'       => 'El proveedor seleccionado no es válido.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Tomamos el primer mensaje de validación (incluye el de código duplicado)
            // y lo enviamos por el mismo canal session('error') que usa el resto del módulo
            return redirect()->back()
                             ->withInput()
                             ->with('error', collect($e->errors())->flatten()->first());
        }

        try {
            DB::transaction(function () use ($request) {
                $idEquipo = DB::table('herramientas_maquinaria')->insertGetId([
                    'codigo_interno'    => $request->input('codigo_interno'),
                    'nombre'            => $request->input('nombre'),
                    'marca'             => $request->input('marca'),
                    'categoria'         => $request->input('categoria'),
                    'estado_operativo'  => $request->input('estado_operativo'),
                ]);

                // La relación con el proveedor (y su fecha_adquisicion) ahora
                // se guarda en la tabla puente proveedor_herramienta
                DB::table('proveedor_herramienta')->insert([
                    'id_proveedor'      => $request->input('id_proveedor'),
                    'id_equipo'         => $idEquipo,
                    'fecha_adquisicion' => $request->input('fecha_adquisicion'),
                ]);
            });

            return redirect()->route('admin.equipos.index')
                             ->with('exito', '¡Equipo registrado exitosamente!');

        } catch (Exception $e) {
            logger("Error al registrar equipo: " . $e->getMessage());
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Ocurrió un error al registrar el equipo. Intenta nuevamente.');
        }
    }

    public function update(Request $request, $id)
    {
        // Al editar, el usuario solo puede elegir manualmente Disponible o Dañada.
        // "En Reparación" es un estado gestionado por el sistema (se activa al llegar
        // la fecha de inicio de un mantenimiento programado), así que solo se permite
        // conservarlo si ya era el valor actual del equipo en la base de datos —
        // nunca se puede asignar manualmente desde este formulario.
        $equipoActual = DB::table('herramientas_maquinaria')->where('id_equipo', $id)->first();

        $validator = Validator::make($request->all(), [
            'codigo_interno'    => 'required|string|max:30',
            'nombre'            => 'required|string|max:100',
            'marca'             => 'nullable|string|max:50',
            'categoria'         => 'required|in:Herramienta,Maquinaria',
            'fecha_adquisicion' => 'nullable|date|before_or_equal:today',
            'estado_operativo'  => 'required|in:Disponible,Dañada,En Reparación',
            'id_proveedor'      => 'required|integer|exists:proveedores,id_proveedor',
        ], [
            'codigo_interno.required' => 'El código interno es obligatorio.',
            'codigo_interno.max'      => 'El código interno no puede superar los 20 caracteres.',
            'nombre.required'         => 'El nombre del equipo es obligatorio.',
            'nombre.max'              => 'El nombre no puede superar los 100 caracteres.',
            'categoria.in'        => 'La categoría seleccionada no es válida.',
            'estado_operativo.in' => 'El estado operativo seleccionado no es válido.',
            'id_proveedor.exists' => 'El proveedor seleccionado no existe en el sistema.',
            'marca.max'                  => 'La marca no puede superar los 50 caracteres.',
            'fecha_adquisicion.date'          => 'La fecha de adquisición no es válida.',
            'fecha_adquisicion.before_or_equal' => 'La fecha de adquisición no puede ser posterior a la fecha actual.',
            'categoria.required'         => 'Debe seleccionar una categoría.',
            'estado_operativo.required'  => 'Debe seleccionar un estado operativo.',
            'id_proveedor.required'      => 'Debe seleccionar un proveedor.',
            'id_proveedor.integer'       => 'El proveedor seleccionado no es válido.',
        ]);

        $validator->after(function ($validator) use ($request, $equipoActual) {
            if ($request->input('estado_operativo') === 'En Reparación'
                && (!$equipoActual || $equipoActual->estado_operativo !== 'En Reparación')) {
                $validator->errors()->add(
                    'estado_operativo',
                    'El estado "En Reparación" lo asigna el sistema automáticamente al iniciar un mantenimiento programado; no puede seleccionarse manualmente.'
                );
            }
        });

        if ($validator->fails()) {
            return redirect()->route('admin.equipos.index')
                             ->with('error', collect($validator->errors()->all())->first());
        }

        try {
            DB::transaction(function () use ($request, $id) {
                DB::table('herramientas_maquinaria')
                    ->where('id_equipo', $id)
                    ->update([
                        'codigo_interno'    => $request->input('codigo_interno'),
                        'nombre'            => $request->input('nombre'),
                        'marca'             => $request->input('marca'),
                        'categoria'         => $request->input('categoria'),
                        'estado_operativo'  => $request->input('estado_operativo'),
                    ]);

                // Reemplazamos la relación con el proveedor en la tabla puente
                // (cubre tanto el cambio de proveedor como de fecha_adquisicion)
                DB::table('proveedor_herramienta')->where('id_equipo', $id)->delete();
                DB::table('proveedor_herramienta')->insert([
                    'id_proveedor'      => $request->input('id_proveedor'),
                    'id_equipo'         => $id,
                    'fecha_adquisicion' => $request->input('fecha_adquisicion'),
                ]);
            });

            return redirect()->route('admin.equipos.index')
                             ->with('exito', '¡Equipo actualizado correctamente!');

        } catch (Exception $e) {
            logger("Error al actualizar equipo: " . $e->getMessage());
            return redirect()->route('admin.equipos.index')
                             ->with('error', 'Ocurrió un error al actualizar el equipo. Intenta nuevamente.');
        }
    }
}