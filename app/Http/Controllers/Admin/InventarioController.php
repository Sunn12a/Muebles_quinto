<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class InventarioController extends Controller
{
/**
     * Muestra el listado de materias primas con filtros de columna, paginación y estadísticas.
     */
    public function index(Request $request)
    {
        $buscar = $request->input('search');
        // 🌟 NUEVO: Atrapamos los filtros enviados desde las cabeceras de la tabla
        $filtrarUnidad = $request->input('unidad_medida');
        $filtrarEstado = $request->input('estado');
        $filtrarProveedor = $request->input('id_proveedor');

        // Consulta base con JOIN a la tabla de proveedores
        $query = DB::table('materias_primas')
            ->join('proveedores', 'materias_primas.id_proveedor', '=', 'proveedores.id_proveedor')
            ->select('materias_primas.*', 'proveedores.nombre_proveedor as proveedor');

        // Filtro de búsqueda general por nombre o proveedor
        if (!empty($buscar)) {
            $query->where(function ($subQuery) use ($buscar) {
                $subQuery->where('materias_primas.nombre_material', 'LIKE', "%{$buscar}%")
                    ->orWhere('proveedores.nombre_proveedor', 'LIKE', "%{$buscar}%");
            });
        }

        // 🌟 NUEVO: Condicional para filtro por Unidad de Medida
        if (!empty($filtrarUnidad)) {
            $query->where('materias_primas.unidad_medida', $filtrarUnidad);
        }

        // 🌟 NUEVO: Filtrar por estado de stock calculado
        if (!empty($filtrarEstado)) {
            if ($filtrarEstado === 'bajo_minimo') {
                $query->whereRaw('materias_primas.stock_actual <= materias_primas.stock_minimo');
            } elseif ($filtrarEstado === 'normal') {
                $query->whereRaw('materias_primas.stock_actual > materias_primas.stock_minimo');
            }
        }

        // 🌟 NUEVO: Condicional para filtro por Proveedor
        if (!empty($filtrarProveedor)) {
            $query->where('materias_primas.id_proveedor', $filtrarProveedor);
        }

        // 🌟 CAMBIO: Reemplazamos ->get() por paginación de 10 elementos por página
        $materiales = $query->paginate(10);

        // Obtener todos los proveedores registrados para los modales y el filtro embudo
        $proveedores = DB::table('proveedores')->select('id_proveedor', 'nombre_proveedor')->get();

        // 🌟 NUEVO: Obtener la lista única de unidades registradas para llenar el filtro de la columna
        $unidadesDisponibles = DB::table('materias_primas')->distinct()->pluck('unidad_medida');

        // Variables dinámicas requeridas por las tarjetas superiores
        $totalMateriales = DB::table('materias_primas')->count();
        $bajoMinimo = DB::table('materias_primas')->whereRaw('stock_actual <= stock_minimo')->count();
        $stockNormal = DB::table('materias_primas')->whereRaw('stock_actual > stock_minimo')->count();

        return view('admin.inventario', compact(
            'materiales', 'totalMateriales', 'stockNormal', 'bajoMinimo', 'buscar', 
            'proveedores', 'unidadesDisponibles', 'filtrarUnidad', 'filtrarProveedor'
            , 'filtrarEstado'
        ));
    }

    /**
     * Guarda una nueva materia prima (Modal Registrar).
     */
    public function store(Request $request)
    {
        try {
            // 🌟 CAMBIO: Ahora validamos el id_proveedor directamente
            // + Validación de duplicado: no permitir dos materiales con el mismo nombre
            $request->validate([
                'nombre_material' => [
                    'required', 'string', 'max:255',
                    Rule::unique('materias_primas', 'nombre_material'),
                ],
                'unidad_medida'   => 'required|string',
                'id_proveedor'    => 'required|integer',
                'stock_minimo'    => 'required|numeric|min:0',
            ]);
        } catch (ValidationException $e) {
            $errores = $e->errors();
            // Si el campo nombre_material falló por la regla unique, mostramos el mensaje personalizado
            if (isset($errores['nombre_material'])) {
                return redirect()->route('admin.inventario.index')->with('error', 'Ya existe esta materia prima.');
            }
            // Cualquier otra falla de validación (campos vacíos, etc.)
            return redirect()->route('admin.inventario.index')->with('error', 'Revisa los datos del formulario.');
        }

        DB::table('materias_primas')->insert([
            'nombre_material' => $request->input('nombre_material'),
            'unidad_medida'   => $request->input('unidad_medida'),
            'id_proveedor'    => $request->input('id_proveedor'),
            'stock_minimo'    => $request->input('stock_minimo'),
        ]);

        // 🌟 MENSAJE DE ÉXITO PERSONALIZADO
        return redirect()->route('admin.inventario.index')->with('exito', 'Materia prima registrada correctamente.');
    }

    /**
     * Actualiza una materia prima existente (Modal Editar).
     */
    /**
     * Actualiza una materia prima existente (Modal Editar) - BLINDADO contra edición de Stock
     */
    public function update(Request $request, $id)
    {
        try {
            // 🌟 Se elimina 'stock_actual' de las reglas de validación
            // + Validación de duplicado, ignorando el propio registro que se edita
            $request->validate([
                'nombre_material' => [
                    'required', 'string', 'max:255',
                    Rule::unique('materias_primas', 'nombre_material')->ignore($id, 'id_material'),
                ],
                'unidad_medida'   => 'required|string',
                'id_proveedor'    => 'required|integer',
                'stock_minimo'    => 'required|numeric|min:0',
            ]);
        } catch (ValidationException $e) {
            $errores = $e->errors();
            if (isset($errores['nombre_material'])) {
                return redirect()->route('admin.inventario.index')->with('error', 'Ya existe esta materia prima.');
            }
            return redirect()->route('admin.inventario.index')->with('error', 'Revisa los datos del formulario.');
        }

        // 🌟 Se actualizan todos los campos a excepción del stock_actual
        DB::table('materias_primas')
            ->where('id_material', $id)
            ->update([
                'nombre_material' => $request->input('nombre_material'),
                'unidad_medida'   => $request->input('unidad_medida'),
                'id_proveedor'    => $request->input('id_proveedor'),
                'stock_minimo'    => $request->input('stock_minimo'),
            ]);

        return redirect()->route('admin.inventario.index')->with('exito', 'Materia prima editada con éxito.');
    }

    /**
     * Elimina una materia prima de forma permanente.
     */
    public function destroy($id)
    {
        DB::table('materias_primas')->where('id_material', $id)->delete();
        
        // 🌟 MENSAJE DE ÉXITO PERSONALIZADO
        return redirect()->route('admin.inventario.index')->with('exito', 'Materia prima eliminada con éxito.');
    }

    public function create() { return abort(404); }
    public function edit($id) { return abort(404); }
}