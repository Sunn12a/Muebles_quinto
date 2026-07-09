<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ComprobanteEmitidoMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Support\Bitacora;

class ComprobanteController extends Controller
{
    /**
     * Muestra el panel de Comprobantes de Salida
     */
    public function index(Request $request)
    {
        $totalComprobantes = DB::table('comprobantes_salida')->count();
        $ordenesConComprobante = DB::table('comprobantes_salida')->distinct()->count('id_orden');

        $query = DB::table('comprobantes_salida')
            ->join('ordenes_produccion', 'comprobantes_salida.id_orden', '=', 'ordenes_produccion.id_orden')
            ->join('clientes', 'ordenes_produccion.id_cliente', '=', 'clientes.id_cliente')
            ->select(
                'comprobantes_salida.id_comprobante',
                'ordenes_produccion.id_orden',
                'clientes.nombre_completo as nombre_cliente',
                'ordenes_produccion.especificaciones_mueble',
                'comprobantes_salida.numero_comprobante_digital',
                'comprobantes_salida.fecha_emision'
            )
            ->orderBy('comprobantes_salida.id_comprobante', 'desc');

        if ($request->filled('search')) {
            $s = $request->get('search');
            $query->where(function($q) use ($s) {
                $q->where('ordenes_produccion.id_orden', 'like', "%{$s}%")
                ->orWhere('clientes.nombre_completo', 'like', "%{$s}%")
                ->orWhere('comprobantes_salida.numero_comprobante_digital', 'like', "%{$s}%");
            });
        }

        $comprobantes = $query->paginate(10)->withQueryString();

        // 2. Órdenes elegibles (Terminadas y Pagadas) que no tengan comprobante
        $ordenesDisponibles = DB::table('ordenes_produccion')
            ->join('clientes', 'ordenes_produccion.id_cliente', '=', 'clientes.id_cliente')
            ->leftJoin('comprobantes_salida', 'ordenes_produccion.id_orden', '=', 'comprobantes_salida.id_orden')
            ->where('ordenes_produccion.estado_pedido', '=', 'Terminado')
            ->whereNull('comprobantes_salida.id_comprobante')
            ->where(function($query) {
                $query->whereRaw('(SELECT IFNULL(SUM(monto_abonado), 0) FROM transacciones_abonos WHERE transacciones_abonos.id_orden = ordenes_produccion.id_orden) >= ordenes_produccion.valor_total_cotizado');
            })
            ->select('ordenes_produccion.id_orden', 'clientes.nombre_completo')
            ->get();

        /**
         * 3. GENERACIÓN AUTOMÁTICA DEL NUMERO DE COMPROBANTE
         * Busca el formato CS-ANIO-NUMERO (Ej: CS-2026-001)
         */
        $anioActual = date('Y');
        $ultimoComprobante = DB::table('comprobantes_salida')
            ->where('numero_comprobante_digital', 'LIKE', "CS-{$anioActual}-%")
            ->orderBy('id_comprobante', 'desc')
            ->first();

        if ($ultimoComprobante) {
            // Si existe, separamos por guiones y tomamos el último segmento numérico
            $partes = explode('-', $ultimoComprobante->numero_comprobante_digital);
            $consecutivo = (int) end($partes);
            $nuevoConsecutivo = $consecutivo + 1;
        } else {
            // Si es el primero del año
            $nuevoConsecutivo = 1;
        }

        // Formatea el número rellenando con ceros a la izquierda (ej: 001, 002... 015)
        $siguienteComprobante = 'CS-' . $anioActual . '-' . str_pad($nuevoConsecutivo, 3, '0', STR_PAD_LEFT);

        return view('admin.comprobantes', compact(
            'comprobantes', 
            'totalComprobantes', 
            'ordenesConComprobante', 
            'ordenesDisponibles',
            'siguienteComprobante' // Enviado a la vista
        ));
    }

    /**
     * Registra un nuevo comprobante de salida
     */
    public function store(Request $request)
    {
        try {
            // Ya no validamos 'numero_comprobante_digital' desde el request porque lo creará el servidor
            $request->validate([
                'id_orden' => 'required|integer',
            ], [
                'id_orden.required' => 'Debe seleccionar una orden.',
                'id_orden.integer'  => 'La orden seleccionada no es válida.',
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', collect($e->errors())->flatten()->first());
        }

        try {
            $orden = DB::table('ordenes_produccion')->where('id_orden', $request->id_orden)->first();
            if (!$orden) {
                return redirect()->back()->with('error', 'La orden seleccionada no es válida.')->withInput();
            }

            if ($orden->estado_pedido !== 'Terminado') {
                return redirect()->back()->with('error', 'La orden debe estar terminada.')->withInput();
            }

            $totalAbonado = DB::table('transacciones_abonos')->where('id_orden', $request->id_orden)->sum('monto_abonado');
            if ($totalAbonado < $orden->valor_total_cotizado) {
                return redirect()->back()->with('error', 'La orden presenta saldos pendientes.')->withInput();
            }

            /**
             * Volvemos a generar el código aquí antes de insertar para evitar duplicados en sistemas multiusuario
             */
            $anioActual = date('Y');
            $ultimoComprobante = DB::table('comprobantes_salida')
                ->where('numero_comprobante_digital', 'LIKE', "CS-{$anioActual}-%")
                ->orderBy('id_comprobante', 'desc')
                ->first();

            if ($ultimoComprobante) {
                $partes = explode('-', $ultimoComprobante->numero_comprobante_digital);
                $nuevoConsecutivo = (int) end($partes) + 1;
            } else {
                $nuevoConsecutivo = 1;
            }
            $codigoComprobante = 'CS-' . $anioActual . '-' . str_pad($nuevoConsecutivo, 3, '0', STR_PAD_LEFT);

            // Insertar de forma segura
            $idComprobante = DB::table('comprobantes_salida')->insertGetId([
                'id_orden'                   => $request->id_orden,
                'numero_comprobante_digital' => $codigoComprobante,
                'fecha_emision'              => date('Y-m-d H:i:s'), // Fecha y hora actual del servidor
            ]);

            // Registro manual en la bitácora de auditoría: esta tabla se
            // maneja con DB::table() (no es un modelo Eloquent), por lo
            // que el AuditoriaObserver nunca se dispara aquí.
            Bitacora::registrar(
                'comprobantes_salida',
                'INSERT',
                "Se emitió el comprobante {$codigoComprobante} (ID {$idComprobante}) para la orden #{$request->id_orden}"
            );

            // 🌟 Envío automático por correo del comprobante en PDF (solo si el
            // cliente registró correo electrónico; ese campo es opcional).
            $this->enviarComprobantePorCorreo($request->id_orden);

            return redirect()->route('admin.comprobantes')->with('exito', '¡Comprobante ' . $codigoComprobante . ' emitido con éxito!');

        } catch (\Exception $e) {
            logger("Error al registrar comprobante de salida: " . $e->getMessage());
            return redirect()->route('admin.comprobantes')->with('error', 'Ocurrió un error al guardar el comprobante. Intenta nuevamente.');
        }
    }

    /**
     * Genera la vista optimizada para imprimir o descargar el comprobante en PDF
     */
    public function imprimir($id)
    {
        // Obtener el comprobante con los detalles completos de la orden y el cliente
        $comprobante = DB::table('comprobantes_salida')
            ->join('ordenes_produccion', 'comprobantes_salida.id_orden', '=', 'ordenes_produccion.id_orden')
            ->join('clientes', 'ordenes_produccion.id_cliente', '=', 'clientes.id_cliente')
            ->select(
                'comprobantes_salida.id_comprobante',
                'comprobantes_salida.numero_comprobante_digital',
                'comprobantes_salida.fecha_emision',
                'ordenes_produccion.id_orden',
                'ordenes_produccion.especificaciones_mueble',
                'ordenes_produccion.valor_total_cotizado',
                'clientes.nombre_completo as nombre_cliente'
            )
            ->where('comprobantes_salida.id_comprobante', $id)
            ->first();

        // Si no se encuentra, regresar con un error
        if (!$comprobante) {
            return redirect()->back()->with('error', 'El comprobante solicitado no existe.');
        }

        // Retornar la plantilla limpia especial para impresión
        return view('admin.comprobantes_print', compact('comprobante'));
    }

    /**
     * Genera el PDF del comprobante y lo envía por correo al cliente, si
     * este registró una dirección de correo (el campo es opcional). Si el
     * cliente no tiene correo, o si el envío falla por cualquier motivo,
     * no se interrumpe el flujo de emisión del comprobante: solo se
     * registra el error en el log.
     */
    private function enviarComprobantePorCorreo(int $idOrden): void
    {
        $comprobante = DB::table('comprobantes_salida')
            ->join('ordenes_produccion', 'comprobantes_salida.id_orden', '=', 'ordenes_produccion.id_orden')
            ->join('clientes', 'ordenes_produccion.id_cliente', '=', 'clientes.id_cliente')
            ->select(
                'comprobantes_salida.id_comprobante',
                'comprobantes_salida.numero_comprobante_digital',
                'comprobantes_salida.fecha_emision',
                'ordenes_produccion.id_orden',
                'ordenes_produccion.especificaciones_mueble',
                'ordenes_produccion.valor_total_cotizado',
                'clientes.nombre_completo as nombre_cliente',
                'clientes.correo_electronico'
            )
            ->where('comprobantes_salida.id_orden', $idOrden)
            ->orderBy('comprobantes_salida.id_comprobante', 'desc')
            ->first();

        if (!$comprobante || empty($comprobante->correo_electronico)) {
            return; // Cliente sin correo registrado: no hay nada que enviar
        }

        try {
            $pdfContent = Pdf::loadView('admin.comprobantes_pdf', compact('comprobante'))->output();
            Mail::to($comprobante->correo_electronico)->send(new ComprobanteEmitidoMail($comprobante, $pdfContent));
        } catch (\Exception $e) {
            logger("Error al enviar el comprobante {$comprobante->numero_comprobante_digital} por correo: " . $e->getMessage());
        }
    }
}