<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class ReportesController extends Controller
{
    public function index()
    {
        [$ingresosMes, $produccionesActivas, $gastosMes] = $this->kpis();
        return view('admin.reportes', compact('ingresosMes', 'produccionesActivas', 'gastosMes'));
    }

    public function generarReporte(Request $request)
    {
        $request->validate([
            'tipo_reporte' => 'nullable|string',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin'    => 'nullable|date',
        ]);

        $tipo        = $request->input('tipo_reporte');  // null o ''
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin    = $request->input('fecha_fin');

        [$ingresosMes, $produccionesActivas, $gastosMes] = $this->kpis();

        $resultados   = collect([]);
        $totalesPanel = null;

        // ── Sin categoría: todo unido con colecciones PHP ────────────────────
        if (empty($tipo)) {
            $tipo = 'global';

            $ganancias = DB::table('transacciones_abonos')
                ->leftJoin('ordenes_produccion', 'transacciones_abonos.id_orden', '=', 'ordenes_produccion.id_orden')
                ->leftJoin('clientes', 'ordenes_produccion.id_cliente', '=', 'clientes.id_cliente')
                ->when($fechaInicio, fn($q) => $q->where('transacciones_abonos.fecha_pago', '>=', $fechaInicio))
                ->when($fechaFin,    fn($q) => $q->where('transacciones_abonos.fecha_pago', '<=', $fechaFin))
                ->select(
                    'transacciones_abonos.fecha_pago as fecha',
                    DB::raw("'Ganancia' as tipo_movimiento"),
                    DB::raw("COALESCE(clientes.nombre_completo, 'Cliente N/A') as descripcion"),
                    DB::raw("COALESCE(ordenes_produccion.especificaciones_mueble, 'Abono General') as detalle"),
                    'transacciones_abonos.monto_abonado as monto'
                )->get();

            $compras = DB::table('detalle_factura_entrada')
                ->join('facturas_entrada', 'detalle_factura_entrada.id_factura', '=', 'facturas_entrada.id_factura')
                ->join('materias_primas',  'detalle_factura_entrada.id_material', '=', 'materias_primas.id_material')
                ->when($fechaInicio, fn($q) => $q->where('facturas_entrada.fecha_ingreso', '>=', $fechaInicio))
                ->when($fechaFin,    fn($q) => $q->where('facturas_entrada.fecha_ingreso', '<=', $fechaFin))
                ->select(
                    'facturas_entrada.fecha_ingreso as fecha',
                    DB::raw("'Gasto' as tipo_movimiento"),
                    DB::raw("'Ingreso de Material' as descripcion"),
                    'materias_primas.nombre_material as detalle',
                    'detalle_factura_entrada.subtotal as monto'
                )->get();

            $reparaciones = DB::table('mantenimientos_preventivos')
                ->join('herramientas_maquinaria', 'mantenimientos_preventivos.id_equipo', '=', 'herramientas_maquinaria.id_equipo')
                ->when($fechaInicio, fn($q) => $q->where('mantenimientos_preventivos.fecha_programada', '>=', $fechaInicio))
                ->when($fechaFin,    fn($q) => $q->where('mantenimientos_preventivos.fecha_programada', '<=', $fechaFin))
                ->select(
                    'mantenimientos_preventivos.fecha_programada as fecha',
                    DB::raw("'Gasto' as tipo_movimiento"),
                    DB::raw("'Mantenimiento' as descripcion"),
                    'herramientas_maquinaria.nombre as detalle',
                    'mantenimientos_preventivos.costo as monto'
                )->get();

            $todos = $ganancias->concat($compras)->concat($reparaciones)
                                ->sortByDesc('fecha')->values();

            // Totales sobre lo que está en la consulta
            $totalIngresado = $ganancias->sum('monto');
            $totalGastado   = $compras->sum('monto') + $reparaciones->sum('monto');

            $resultados = $this->paginarColeccion($todos, 10, $request);

            if ($todos->count() > 0) {
                $totalesPanel = [
                    'ingresado' => $totalIngresado,
                    'gastado'   => $totalGastado,
                    'balance'   => $totalIngresado - $totalGastado,
                ];
            }

        } else {
            // ── Con categoría ────────────────────────────────────────────────
            switch ($tipo) {

                case 'ventas_cliente':
                    $rows = DB::table('clientes')
                        ->join('ordenes_produccion', 'clientes.id_cliente', '=', 'ordenes_produccion.id_cliente')
                        ->when($fechaInicio, fn($q) => $q->where('ordenes_produccion.fecha_entrega', '>=', $fechaInicio))
                        ->when($fechaFin,    fn($q) => $q->where('ordenes_produccion.fecha_entrega', '<=', $fechaFin))
                        ->select(
                            'clientes.nombre_completo as identificador',
                            DB::raw("COUNT(ordenes_produccion.id_orden) as cantidad_ordenes"),
                            DB::raw("SUM(ordenes_produccion.valor_total_cotizado) as total")
                        )
                        ->groupBy('clientes.id_cliente', 'clientes.nombre_completo')
                        ->orderBy('total', 'desc')->get();

                    $resultados = $this->paginarColeccion($rows, 10, $request);
                    if ($rows->count() > 0) {
                        $totalesPanel = [
                            'ingresado' => $rows->sum('total'),
                            'gastado'   => 0,
                            'balance'   => $rows->sum('total'),
                        ];
                    }
                    break;

                case 'ingreso_materiales':
                    $rows = DB::table('detalle_factura_entrada')
                        ->join('facturas_entrada', 'detalle_factura_entrada.id_factura', '=', 'facturas_entrada.id_factura')
                        ->join('materias_primas',  'detalle_factura_entrada.id_material', '=', 'materias_primas.id_material')
                        ->when($fechaInicio, fn($q) => $q->where('facturas_entrada.fecha_ingreso', '>=', $fechaInicio))
                        ->when($fechaFin,    fn($q) => $q->where('facturas_entrada.fecha_ingreso', '<=', $fechaFin))
                        ->select(
                            'materias_primas.nombre_material as identificador',
                            'materias_primas.unidad_medida as unidad',
                            DB::raw("SUM(detalle_factura_entrada.cantidad_ingresada) as total_cantidad"),
                            DB::raw("SUM(detalle_factura_entrada.subtotal) as total_costo")
                        )
                        ->groupBy('materias_primas.id_material', 'materias_primas.nombre_material', 'materias_primas.unidad_medida')
                        ->orderBy('total_costo', 'desc')->get();

                    $resultados = $this->paginarColeccion($rows, 10, $request);
                    if ($rows->count() > 0) {
                        $totalesPanel = [
                            'ingresado' => 0,
                            'gastado'   => $rows->sum('total_costo'),
                            'balance'   => -$rows->sum('total_costo'),
                        ];
                    }
                    break;

                case 'desempenio_equipos':
                    $rows = DB::table('herramientas_maquinaria')
                        ->join('mantenimientos_preventivos', 'herramientas_maquinaria.id_equipo', '=', 'mantenimientos_preventivos.id_equipo')
                        ->when($fechaInicio, fn($q) => $q->where('mantenimientos_preventivos.fecha_programada', '>=', $fechaInicio))
                        ->when($fechaFin,    fn($q) => $q->where('mantenimientos_preventivos.fecha_programada', '<=', $fechaFin))
                        ->select(
                            'herramientas_maquinaria.nombre as identificador',
                            'herramientas_maquinaria.codigo_interno as codigo',
                            DB::raw("COUNT(mantenimientos_preventivos.id_mantenimiento) as total_mantenimientos"),
                            DB::raw("SUM(mantenimientos_preventivos.costo) as total")
                        )
                        ->groupBy('herramientas_maquinaria.id_equipo', 'herramientas_maquinaria.nombre', 'herramientas_maquinaria.codigo_interno')
                        ->orderBy('total', 'desc')->get();

                    $resultados = $this->paginarColeccion($rows, 10, $request);
                    if ($rows->count() > 0) {
                        $totalesPanel = [
                            'ingresado' => 0,
                            'gastado'   => $rows->sum('total'),
                            'balance'   => -$rows->sum('total'),
                        ];
                    }
                    break;

                case 'estado_pagos':
                    $rows = DB::table('ordenes_produccion')
                        ->join('clientes', 'ordenes_produccion.id_cliente', '=', 'clientes.id_cliente')
                        ->leftJoin('transacciones_abonos', 'ordenes_produccion.id_orden', '=', 'transacciones_abonos.id_orden')
                        ->when($fechaInicio, fn($q) => $q->where('ordenes_produccion.fecha_entrega', '>=', $fechaInicio))
                        ->when($fechaFin,    fn($q) => $q->where('ordenes_produccion.fecha_entrega', '<=', $fechaFin))
                        ->select(
                            'ordenes_produccion.id_orden as identificador',
                            'clientes.nombre_completo as cliente',
                            'ordenes_produccion.valor_total_cotizado as total_cotizado',
                            DB::raw("COALESCE(SUM(transacciones_abonos.monto_abonado), 0) as total_abonado"),
                            DB::raw("(ordenes_produccion.valor_total_cotizado - COALESCE(SUM(transacciones_abonos.monto_abonado), 0)) as saldo_pendiente")
                        )
                        ->groupBy('ordenes_produccion.id_orden', 'clientes.nombre_completo', 'ordenes_produccion.valor_total_cotizado')
                        ->get();

                    $resultados = $this->paginarColeccion($rows, 10, $request);
                    if ($rows->count() > 0) {
                        $totalesPanel = [
                            'ingresado' => $rows->sum('total_abonado'),
                            'gastado'   => $rows->sum('saldo_pendiente') > 0 ? $rows->sum('saldo_pendiente') : 0,
                            'balance'   => $rows->sum('total_abonado') - $rows->sum('saldo_pendiente'),
                        ];
                    }
                    break;

                case 'ordenes_completadas':
                    $rows = DB::table('ordenes_produccion')
                        ->join('clientes', 'ordenes_produccion.id_cliente', '=', 'clientes.id_cliente')
                        ->where('ordenes_produccion.estado_pedido', '=', 'Terminado')
                        ->when($fechaInicio, fn($q) => $q->where('ordenes_produccion.fecha_entrega', '>=', $fechaInicio))
                        ->when($fechaFin,    fn($q) => $q->where('ordenes_produccion.fecha_entrega', '<=', $fechaFin))
                        ->select(
                            'ordenes_produccion.fecha_entrega as fecha',
                            'ordenes_produccion.id_orden as identificador',
                            'clientes.nombre_completo as cliente',
                            'ordenes_produccion.especificaciones_mueble as detalle',
                            'ordenes_produccion.valor_total_cotizado as total'
                        )
                        ->orderBy('fecha', 'desc')->get();

                    $resultados = $this->paginarColeccion($rows, 10, $request);
                    if ($rows->count() > 0) {
                        $totalesPanel = [
                            'ingresado' => $rows->sum('total'),
                            'gastado'   => 0,
                            'balance'   => $rows->sum('total'),
                        ];
                    }
                    break;

                case 'gastos_globales':
                    $compras = DB::table('detalle_factura_entrada')
                        ->join('facturas_entrada', 'detalle_factura_entrada.id_factura', '=', 'facturas_entrada.id_factura')
                        ->join('materias_primas',  'detalle_factura_entrada.id_material', '=', 'materias_primas.id_material')
                        ->when($fechaInicio, fn($q) => $q->where('facturas_entrada.fecha_ingreso', '>=', $fechaInicio))
                        ->when($fechaFin,    fn($q) => $q->where('facturas_entrada.fecha_ingreso', '<=', $fechaFin))
                        ->select(
                            'facturas_entrada.fecha_ingreso as fecha',
                            DB::raw("'Materia Prima' as concepto"),
                            'materias_primas.nombre_material as detalle',
                            'detalle_factura_entrada.subtotal as total'
                        )->get();

                    $mant = DB::table('mantenimientos_preventivos')
                        ->join('herramientas_maquinaria', 'mantenimientos_preventivos.id_equipo', '=', 'herramientas_maquinaria.id_equipo')
                        ->when($fechaInicio, fn($q) => $q->where('mantenimientos_preventivos.fecha_programada', '>=', $fechaInicio))
                        ->when($fechaFin,    fn($q) => $q->where('mantenimientos_preventivos.fecha_programada', '<=', $fechaFin))
                        ->select(
                            'mantenimientos_preventivos.fecha_programada as fecha',
                            DB::raw("'Reparación' as concepto"),
                            'herramientas_maquinaria.nombre as detalle',
                            'mantenimientos_preventivos.costo as total'
                        )->get();

                    $todos = $compras->concat($mant)->sortByDesc('fecha')->values();
                    $resultados = $this->paginarColeccion($todos, 10, $request);
                    if ($todos->count() > 0) {
                        $totalesPanel = [
                            'ingresado' => 0,
                            'gastado'   => $todos->sum('total'),
                            'balance'   => -$todos->sum('total'),
                        ];
                    }
                    break;

                case 'ganancias_globales':
                    $rows = DB::table('transacciones_abonos')
                        ->leftJoin('ordenes_produccion', 'transacciones_abonos.id_orden', '=', 'ordenes_produccion.id_orden')
                        ->leftJoin('clientes', 'ordenes_produccion.id_cliente', '=', 'clientes.id_cliente')
                        ->when($fechaInicio, fn($q) => $q->where('transacciones_abonos.fecha_pago', '>=', $fechaInicio))
                        ->when($fechaFin,    fn($q) => $q->where('transacciones_abonos.fecha_pago', '<=', $fechaFin))
                        ->select(
                            'transacciones_abonos.fecha_pago as fecha',
                            DB::raw("COALESCE(clientes.nombre_completo, 'Cliente N/A') as cliente"),
                            DB::raw("COALESCE(ordenes_produccion.especificaciones_mueble, 'Abono General') as detalle_orden"),
                            'transacciones_abonos.monto_abonado as total'
                        )
                        ->orderBy('fecha', 'desc')->get();

                    $resultados = $this->paginarColeccion($rows, 10, $request);
                    if ($rows->count() > 0) {
                        $totalesPanel = [
                            'ingresado' => $rows->sum('total'),
                            'gastado'   => 0,
                            'balance'   => $rows->sum('total'),
                        ];
                    }
                    break;
            }
        }

        return view('admin.reportes', compact(
            'ingresosMes', 'produccionesActivas', 'gastosMes',
            'resultados', 'tipo', 'fechaInicio', 'fechaFin', 'totalesPanel'
        ));
    }

    // ── Helpers ─────────────────────────────────────────────────────────────

    private function kpis(): array
    {
        $inicioMes = Carbon::now()->startOfMonth()->toDateString();
        $finMes    = Carbon::now()->endOfMonth()->toDateString();

        $ingresosMes = DB::table('transacciones_abonos')
            ->whereBetween('fecha_pago', [$inicioMes, $finMes])->sum('monto_abonado');

        $produccionesActivas = DB::table('ordenes_produccion')
            ->whereIn('estado_pedido', ['En Espera', 'En Fabricación'])->count();

        $gastosMes = DB::table('detalle_factura_entrada')
            ->join('facturas_entrada', 'detalle_factura_entrada.id_factura', '=', 'facturas_entrada.id_factura')
            ->whereBetween('facturas_entrada.fecha_ingreso', [$inicioMes, $finMes])
            ->sum('detalle_factura_entrada.subtotal')
            + DB::table('mantenimientos_preventivos')
              ->whereBetween('fecha_programada', [$inicioMes, $finMes])->sum('costo');

        return [$ingresosMes, $produccionesActivas, $gastosMes];
    }

    /**
     * Pagina una Collection de Laravel de forma manual.
     */
    private function paginarColeccion($coleccion, int $porPagina, Request $request): LengthAwarePaginator
    {
        $paginaActual = LengthAwarePaginator::resolveCurrentPage();
        $items = $coleccion->slice(($paginaActual - 1) * $porPagina, $porPagina)->values();

        return new LengthAwarePaginator(
            $items,
            $coleccion->count(),
            $porPagina,
            $paginaActual,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    }
}