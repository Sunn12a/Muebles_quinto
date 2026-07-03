<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AbonoController extends Controller
{
    /**
     * Muestra el panel de Pagos y Abonos con KPIs e Historiales
     */
    public function index(Request $request)
    {
        // 1. Obtener el estado de pago consolidado por cada orden de producción (paginado, 5 por página)
        $ordenesQuery = DB::table('ordenes_produccion')
            ->join('clientes', 'ordenes_produccion.id_cliente', '=', 'clientes.id_cliente')
            ->select(
                'ordenes_produccion.id_orden', 
                'clientes.id_cliente as id_cliente',
                'clientes.nombre_completo as nombre_cliente', 
                'ordenes_produccion.valor_total_cotizado',
                DB::raw('(SELECT COALESCE(SUM(monto_abonado), 0) FROM transacciones_abonos WHERE transacciones_abonos.id_orden = ordenes_produccion.id_orden) as total_abonado')
            )
            // 🌟 Ocultar las órdenes que ya tienen comprobante de salida emitido
            ->whereNotExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('comprobantes_salida')
                    ->whereColumn('comprobantes_salida.id_orden', 'ordenes_produccion.id_orden');
            })
            // 🌟 Las órdenes Canceladas no deben mostrarse en Pagos y Abonos
            ->where('ordenes_produccion.estado_pedido', '!=', 'Cancelado')
            ->orderBy('ordenes_produccion.id_orden', 'desc');

        // Filtros: búsqueda (por cliente o id_orden) y estado de pago (Pagado, Parcial, Pendiente)
        if ($request->filled('search')) {
            $s = $request->get('search');
            $ordenesQuery->where(function($q) use ($s) {
                $q->where('clientes.nombre_completo', 'like', "%{$s}%")
                  ->orWhere('ordenes_produccion.id_orden', 'like', "%{$s}%");
            });
        }

        if ($request->has('estado') && $request->get('estado') !== null && $request->get('estado') !== '') {
            $estado = $request->get('estado');
            if ($estado === 'Pagado') {
                $ordenesQuery->whereRaw("(SELECT COALESCE(SUM(monto_abonado),0) FROM transacciones_abonos WHERE transacciones_abonos.id_orden = ordenes_produccion.id_orden) >= ordenes_produccion.valor_total_cotizado");
            } elseif ($estado === 'Parcial') {
                $ordenesQuery->whereRaw("(SELECT COALESCE(SUM(monto_abonado),0) FROM transacciones_abonos WHERE transacciones_abonos.id_orden = ordenes_produccion.id_orden) > 0");
                $ordenesQuery->whereRaw("(SELECT COALESCE(SUM(monto_abonado),0) FROM transacciones_abonos WHERE transacciones_abonos.id_orden = ordenes_produccion.id_orden) < ordenes_produccion.valor_total_cotizado");
            } elseif ($estado === 'Pendiente') {
                $ordenesQuery->whereRaw("(SELECT COALESCE(SUM(monto_abonado),0) FROM transacciones_abonos WHERE transacciones_abonos.id_orden = ordenes_produccion.id_orden) = 0");
            }
        }

        $ordenes = $ordenesQuery->paginate(5, ['*'], 'ordenes_page')->withQueryString(); // 🌟 pageName propio para no chocar con el de historialAbonos// 🌟 pageName propio para no chocar con el de historialAbonos

        // Calculamos saldos y estados dinámicamente para cada fila de órdenes (solo la página actual)
        foreach ($ordenes as $orden) {
            // Convertir a flotantes para evitar problemas de tipos con decimal de la BD
            $orden->valor_total_cotizado = (float) $orden->valor_total_cotizado;
            $orden->total_abonado = (float) $orden->total_abonado;
            
            $orden->saldo_pendiente = $orden->valor_total_cotizado - $orden->total_abonado;
            
            if ($orden->total_abonado == 0) {
                $orden->estado_pago = 'Pendiente';
            } elseif ($orden->saldo_pendiente <= 0) {
                $orden->estado_pago = 'Pagado';
            } else {
                $orden->estado_pago = 'Parcial';
            }
        }

        // 2. Historial detallado y cronológico de abonos individuales (paginado, 5 por página, pageName propio)
        $historialQuery = DB::table('transacciones_abonos')
            ->join('ordenes_produccion', 'transacciones_abonos.id_orden', '=', 'ordenes_produccion.id_orden')
            ->join('clientes', 'ordenes_produccion.id_cliente', '=', 'clientes.id_cliente')
            ->select('transacciones_abonos.*', 'clientes.nombre_completo as nombre_cliente')
            // 🌟 Ocultar del historial los abonos de órdenes que ya tienen comprobante de salida emitido
            ->whereNotExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('comprobantes_salida')
                    ->whereColumn('comprobantes_salida.id_orden', 'transacciones_abonos.id_orden');
            })
            // 🌟 Las órdenes Canceladas tampoco deben aparecer en el historial de abonos
            ->where('ordenes_produccion.estado_pedido', '!=', 'Cancelado')
            ->orderBy('transacciones_abonos.id_transaccion', 'desc');

        if ($request->filled('buscar_historial')) {
            $bh = $request->get('buscar_historial');
            $historialQuery->where(function($q) use ($bh) {
                $q->where('clientes.nombre_completo', 'like', "%{$bh}%")
                ->orWhere('transacciones_abonos.id_orden', 'like', "%{$bh}%");
            });
        }

        $historialAbonos = $historialQuery->paginate(5, ['*'], 'abonos_page')->withQueryString();

        // 3. Cálculo dinámico de los KPIs Superiores
        $totalRecaudado = (float) (DB::table('transacciones_abonos')->sum('monto_abonado') ?? 0);
        $totalCotizadoGlobal = (float) (DB::table('ordenes_produccion')->sum('valor_total_cotizado') ?? 0);
        $saldoPendienteGlobal = max(0, $totalCotizadoGlobal - $totalRecaudado);
        $conteoAbonos = DB::table('transacciones_abonos')->count();

        $kpis = [
            'recaudado' => $totalRecaudado,
            'pendiente' => $saldoPendienteGlobal,
            'conteo'    => $conteoAbonos
        ];

        // 4. Listado COMPLETO (sin paginar) de órdenes con saldo pendiente, exclusivo para el
        // <select> del modal "Registrar Abono". El usuario debe poder elegir cualquier orden
        // pendiente, no solo las 5 que se muestran en la página actual de la tabla visual.
        $ordenesConSaldo = DB::table('ordenes_produccion')
            ->join('clientes', 'ordenes_produccion.id_cliente', '=', 'clientes.id_cliente')
            ->select(
                'ordenes_produccion.id_orden',
                'clientes.id_cliente as id_cliente',
                'clientes.nombre_completo as nombre_cliente',
                'ordenes_produccion.valor_total_cotizado',
                DB::raw('(SELECT COALESCE(SUM(monto_abonado), 0) FROM transacciones_abonos WHERE transacciones_abonos.id_orden = ordenes_produccion.id_orden) as total_abonado')
            )
            // 🌟 Una orden Cancelada no debe poder recibir más abonos
            ->where('ordenes_produccion.estado_pedido', '!=', 'Cancelado')
            ->orderBy('ordenes_produccion.id_orden', 'desc')
            ->get()
            ->map(function ($orden) {
                $orden->valor_total_cotizado = (float) $orden->valor_total_cotizado;
                $orden->total_abonado = (float) $orden->total_abonado;
                $orden->saldo_pendiente = $orden->valor_total_cotizado - $orden->total_abonado;
                return $orden;
            })
            ->filter(fn ($orden) => $orden->saldo_pendiente > 0);

        return view('admin.abonos', compact('ordenes', 'historialAbonos', 'kpis', 'ordenesConSaldo'));
    }

    /**
     * Registra un nuevo abono a una orden de producción
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'id_orden'      => 'required|integer',
                'monto_abonado' => 'required|numeric|min:1',
                'fecha_pago'    => 'required|date',
            ], [
                'id_orden.required'      => 'Debe seleccionar una orden.',
                'monto_abonado.required' => 'El monto abonado es obligatorio.',
                'monto_abonado.numeric'  => 'El monto abonado debe ser un número.',
                'monto_abonado.min'      => 'El monto abonado debe ser mayor a cero.',
                'fecha_pago.required'    => 'La fecha de pago es obligatoria.',
                'fecha_pago.date'        => 'La fecha de pago no es válida.',
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', collect($e->errors())->flatten()->first());
        }

        try {
            // Sanitización segura: se remueven caracteres de formato si los hay, conservando el valor numérico
            $montoLimpio = $request->monto_abonado;
            if (is_string($montoLimpio)) {
                $montoLimpio = str_replace(['$', '.', ' '], '', $montoLimpio);
                $montoLinter = preg_replace('/[^0-9.]/', '', $montoLimpio);
                $montoLimpio = (float) $montoLinter;
            }

            $orden = DB::table('ordenes_produccion')->where('id_orden', $request->id_orden)->first();
            if (!$orden) {
                return redirect()->back()->with('error', 'La orden seleccionada no existe.')->withInput();
            }

            // 🌟 Una orden Cancelada no puede recibir más abonos
            if ($orden->estado_pedido === 'Cancelado') {
                return redirect()->back()->with('error', 'No es posible registrar abonos: la orden se encuentra Cancelada.')->withInput();
            }

            $yaAbonado = (float) (DB::table('transacciones_abonos')->where('id_orden', $request->id_orden)->sum('monto_abonado') ?? 0);
            $saldoActual = (float) $orden->valor_total_cotizado - $yaAbonado;

            // 🌟 El abono inicial (cuando la orden aún no tiene ningún abono registrado)
            // debe ser al menos el 50% del valor total cotizado. Los abonos posteriores
            // no tienen ese piso, solo deben respetar el saldo pendiente (validado más abajo).
            if ($yaAbonado == 0) {
                $minimoInicial = $orden->valor_total_cotizado * 0.5;
                if (($minimoInicial - $montoLimpio) > 0.01) {
                    return redirect()->back()
                        ->with('error', 'El abono inicial debe ser al menos el 50% del valor total cotizado ($' . number_format($minimoInicial, 0, ',', '.') . ').')
                        ->withInput();
                }
            }

            // Validación de límites con una tolerancia para evitar errores por flotantes mínimos
            if (($montoLimpio - $saldoActual) > 0.01) {
                return redirect()->back()
                    ->with('error', 'El monto ingresado ($' . number_format($montoLimpio, 0, ',', '.') . ') supera el saldo pendiente de la orden ($' . number_format($saldoActual, 0, ',', '.') . ').')
                    ->withInput();
            }

            // Inserción limpia en la base de datos sin marcas de tiempo innecesarias
            DB::table('transacciones_abonos')->insert([
                'id_orden'      => $request->id_orden,
                'monto_abonado' => $montoLimpio,
                'fecha_pago'    => $request->fecha_pago,
            ]);

            return redirect()->route('admin.abonos')->with('exito', '¡El abono ha sido registrado y procesado correctamente!');

        } catch (\Exception $e) {
            logger("Error al registrar abono: " . $e->getMessage());
            return redirect()->route('admin.abonos')->with('error', 'Ocurrió un error al registrar el abono. Intenta nuevamente.');
        }
    }
}