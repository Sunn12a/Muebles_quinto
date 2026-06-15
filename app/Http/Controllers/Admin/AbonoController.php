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
    public function index()
    {
        // 1. Obtener el estado de pago consolidado por cada orden de producción
        $ordenes = DB::table('ordenes_produccion')
            ->join('clientes', 'ordenes_produccion.id_cliente', '=', 'clientes.id_cliente')
            ->select(
                'ordenes_produccion.id_orden', 
                'clientes.nombre_completo as nombre_cliente', 
                'ordenes_produccion.valor_total_cotizado',
                DB::raw('(SELECT COALESCE(SUM(monto_abonado), 0) FROM transacciones_abonos WHERE transacciones_abonos.id_orden = ordenes_produccion.id_orden) as total_abonado')
            )
            ->orderBy('ordenes_produccion.id_orden', 'desc')
            ->get();

        // Calculamos saldos y estados dinámicamente para cada fila de órdenes
        foreach ($ordenes as $orden) {
            $orden->saldo_pendiente = $orden->valor_total_cotizado - $orden->total_abonado;
            
            if ($orden->total_abonado == 0) {
                $orden->estado_pago = 'Pendiente';
            } elseif ($orden->saldo_pendiente <= 0) {
                $orden->estado_pago = 'Pagado';
            } else {
                $orden->estado_pago = 'Parcial';
            }
        }

        // 2. Historial detallado y cronológico de abonos individuales
        $historialAbonos = DB::table('transacciones_abonos')
            ->join('ordenes_produccion', 'transacciones_abonos.id_orden', '=', 'ordenes_produccion.id_orden')
            ->join('clientes', 'ordenes_produccion.id_cliente', '=', 'clientes.id_cliente')
            ->select('transacciones_abonos.*', 'clientes.nombre_completo as nombre_cliente')
            ->orderBy('transacciones_abonos.id_transaccion', 'desc')
            ->get();

        // 3. Cálculo dinámico de los KPIs Superiores
        $totalRecaudado = DB::table('transacciones_abonos')->sum('monto_abonado') ?? 0;
        $totalCotizadoGlobal = DB::table('ordenes_produccion')->sum('valor_total_cotizado') ?? 0;
        $saldoPendienteGlobal = max(0, $totalCotizadoGlobal - $totalRecaudado);
        $conteoAbonos = DB::table('transacciones_abonos')->count();

        $kpis = [
            'recaudado' => $totalRecaudado,
            'pendiente' => $saldoPendienteGlobal,
            'conteo'    => $conteoAbonos
        ];

        return view('admin.abonos', compact('ordenes', 'historialAbonos', 'kpis'));
    }

    /**
     * Registra un nuevo abono a una orden de producción
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_orden'      => 'required|integer',
            'monto_abonado' => 'required',
            'fecha_pago'    => 'required|date',
        ]);

        try {
            $montoLimpio = $request->monto_abonado;
            $montoLimpio = str_replace(['$', '.', ' '], '', $montoLimpio);
            $montoLimpio = (int) preg_replace('/[^0-9]/', '', $montoLimpio);

            $orden = DB::table('ordenes_produccion')->where('id_orden', $request->id_orden)->first();
            if (!$orden) {
                return redirect()->back()->withErrors(['error' => 'La orden seleccionada no existe.']);
            }

            $yaAbonado = DB::table('transacciones_abonos')->where('id_orden', $request->id_orden)->sum('monto_abonado') ?? 0;
            $saldoActual = $orden->valor_total_cotizado - $yaAbonado;

            if ($montoLimpio > $saldoActual) {
                return redirect()->back()->withErrors(['limite' => 'El monto ingresado ($' . number_format($montoLimpio, 0, ',', '.') . ') supera el saldo pendiente de la orden ($' . number_format($saldoActual, 0, ',', '.') . ').']);
            }

            // CORRECCIÓN AQUÍ: Eliminamos 'created_at' para evitar fallos de columna inexistente
            DB::table('transacciones_abonos')->insert([
                'id_orden'      => $request->id_orden,
                'monto_abonado' => $montoLimpio,
                'fecha_pago'    => $request->fecha_pago,
            ]);

            return redirect()->route('admin.abonos')->with('exito', '¡El abono ha sido registrado y procesado correctamente!');

        } catch (\Exception $e) {
            return redirect()->route('admin.abonos')->withErrors(['db_error' => 'Error al registrar abono: ' . $e->getMessage()]);
        }
    }
}