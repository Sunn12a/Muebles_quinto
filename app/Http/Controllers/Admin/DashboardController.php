<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrdenProduccion;
use App\Models\MateriaPrima;
use App\Models\TransaccionAbono;
use App\Models\HerramientaMaquinaria;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. INDICADORES SUPERIORES (TARJETAS KPIs)
        
        // Sumatoria del stock actual de todas las materias primas
        $inventarioTotal = MateriaPrima::sum('stock_actual') ?? 0;

        // Órdenes activas (En Espera y En Fabricación)
        $pedidosActivos = OrdenProduccion::whereIn('estado_pedido', ['En Espera', 'En Fabricación'])->count();

        // Alertas de Stock: stock_actual <= stock_minimo
        $alertasStock = MateriaPrima::whereRaw('stock_actual <= stock_minimo')->count();

        // Abonos del Mes: Filtrado usando la columna real 'fecha_pago'
        $inicioMes = Carbon::now()->startOfMonth()->toDateString();
        $finMes = Carbon::now()->endOfMonth()->toDateString();
        $abonadoMes = TransaccionAbono::whereBetween('fecha_pago', [$inicioMes, $finMes])->sum('monto_abonado') ?? 0;


        // 2. CONTADORES PARA GRÁFICO DE PASTEL Y DETALLES (Sincronizados con la vista)
        $ordenesTerminadas = OrdenProduccion::where('estado_pedido', 'Terminado')->count();
        $ordenesEnEspera = OrdenProduccion::where('estado_pedido', 'En Espera')->count();
        $ordenesEnFabricacion = OrdenProduccion::where('estado_pedido', 'En Fabricación')->count();


        // 3. SECCIÓN: PEDIDOS RECIENTES
        // Ordenado por 'id_orden' de manera descendente
        $pedidosRecientes = OrdenProduccion::with('cliente')
            ->orderBy('id_orden', 'desc')
            ->take(5)
            ->get();


        // 4. SECCIÓN: ESTADO DE EQUIPOS Y PRÓXIMO MANTENIMIENTO
        // LEFT JOIN estricto usando las llaves primarias y foráneas fijas de tu SQL
        $estadoEquipos = HerramientaMaquinaria::leftJoin('mantenimientos_preventivos', 'herramientas_maquinaria.id_equipo', '=', 'mantenimientos_preventivos.id_equipo')
            ->select(
                'herramientas_maquinaria.nombre',
                'herramientas_maquinaria.estado_operativo',
                'mantenimientos_preventivos.fecha_programada'
            )
            ->orderByRaw('mantenimientos_preventivos.fecha_programada IS NULL ASC')
            ->orderBy('mantenimientos_preventivos.fecha_programada', 'asc')
            ->take(5)
            ->get()
            ->map(function ($equipo) {
                if ($equipo->fecha_programada) {
                    $fechaProg = Carbon::parse($equipo->fecha_programada);
                    $hoy = Carbon::today();
                    
                    if ($fechaProg->isToday()) {
                        $equipo->dias_restantes = 'Hoy';
                    } elseif ($fechaProg->isPast()) {
                        $equipo->dias_restantes = 'Vencido';
                    } else {
                        $diferencia = $hoy->diffInDays($fechaProg);
                        $equipo->dias_restantes = $diferencia == 1 ? '1 día' : $diferencia . ' días'; 
                    }
                } else {
                    $equipo->dias_restantes = 'Sin programar';
                }
                return $equipo;
            });


        // 5. GRÁFICOS (ESTADÍSTICAS MENSUALES - ÚLTIMOS 6 MESES)
        // Configuramos la sesión de la BD para que los nombres de los meses salgan en español
        DB::statement("SET lc_time_names = 'es_ES'");

        // CAMBIO CLAVE: Adaptado a la columna fija 'fecha_entrega' de la tabla ordenes_produccion
        $historicoOrdenes = OrdenProduccion::select(
                DB::raw("DATE_FORMAT(fecha_entrega, '%b') as mes"),
                DB::raw("COUNT(id_orden) as creadas"),
                DB::raw("SUM(CASE WHEN estado_pedido = 'Terminado' THEN 1 ELSE 0 END) as terminadas")
            )
            ->where('fecha_entrega', '>=', Carbon::now()->subMonths(6)->startOfMonth()->toDateString())
            ->groupBy('mes', DB::raw("MONTH(fecha_entrega)"))
            ->orderBy(DB::raw("MONTH(fecha_entrega)"), 'asc')
            ->get();


        // Retornamos todas las variables mapeadas de forma limpia hacia la vista
        return view('admin.dashboard', compact(
            'inventarioTotal', 
            'pedidosActivos', 
            'alertasStock', 
            'abonadoMes', 
            'ordenesTerminadas',
            'ordenesEnEspera',
            'ordenesEnFabricacion',
            'pedidosRecientes', 
            'estadoEquipos',
            'historicoOrdenes'
        ));
    }
}