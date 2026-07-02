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
        $materialesBajoStock = DB::table('materias_primas')
            ->whereRaw('stock_actual <= stock_minimo')
            ->select('nombre_material', 'unidad_medida', 'stock_actual', 'stock_minimo')
            ->orderBy('stock_actual', 'asc')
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