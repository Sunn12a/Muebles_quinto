<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\GestionaEstadoClientes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrdenController extends Controller
{
    use GestionaEstadoClientes;

    /**
     * Muestra el listado de órdenes de producción con KPIs
     */
    public function index(Request $request)
    {
        // 🌟 Igual que en ClienteController: mantenemos el estado de los
        // clientes al día antes de armar el combo de "Nueva Orden"
        // (ver reglas en el trait GestionaEstadoClientes).
        $this->desactivarClientesPorInactividad();

        $ordenesQuery = DB::table('ordenes_produccion')
            ->join('clientes', 'ordenes_produccion.id_cliente', '=', 'clientes.id_cliente')
            ->select('ordenes_produccion.*', 'clientes.nombre_completo as nombre_cliente')
            // 🌟 Ocultar del listado las órdenes que ya tienen comprobante de salida emitido
            ->whereNotExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('comprobantes_salida')
                    ->whereColumn('comprobantes_salida.id_orden', 'ordenes_produccion.id_orden');
            })
            // 🌟 Las órdenes "Cancelado" se mantienen visibles/editables 5 días desde su cancelación;
            // pasado ese plazo, dejan de aparecer en el listado.
            ->where(function ($q) {
                $q->where('ordenes_produccion.estado_pedido', '!=', 'Cancelado')
                  ->orWhere(function ($q2) {
                      $q2->where('ordenes_produccion.estado_pedido', 'Cancelado')
                         ->where(function ($q3) {
                             $q3->whereNull('ordenes_produccion.fecha_cancelacion')
                                ->orWhere('ordenes_produccion.fecha_cancelacion', '>=', now()->subDays(5));
                         });
                  });
            })
            ->orderBy('ordenes_produccion.id_orden', 'desc');

        if ($request->filled('estado')) {
            $ordenesQuery->where('ordenes_produccion.estado_pedido', $request->get('estado'));
        }

        if ($request->filled('search')) {
            $s = $request->get('search');
            $ordenesQuery->where(function($q) use ($s) {
                $q->where('clientes.nombre_completo', 'like', "%{$s}%")
                ->orWhere('ordenes_produccion.especificaciones_mueble', 'like', "%{$s}%")
                ->orWhere('ordenes_produccion.id_orden', 'like', "%{$s}%");
            });
        }

        $ordenes = $ordenesQuery->paginate(10)->withQueryString();

        // 🌟 Solo clientes Activos pueden elegirse en "Nueva Orden"
        $clientes = DB::table('clientes')
            ->select('id_cliente', 'nombre_completo', 'cedula_nit')
            ->where('estado', 'Activo')
            ->orderBy('nombre_completo')
            ->get();

        $kpi = [
            'total'       => DB::table('ordenes_produccion')->count(),
            'espera'      => DB::table('ordenes_produccion')->where('estado_pedido', 'En Espera')->count(),
            'fabricacion' => DB::table('ordenes_produccion')->where('estado_pedido', 'En Fabricación')->count(),
            'terminados'  => DB::table('ordenes_produccion')->where('estado_pedido', 'Terminado')->count(),
        ];

        return view('admin.ordenes', compact('ordenes', 'clientes', 'kpi'));
    }

    /**
     * Registra una nueva orden de producción
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'id_cliente'              => 'required',
                'especificaciones_mueble' => 'required|string',
                'fecha_entrega'           => 'required|date|after_or_equal:today', // Adaptado a fecha_entrega
                'valor_total_cotizado' => 'required|numeric|min:0',
            ], [
                'fecha_entrega.after_or_equal' => 'La fecha de entrega no puede ser anterior al día de hoy.',
                'el valor_total_cotizado.numeric' => 'El valor cotizado debe ser un número válido.',
                'id_cliente.required'              => 'Debe seleccionar un cliente.',
                'especificaciones_mueble.required' => 'Las especificaciones del mueble son obligatorias.',
                'fecha_entrega.required'           => 'La fecha de entrega es obligatoria.',
                'fecha_entrega.date'               => 'La fecha de entrega no es válida.',
                'valor_total_cotizado.required'    => 'El valor cotizado es obligatorio.',
                'valor_total_cotizado.min'         => 'El valor cotizado debe ser mayor a cero.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('admin.ordenes')
                             ->withInput()
                             ->with('error', collect($e->errors())->flatten()->first());
        }

        try {
            // Elimina el signo $, espacios, puntos de miles y comas decimales si existieran
            $valorLimpio = $request->valor_total_cotizado;
            $valorLimpio = str_replace(['$', '.', ' '], '', $valorLimpio);
            $valorLimpio = explode(',', $valorLimpio)[0]; // descarta decimales si los hay
            $valorLimpio = (int) preg_replace('/[^0-9]/', '', $valorLimpio);

            // Si tras la limpieza no quedó ningún dígito válido, el valor quedaría en 0
            // sin que el usuario reciba ningún aviso. Lo rechazamos explícitamente.
            if ($valorLimpio <= 0) {
                return redirect()->route('admin.ordenes')
                    ->withInput()
                    ->with('error', 'El valor cotizado debe ser un número mayor a cero.');
            }

            DB::table('ordenes_produccion')->insert([
                'id_cliente'              => $request->id_cliente,
                'especificaciones_mueble' => $request->especificaciones_mueble,
                'fecha_entrega'           => $request->fecha_entrega, // Adaptado a fecha_entrega
                'valor_total_cotizado'    => $valorLimpio,
                'estado_pedido'           => 'En Espera', 
            ]);

            return redirect()->route('admin.ordenes')->with('exito', '¡Orden de producción creada e iniciada con éxito!');

        } catch (\Exception $e) {
            logger("Error al registrar orden de producción: " . $e->getMessage());
            return redirect()->route('admin.ordenes')->with('error', 'Ocurrió un error al registrar la orden. Intenta nuevamente.');
        }
    }

    /**
     * Actualiza el estado y los datos de una orden
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'estado_pedido' => ['required', Rule::in(['En Espera', 'En Fabricación', 'Terminado', 'Cancelado'])],
                'especificaciones_mueble' => 'required|string',
                'fecha_entrega'           => 'required|date|after_or_equal:today', // Adaptado a fecha_entrega
                'valor_total_cotizado' => 'required|numeric|min:0',
            ], [
                'fecha_entrega.after_or_equal' => 'La fecha de entrega no puede ser anterior al día de hoy.',
                'estado_pedido.in' => 'El estado seleccionado no es válido.',
                'id_cliente.required'              => 'Debe seleccionar un cliente.',
                'especificaciones_mueble.required' => 'Las especificaciones del mueble son obligatorias.',
                'fecha_entrega.required'           => 'La fecha de entrega es obligatoria.',
                'fecha_entrega.date'               => 'La fecha de entrega no es válida.',
                'valor_total_cotizado.required'    => 'El valor cotizado es obligatorio.',
                'valor_total_cotizado.numeric'     => 'El valor cotizado debe ser un número válido.',
                'valor_total_cotizado.min'         => 'El valor cotizado debe ser mayor a cero.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('admin.ordenes')
                             ->withInput()
                             ->with('error', collect($e->errors())->flatten()->first());
        }

        try {
            // Limpieza estricta de formatos de moneda para evitar acumulaciones numéricas
            $valorLimpio = $request->valor_total_cotizado;
            $valorLimpio = str_replace(['$', '.', ' '], '', $valorLimpio);
            $valorLimpio = explode(',', $valorLimpio)[0];
            $valorLimpio = (int) preg_replace('/[^0-9]/', '', $valorLimpio);

            // Mismo resguardo que en store(): si tras la limpieza no quedó ningún
            // dígito válido, rechazamos en vez de guardar la orden con valor $0.
            if ($valorLimpio <= 0) {
                return redirect()->route('admin.ordenes')
                    ->withInput()
                    ->with('error', 'El valor cotizado debe ser un número mayor a cero.');
            }

            // 🌟 Detectamos el estado actual para saber si la orden recién pasa a "Cancelado"
            $estadoActual = DB::table('ordenes_produccion')->where('id_orden', $id)->value('estado_pedido');

            $datosActualizar = [
                'estado_pedido'           => $request->estado_pedido,
                'especificaciones_mueble' => $request->especificaciones_mueble,
                'fecha_entrega'           => $request->fecha_entrega, // Adaptado a fecha_entrega
                'valor_total_cotizado'    => $valorLimpio,
            ];

            if ($request->estado_pedido === 'Cancelado' && $estadoActual !== 'Cancelado') {
                // Primera vez que se cancela: arranca el conteo de los 5 días de gracia
                $datosActualizar['fecha_cancelacion'] = now();
            } elseif ($request->estado_pedido !== 'Cancelado') {
                // Si se reactiva o cambia a otro estado, se limpia la marca de cancelación
                $datosActualizar['fecha_cancelacion'] = null;
            }

            DB::table('ordenes_produccion')->where('id_orden', $id)->update($datosActualizar);

            return redirect()->route('admin.ordenes')->with('exito', '¡La orden de producción ha sido actualizada!');

        } catch (\Exception $e) {
            logger("Error al actualizar orden de producción: " . $e->getMessage());
            return redirect()->route('admin.ordenes')->with('error', 'Ocurrió un error al actualizar la orden. Intenta nuevamente.');
        }
    }
}