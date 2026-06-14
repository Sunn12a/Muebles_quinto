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
        // 1. Obtener todos los materiales cuyo stock es menor o igual al mínimo establecido
        $materialesBajoStock = DB::table('materias_primas')
            ->whereRaw('stock_actual <= stock_minimo')
            ->select('nombre_material', 'unidad_medida', 'stock_actual', 'stock_minimo')
            ->get();

        // 2. El total de alertas es la cantidad de registros que cumplen la condición anterior
        $totalAlertas = $materialesBajoStock->count();

        // 3. Contar de manera específica cuántos de estos materiales están en stock cero absoluto
        $enStockCero = $materialesBajoStock->where('stock_actual', 0)->count();

        // 4. Retornar la vista 'admin.alertas_stock' inyectando los datos procesados
        return view('admin.alertas_stock', compact(
            'materialesBajoStock',
            'totalAlertas',
            'enStockCero'
        ));
    }
}