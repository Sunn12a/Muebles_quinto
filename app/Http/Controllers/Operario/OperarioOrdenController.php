<?php

namespace App\Http\Controllers\Operario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OperarioOrdenController extends Controller
{
    /**
     * Muestra el listado de órdenes asignadas al operario con paginación
     */
    public function index()
    {
        // 1. Reemplazamos ->get() por ->paginate(10) para limitar a 10 registros por página
        $ordenes = DB::table('ordenes_produccion')
            ->select('id_orden', 'especificaciones_mueble', 'fecha_entrega', 'estado_pedido')
            ->whereIn('estado_pedido', ['En Espera', 'En Fabricación'])
            ->orderBy('id_orden', 'asc')
            ->paginate(10); // <-- Cambiado aquí

        // 2. Los KPIs siguen contando el total general de la base de datos
        $enEspera = DB::table('ordenes_produccion')->where('estado_pedido', 'En Espera')->count();
        $enFabricacion = DB::table('ordenes_produccion')->where('estado_pedido', 'En Fabricación')->count();

        $kpi = [
            'ordenes_a_realizar' => $enEspera + $enFabricacion,
            'espera'             => $enEspera,
            'fabricacion'        => $enFabricacion,
        ];

        return view('operario.ordenes', compact('ordenes', 'kpi'));
    }
}