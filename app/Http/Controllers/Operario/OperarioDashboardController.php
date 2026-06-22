<?php

namespace App\Http\Controllers\Operario;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OperarioDashboardController extends Controller
{
    public function index()
    {
        // 1. Contadores para los recuadros superiores
        $ordenesEnEspera = DB::table('ordenes_produccion')
            ->where('estado_pedido', 'En Espera')
            ->count();

        $ordenesEnFabricacion = DB::table('ordenes_produccion')
            ->where('estado_pedido', 'En Fabricación')
            ->count();

        $ordenesTerminadasHoy = DB::table('ordenes_produccion')
            ->where('estado_pedido', 'Terminado')
            ->whereDate('fecha_entrega', Carbon::today())
            ->count();

        // 2. Tabla: Ordenes a realizar con PAGINACIÓN de 10 en 10 (Solo 'En Espera' o 'En Fabricación')
        // Al usar paginate(), Laravel maneja automáticamente el parámetro ?page de la URL
        $ordenesARealizar = DB::table('ordenes_produccion')
            ->select('id_orden', 'especificaciones_mueble', 'fecha_entrega', 'estado_pedido')
            ->whereIn('estado_pedido', ['En Espera', 'En Fabricación'])
            ->orderBy('fecha_entrega', 'asc')
            ->paginate(10);

        // 3. Alertas Rápidas: Órdenes a menos de 3 días de vencer
        $fechaLimite = Carbon::now()->addDays(3);
        $alertasProximas = DB::table('ordenes_produccion')
            ->select('id_orden', 'fecha_entrega', 'estado_pedido')
            ->whereIn('estado_pedido', ['En Espera', 'En Fabricación'])
            ->where('fecha_entrega', '<=', $fechaLimite)
            ->where('fecha_entrega', '>=', Carbon::now()->startOfDay())
            ->get()
            ->map(function ($orden) {
                $diasRestantes = Carbon::parse($orden->fecha_entrega)->diffInDays(Carbon::now()->startOfDay());
                if ($diasRestantes == 0) {
                    $orden->mensaje_alerta = "La orden OP-{$orden->id_orden} vence HOY.";
                } else {
                    $orden->mensaje_alerta = "OP-{$orden->id_orden} vence en {$diasRestantes} " . ($diasRestantes == 1 ? "día" : "días") . ".";
                }
                return $orden;
            });

        return view('operario.dashboard', compact(
            'ordenesEnEspera',
            'ordenesEnFabricacion',
            'ordenesTerminadasHoy',
            'ordenesARealizar',
            'alertasProximas'
        ));
    }
}