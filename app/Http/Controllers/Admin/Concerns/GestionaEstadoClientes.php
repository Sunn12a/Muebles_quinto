<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * Lógica compartida entre ClienteController y OrdenController para mantener
 * sincronizado el estado Activo/Inactivo de los clientes.
 *
 * Reglas de negocio:
 *
 *  A) Protección por orden activa: si el cliente tiene una orden que aún no
 *     tiene comprobante de salida emitido y no está "Cancelado", nunca se
 *     inactiva automáticamente, sin importar fechas.
 *
 *  B) Ventana de gracia de 24h tras una reactivación manual: cuando un
 *     cliente pasa de Inactivo a Activo (vía el modal de edición), arranca
 *     un plazo de 24h para crearle una nueva orden. Si en ese tiempo no
 *     queda protegido por la regla A, se vuelve a marcar Inactivo.
 *
 *  C) Conteo mensual desde la última actividad real: si no aplica la
 *     ventana de gracia (B), el mes se cuenta desde lo más reciente entre
 *     la fecha del último comprobante de salida emitido y la fecha de
 *     cancelación de su última orden cancelada (aunque haya tenido
 *     comprobantes antes de esa cancelación).
 */
trait GestionaEstadoClientes
{
    private function desactivarClientesPorInactividad(): void
    {
        $ahora = now();

        $clientesActivos = DB::table('clientes')->where('estado', 'Activo')->get();

        foreach ($clientesActivos as $cliente) {
            // Regla A: si tiene una orden activa (sin comprobante y no cancelada), se protege.
            $tieneOrdenActiva = DB::table('ordenes_produccion as op')
                ->where('op.id_cliente', $cliente->id_cliente)
                ->where('op.estado_pedido', '!=', 'Cancelado')
                ->whereNotExists(function ($q) {
                    $q->select(DB::raw(1))
                      ->from('comprobantes_salida as cs')
                      ->whereColumn('cs.id_orden', 'op.id_orden');
                })
                ->exists();

            if ($tieneOrdenActiva) {
                continue;
            }

            // Última actividad real: lo más reciente entre el último comprobante
            // emitido y la última cancelación registrada del cliente.
            $ultimoComprobante = DB::table('ordenes_produccion as op')
                ->join('comprobantes_salida as cs', 'cs.id_orden', '=', 'op.id_orden')
                ->where('op.id_cliente', $cliente->id_cliente)
                ->max('cs.fecha_emision');

            $ultimaCancelacion = DB::table('ordenes_produccion')
                ->where('id_cliente', $cliente->id_cliente)
                ->where('estado_pedido', 'Cancelado')
                ->max('fecha_cancelacion');

            $ultimaActividad = collect([$ultimoComprobante, $ultimaCancelacion])
                ->filter()
                ->map(fn ($fecha) => Carbon::parse($fecha))
                ->sortDesc()
                ->first();

            // Regla B: si la última reactivación es igual o más reciente que la
            // última actividad real, el cliente está en periodo de gracia de 24h.
            $enPeriodoDeGracia = $cliente->fecha_activacion
                && (!$ultimaActividad || Carbon::parse($cliente->fecha_activacion)->gte($ultimaActividad));

            if ($enPeriodoDeGracia) {
                if (Carbon::parse($cliente->fecha_activacion)->diffInHours($ahora) >= 24) {
                    DB::table('clientes')->where('id_cliente', $cliente->id_cliente)->update([
                        'estado' => 'Inactivo',
                        'fecha_activacion' => null,
                    ]);
                }
                continue;
            }

            // Regla C: conteo mensual normal desde la última actividad real.
            if ($ultimaActividad && $ultimaActividad->lt($ahora->copy()->subMonth())) {
                DB::table('clientes')->where('id_cliente', $cliente->id_cliente)->update([
                    'estado' => 'Inactivo',
                    'fecha_activacion' => null,
                ]);
            }
        }
    }
}