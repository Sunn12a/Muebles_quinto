<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportesController extends Controller
{
    public function index()
    {
        $inicioMes = Carbon::now()->startOfMonth()->toDateString();
        $finMes = Carbon::now()->endOfMonth()->toDateString();

        // KPIs del encabezado
        $ingresosMes = DB::table('transacciones_abonos')
            ->whereBetween('fecha_pago', [$inicioMes, $finMes])
            ->sum('monto_abonado');

        $produccionesActivas = DB::table('ordenes_produccion')
            ->whereIn('estado_pedido', ['En Espera', 'En Fabricación'])
            ->count();

        $gastosMateriasMes = DB::table('detalle_factura_entrada')
            ->join('facturas_entrada', 'detalle_factura_entrada.id_factura', '=', 'facturas_entrada.id_factura')
            ->whereBetween('facturas_entrada.fecha_ingreso', [$inicioMes, $finMes])
            ->sum('detalle_factura_entrada.subtotal');

        $gastosMantenimientosMes = DB::table('mantenimientos_preventivos')
            ->whereBetween('fecha_programada', [$inicioMes, $finMes])
            ->sum('costo');

        $gastosMes = $gastosMateriasMes + $gastosMantenimientosMes;

        return view('admin.reportes', compact('ingresosMes', 'produccionesActivas', 'gastosMes'));
    }

    public function generarReporte(Request $request)
    {
        $request->validate([
            'tipo_reporte' => 'required|string',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date',
        ]);

        $tipo = $request->input('tipo_reporte');
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');

        // Recalcular KPIs para la vista
        $inicioMes = Carbon::now()->startOfMonth()->toDateString();
        $finMes = Carbon::now()->endOfMonth()->toDateString();
        $ingresosMes = DB::table('transacciones_abonos')->whereBetween('fecha_pago', [$inicioMes, $finMes])->sum('monto_abonado');
        $produccionesActivas = DB::table('ordenes_produccion')->whereIn('estado_pedido', ['En Espera', 'En Fabricación'])->count();
        $gastosMes = DB::table('detalle_factura_entrada')->join('facturas_entrada', 'detalle_factura_entrada.id_factura', '=', 'facturas_entrada.id_factura')->whereBetween('facturas_entrada.fecha_ingreso', [$inicioMes, $finMes])->sum('detalle_factura_entrada.subtotal') + DB::table('mantenimientos_preventivos')->whereBetween('fecha_programada', [$inicioMes, $finMes])->sum('costo');

        $resultados = collect([]);

        switch ($tipo) {
            case 'ventas_cliente':
                // Suma del valor total cotizado agrupado por cliente
                $query = DB::table('clientes')
                    ->join('ordenes_produccion', 'clientes.id_cliente', '=', 'ordenes_produccion.id_cliente')
                    ->select(
                        'clientes.nombre_completo as identificador',
                        DB::raw("COUNT(ordenes_produccion.id_orden) as cantidad_ordenes"),
                        DB::raw("SUM(ordenes_produccion.valor_total_cotizado) as total")
                    )
                    ->groupBy('clientes.id_cliente', 'clientes.nombre_completo');

                if ($fechaInicio) $query->where('ordenes_produccion.fecha_entrega', '>=', $fechaInicio);
                if ($fechaFin) $query->where('ordenes_produccion.fecha_entrega', '<=', $fechaFin);

                $resultados = $query->orderBy('total', 'desc')->get();
                break;

            case 'consumo_materiales':
                // Materiales consumidos en las órdenes de producción
                $query = DB::table('consumo_insumos_produccion')
                    ->join('materias_primas', 'consumo_insumos_produccion.id_material', '=', 'materias_primas.id_material')
                    ->join('ordenes_produccion', 'consumo_insumos_produccion.id_orden', '=', 'ordenes_produccion.id_orden')
                    ->select(
                        'materias_primas.nombre_material as identificador',
                        'materias_primas.unidad_medida as unidad',
                        DB::raw("SUM(consumo_insumos_produccion.cantidad_descontada) as total_cantidad")
                    )
                    ->groupBy('materias_primas.id_material', 'materias_primas.nombre_material', 'materias_primas.unidad_medida');

                if ($fechaInicio) $query->where('ordenes_produccion.fecha_entrega', '>=', $fechaInicio);
                if ($fechaFin) $query->where('ordenes_produccion.fecha_entrega', '<=', $fechaFin);

                $resultados = $query->get();
                break;

            case 'desempenio_equipos':
                // Historial de costos de mantenimiento acumulados por maquinaria/herramienta
                $query = DB::table('herramientas_maquinaria')
                    ->join('mantenimientos_preventivos', 'herramientas_maquinaria.id_equipo', '=', 'mantenimientos_preventivos.id_equipo')
                    ->select(
                        'herramientas_maquinaria.nombre as identificador',
                        'herramientas_maquinaria.codigo_interno as codigo',
                        DB::raw("COUNT(mantenimientos_preventivos.id_mantenimiento) as total_mantenimientos"),
                        DB::raw("SUM(mantenimientos_preventivos.costo) as total")
                    )
                    ->groupBy('herramientas_maquinaria.id_equipo', 'herramientas_maquinaria.nombre', 'herramientas_maquinaria.codigo_interno');

                if ($fechaInicio) $query->where('mantenimientos_preventivos.fecha_programada', '>=', $fechaInicio);
                if ($fechaFin) $query->where('mantenimientos_preventivos.fecha_programada', '<=', $fechaFin);

                $resultados = $query->orderBy('total', 'desc')->get();
                break;

            case 'estado_pagos':
                // Balance general del estado financiero de cada orden de producción
                $query = DB::table('ordenes_produccion')
                    ->join('clientes', 'ordenes_produccion.id_cliente', '=', 'clientes.id_cliente')
                    ->leftJoin('transacciones_abonos', 'ordenes_produccion.id_orden', '=', 'transacciones_abonos.id_orden')
                    ->select(
                        'ordenes_produccion.id_orden as identificador',
                        'clientes.nombre_completo as cliente',
                        'ordenes_produccion.valor_total_cotizado as total_cotizado',
                        DB::raw("COALESCE(SUM(transacciones_abonos.monto_abonado), 0) as total_abonado"),
                        DB::raw("(ordenes_produccion.valor_total_cotizado - COALESCE(SUM(transacciones_abonos.monto_abonado), 0)) as saldo_pendiente")
                    )
                    ->groupBy('ordenes_produccion.id_orden', 'clientes.nombre_completo', 'ordenes_produccion.valor_total_cotizado');

                if ($fechaInicio) $query->where('ordenes_produccion.fecha_entrega', '>=', $fechaInicio);
                if ($fechaFin) $query->where('ordenes_produccion.fecha_entrega', '<=', $fechaFin);

                $resultados = $query->get();
                break;

            case 'ordenes_completadas':
                // Lista de órdenes con estado 'Terminado'
                $query = DB::table('ordenes_produccion')
                    ->join('clientes', 'ordenes_produccion.id_cliente', '=', 'clientes.id_cliente')
                    ->select(
                        'ordenes_produccion.fecha_entrega as fecha',
                        'ordenes_produccion.id_orden as identificador',
                        'clientes.nombre_completo as cliente',
                        'ordenes_produccion.especificaciones_mueble as detalle',
                        'ordenes_produccion.valor_total_cotizado as total'
                    )
                    ->where('ordenes_produccion.estado_pedido', '=', 'Terminado');

                if ($fechaInicio) $query->where('ordenes_produccion.fecha_entrega', '>=', $fechaInicio);
                if ($fechaFin) $query->where('ordenes_produccion.fecha_entrega', '<=', $fechaFin);

                $resultados = $query->orderBy('fecha', 'desc')->get();
                break;

            case 'gastos_globales':
                $comprasQuery = DB::table('detalle_factura_entrada')
                    ->join('facturas_entrada', 'detalle_factura_entrada.id_factura', '=', 'facturas_entrada.id_factura')
                    ->join('materias_primas', 'detalle_factura_entrada.id_material', '=', 'materias_primas.id_material')
                    ->select('facturas_entrada.fecha_ingreso as fecha', DB::raw("'Materia Prima' as concepto"), 'materias_primas.nombre_material as detalle', 'detalle_factura_entrada.subtotal as total');

                $mantenimientosQuery = DB::table('mantenimientos_preventivos')
                    ->join('herramientas_maquinaria', 'mantenimientos_preventivos.id_equipo', '=', 'herramientas_maquinaria.id_equipo')
                    ->select('mantenimientos_preventivos.fecha_programada as fecha', DB::raw("'Reparación' as concepto"), 'herramientas_maquinaria.nombre as detalle', 'mantenimientos_preventivos.costo as total');

                if ($fechaInicio) {
                    $comprasQuery->where('facturas_entrada.fecha_ingreso', '>=', $fechaInicio);
                    $mantenimientosQuery->where('mantenimientos_preventivos.fecha_programada', '>=', $fechaInicio);
                }
                if ($fechaFin) {
                    $comprasQuery->where('facturas_entrada.fecha_ingreso', '<=', $fechaFin);
                    $mantenimientosQuery->where('mantenimientos_preventivos.fecha_programada', '<=', $fechaFin);
                }
                $resultados = $comprasQuery->unionAll($mantenimientosQuery)->orderBy('fecha', 'desc')->get();
                break;

            case 'ganancias_globales':
                $gananciasQuery = DB::table('transacciones_abonos')
                    ->leftJoin('ordenes_produccion', 'transacciones_abonos.id_orden', '=', 'ordenes_produccion.id_orden')
                    ->leftJoin('clientes', 'ordenes_produccion.id_cliente', '=', 'clientes.id_cliente')
                    ->select('transacciones_abonos.fecha_pago as fecha', DB::raw("COALESCE(clientes.nombre_completo, 'Cliente N/A') as cliente"), DB::raw("COALESCE(ordenes_produccion.especificaciones_mueble, 'Abono General') as detalle_orden"), 'transacciones_abonos.monto_abonado as total');

                if ($fechaInicio) $gananciasQuery->where('transacciones_abonos.fecha_pago', '>=', $fechaInicio);
                if ($fechaFin) $gananciasQuery->where('transacciones_abonos.fecha_pago', '<=', $fechaFin);

                $resultados = $gananciasQuery->orderBy('fecha', 'desc')->get();
                break;
        }

        return view('admin.reportes', compact('ingresosMes', 'produccionesActivas', 'gastosMes', 'resultados', 'tipo', 'fechaInicio', 'fechaFin'));
    }
}