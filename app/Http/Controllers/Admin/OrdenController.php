<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrdenController extends Controller
{
    /**
     * Muestra el listado de órdenes de producción con KPIs
     */
    public function index(Request $request)
    {
        $buscar = $request->input('search');
        $filtrarCliente = $request->input('id_cliente');
        $filtrarEstado = $request->input('estado');

        // Consulta base con JOIN a la tabla de clientes
        $query = DB::table('ordenes_produccion')
            ->join('clientes', 'ordenes_produccion.id_cliente', '=', 'clientes.id_cliente')
            ->select('ordenes_produccion.*', 'clientes.nombre_completo as nombre_cliente');

        // Filtro de búsqueda por cliente o especificaciones
        if (!empty($buscar)) {
            $query->where(function($q) use ($buscar) {
                $q->where('clientes.nombre_completo', 'LIKE', "%{$buscar}%")
                  ->orWhere('ordenes_produccion.especificaciones_mueble', 'LIKE', "%{$buscar}%");
            });
        }

        // Filtro por cliente
        if (!empty($filtrarCliente)) {
            $query->where('ordenes_produccion.id_cliente', $filtrarCliente);
        }

        // Filtro por estado
        if (!empty($filtrarEstado)) {
            $query->where('ordenes_produccion.estado_pedido', $filtrarEstado);
        }

        // Paginación
        $ordenes = $query->orderBy('ordenes_produccion.id_orden', 'desc')->paginate(10);

        // Lista completa de clientes para select y filtro
        $clientes = DB::table('clientes')->select('id_cliente', 'nombre_completo')->get();

        // Estados disponibles para el filtro
        $estadosDisponibles = DB::table('ordenes_produccion')->distinct()->pluck('estado_pedido');

        // KPIs
        $kpi = [
            'total'       => DB::table('ordenes_produccion')->count(),
            'espera'      => DB::table('ordenes_produccion')->where('estado_pedido', 'En Espera')->count(),
            'fabricacion' => DB::table('ordenes_produccion')->where('estado_pedido', 'En Fabricación')->count(),
            'terminados'  => DB::table('ordenes_produccion')->where('estado_pedido', 'Terminado')->count(),
        ];

        return view('admin.ordenes', compact('ordenes', 'clientes', 'kpi', 'buscar', 'filtrarCliente', 'filtrarEstado', 'estadosDisponibles'));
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
                'valor_total_cotizado'    => 'required',
            ], [
                'fecha_entrega.after_or_equal' => 'La fecha de entrega no puede ser anterior al día de hoy.',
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
                'estado_pedido'           => 'required|string',
                'especificaciones_mueble' => 'required|string',
                'fecha_entrega'           => 'required|date|after_or_equal:today', // Adaptado a fecha_entrega
                'valor_total_cotizado'    => 'required',
            ], [
                'fecha_entrega.after_or_equal' => 'La fecha de entrega no puede ser anterior al día de hoy.',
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

            DB::table('ordenes_produccion')->where('id_orden', $id)->update([
                'estado_pedido'           => $request->estado_pedido,
                'especificaciones_mueble' => $request->especificaciones_mueble,
                'fecha_entrega'           => $request->fecha_entrega, // Adaptado a fecha_entrega
                'valor_total_cotizado'    => $valorLimpio,
            ]);

            return redirect()->route('admin.ordenes')->with('exito', '¡La orden de producción ha sido actualizada!');

        } catch (\Exception $e) {
            logger("Error al actualizar orden de producción: " . $e->getMessage());
            return redirect()->route('admin.ordenes')->with('error', 'Ocurrió un error al actualizar la orden. Intenta nuevamente.');
        }
    }
}