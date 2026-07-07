<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AlertaStockController extends Controller
{
    /**
     * Muestra la vista de alertas de stock mínimo con datos reales de la BD.
     */
    public function index()
    {
        // 1. Obtener el total real de alertas (sin paginar) para las KPI cards
        $totalAlertas = DB::table('materias_primas')
            ->whereRaw('stock_actual <= stock_minimo')
            ->count();

        // 2. Contar cuántos materiales están en stock cero absoluto
        $enStockCero = DB::table('materias_primas')
            ->whereRaw('stock_actual <= stock_minimo')
            ->where('stock_actual', 0)
            ->count();

        // 3. Obtener los materiales paginados (10 por página), igual que EntradaController
        // (unidad_medida ya no vive en materias_primas, ahora vive en la tabla puente
        // proveedor_materia_prima, así que se necesita el JOIN)
        $materialesBajoStock = DB::table('materias_primas')
            ->leftJoin('proveedor_materia_prima', 'materias_primas.id_material', '=', 'proveedor_materia_prima.id_material')
            ->whereRaw('materias_primas.stock_actual <= materias_primas.stock_minimo')
            ->select(
                'materias_primas.nombre_material',
                'proveedor_materia_prima.unidad_medida',
                'materias_primas.stock_actual',
                'materias_primas.stock_minimo'
            )
            ->groupBy(
                'materias_primas.id_material',
                'materias_primas.nombre_material',
                'proveedor_materia_prima.unidad_medida',
                'materias_primas.stock_actual',
                'materias_primas.stock_minimo'
            )
            ->orderBy('materias_primas.stock_actual', 'asc')
            ->paginate(10)
            ->withQueryString();

        // 4. Retornar la vista inyectando los datos procesados
        return view('admin.alertas_stock', compact(
            'materialesBajoStock',
            'totalAlertas',
            'enStockCero'
        ));
    }
}