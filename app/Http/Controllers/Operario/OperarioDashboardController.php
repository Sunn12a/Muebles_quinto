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

        // 2. Tabla del dashboard: solo las 5 órdenes más próximas a vencer
        $ordenesARealizar = DB::table('ordenes_produccion')
            ->select('id_orden', 'especificaciones_mueble', 'fecha_entrega', 'estado_pedido')
            ->whereIn('estado_pedido', ['En Espera', 'En Fabricación'])
            ->orderBy('fecha_entrega', 'asc')
            ->limit(5)
            ->get();

        // 3. Alertas Rápidas: órdenes a 3 días o menos de vencer, incluyendo las ya vencidas
        $alertasProximas = DB::table('ordenes_produccion')
            ->select('id_orden', 'fecha_entrega', 'estado_pedido')
            ->whereIn('estado_pedido', ['En Espera', 'En Fabricación'])
            ->where('fecha_entrega', '<=', Carbon::now()->addDays(3)->endOfDay())
            ->orderBy('fecha_entrega', 'asc')
            ->get()
            ->map(function ($orden) {
                $hoy        = Carbon::now()->startOfDay();
                $entrega    = Carbon::parse($orden->fecha_entrega)->startOfDay();
                $diff       = $hoy->diffInDays($entrega, false); // negativo si ya venció

                if ($diff < 0) {
                    $orden->mensaje_alerta = "La orden {$orden->id_orden} ya venció.";
                } elseif ($diff == 0) {
                    $orden->mensaje_alerta = "La orden {$orden->id_orden} vence HOY.";
                } else {
                    $orden->mensaje_alerta = "La orden {$orden->id_orden} vence en {$diff} " . ($diff == 1 ? "día" : "días") . ".";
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