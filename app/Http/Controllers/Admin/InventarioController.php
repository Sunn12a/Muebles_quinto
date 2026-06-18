<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        $filtrarProveedor = $request->input('id_proveedor');

        // Consulta base con JOIN a la tabla de proveedores
        $query = DB::table('materias_primas')
            ->join('proveedores', 'materias_primas.id_proveedor', '=', 'proveedores.id_proveedor')
            ->select('materias_primas.*', 'proveedores.nombre_proveedor as proveedor');

        // Filtro de búsqueda general por nombre
        if (!empty($buscar)) {
            $query->where('materias_primas.nombre_material', 'LIKE', "%{$buscar}%");
        }

        // 🌟 NUEVO: Condicional para filtro por Unidad de Medida
        if (!empty($filtrarUnidad)) {
            $query->where('materias_primas.unidad_medida', $filtrarUnidad);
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
        ));
    }

    /**
     * Guarda una nueva materia prima (Modal Registrar).
     */
    public function store(Request $request)
    {
        // 🌟 CAMBIO: Ahora validamos el id_proveedor directamente
        $request->validate([
            'nombre_material' => 'required|string|max:255',
            'unidad_medida'   => 'required|string',
            'id_proveedor'    => 'required|integer',
            'stock_minimo'    => 'required|numeric|min:0',
        ]);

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
        // 🌟 Se elimina 'stock_actual' de las reglas de validación
        $request->validate([
            'nombre_material' => 'required|string|max:255',
            'unidad_medida'   => 'required|string',
            'id_proveedor'    => 'required|integer',
            'stock_minimo'    => 'required|numeric|min:0',
        ]);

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