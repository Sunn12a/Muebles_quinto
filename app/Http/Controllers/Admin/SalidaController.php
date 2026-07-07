<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SalidaController extends Controller
{
    /**
     * Muestra la lista de salidas de insumos y datos de producción.
     */
    public function index(Request $request)
    {
        // Obtener el historial de consumos con sus respectivas relaciones
        $query = DB::table('consumo_insumos_produccion')
            ->join('materias_primas', 'consumo_insumos_produccion.id_material', '=', 'materias_primas.id_material')
            ->join('ordenes_produccion', 'consumo_insumos_produccion.id_orden', '=', 'ordenes_produccion.id_orden')
            ->select(
                'consumo_insumos_produccion.id_consumo',
                'consumo_insumos_produccion.cantidad_descontada',
                'consumo_insumos_produccion.id_orden',
                'consumo_insumos_produccion.id_material',
                'materias_primas.nombre_material',
                'ordenes_produccion.especificaciones_mueble',
                'ordenes_produccion.estado_pedido'
            );

        if ($request->filled('id_material')) {
            $query->where('consumo_insumos_produccion.id_material', $request->input('id_material'));
        }

        if ($request->filled('id_orden')) {
            $query->where('consumo_insumos_produccion.id_orden', $request->input('id_orden'));
        }

        // Búsqueda libre
        $buscar = $request->input('search');
        if ($request->filled('search')) {
            $query->where(function($q) use ($buscar) {
                $q->where('materias_primas.nombre_material', 'like', "%{$buscar}%")
                  ->orWhere('consumo_insumos_produccion.id_orden', 'like', "%{$buscar}%");
            });
        }

        $salidas = $query->orderBy('consumo_insumos_produccion.id_consumo', 'desc')
        ->paginate(10)
        ->withQueryString();
        
        // Cargar materias primas para el formulario
        // (unidad_medida ya no vive en materias_primas, ahora vive en la tabla puente
        // proveedor_materia_prima, así que se necesita el JOIN)
        $materiasPrimas = DB::table('materias_primas')
            ->leftJoin('proveedor_materia_prima', 'materias_primas.id_material', '=', 'proveedor_materia_prima.id_material')
            ->select(
                'materias_primas.id_material',
                'materias_primas.nombre_material',
                'materias_primas.stock_actual',
                'proveedor_materia_prima.unidad_medida'
            )
            ->groupBy(
                'materias_primas.id_material',
                'materias_primas.nombre_material',
                'materias_primas.stock_actual',
                'proveedor_materia_prima.unidad_medida'
            )
            ->orderBy('materias_primas.nombre_material', 'asc')
            ->get();

        // Lista para el dropdown de filtro (solo id y nombre)
        $materialesFiltro = DB::table('materias_primas')
            ->select('id_material', 'nombre_material')
            ->orderBy('nombre_material', 'asc')
            ->get();

        // Cargar órdenes activas
        $ordenesActivas = DB::table('ordenes_produccion')
            ->whereIn('estado_pedido', ['En Espera', 'En Fabricación'])
            ->select('id_orden', 'especificaciones_mueble')
            ->orderBy('id_orden', 'desc')
            ->get();

        $ordenesFiltro = DB::table('ordenes_produccion')
            ->select('id_orden')
            ->orderBy('id_orden', 'desc')
            ->get();

        // Indicadores: se cuenta cada INSERT en consumo_insumos_produccion
        // registrado en la bitácora de auditoría, que guarda la fecha real
        // de cualquier usuario (admin u operario) sin depender de comprobantes
        $salidasHoy = DB::table('bitacora_auditoria')
            ->where('tabla_afectada', 'consumo_insumos_produccion')
            ->where('tipo_accion', 'INSERT')
            ->whereDate('fecha', Carbon::today())
            ->count();

        $salidasEsteMes = DB::table('bitacora_auditoria')
            ->where('tabla_afectada', 'consumo_insumos_produccion')
            ->where('tipo_accion', 'INSERT')
            ->whereMonth('fecha', Carbon::now()->month)
            ->whereYear('fecha', Carbon::now()->year)
            ->count();

        return view('admin.salidas', compact(
            'salidas',
            'materiasPrimas',
            'ordenesActivas',
            'salidasHoy',
            'salidasEsteMes',
            'materialesFiltro',
            'ordenesFiltro',
            'buscar'
        ));
    }

    /**
     * Registra el consumo y procesa el descuento de inventario en una transacción.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_material' => 'required|integer',
            'id_orden' => 'required|integer',
            'cantidad_descontada' => 'required|numeric|min:0.01',
        ]);

        DB::beginTransaction();

        try {
            $orden = DB::table('ordenes_produccion')
                ->where('id_orden', $request->id_orden)
                ->first();

            if (!$orden) {
                DB::rollBack();
                return redirect()->back()
                    ->withErrors(['orden' => 'La orden seleccionada no existe.'])
                    ->withInput();
            }

            // 🌟 No se pueden registrar salidas/consumos contra una orden Cancelada
            // (ni contra una ya Terminada, que tampoco debería seguir consumiendo insumos)
            if (!in_array($orden->estado_pedido, ['En Espera', 'En Fabricación'])) {
                DB::rollBack();
                return redirect()->back()
                    ->withErrors(['orden' => 'No es posible registrar salidas: la orden #' . $orden->id_orden . ' está en estado "' . $orden->estado_pedido . '".'])
                    ->withInput();
            }

            $material = DB::table('materias_primas')
                ->where('id_material', $request->id_material)
                ->first();

            if (!$material || $material->stock_actual < $request->cantidad_descontada) {
                DB::rollBack();
                return redirect()->back()
                    ->withErrors(['stock' => 'El stock disponible de ' . ($material->nombre_material ?? 'insumo') . ' es insuficiente.'])
                    ->withInput();
            }

            // 1. Descontar existencias
            DB::table('materias_primas')
                ->where('id_material', $request->id_material)
                ->decrement('stock_actual', $request->cantidad_descontada);

            // 2. Registrar movimiento
            DB::table('consumo_insumos_produccion')->insert([
                'id_orden' => $request->id_orden,
                'id_material' => $request->id_material,
                'cantidad_descontada' => $request->cantidad_descontada
            ]);

            // 2.1. Si la orden todavía está "En Espera", al registrar su primera salida
            // pasa automáticamente a "En Fabricación". No afecta órdenes que ya estén
            // en Fabricación, Terminadas o Canceladas (estas últimas dos, además,
            // nunca deberían llegar aquí porque no aparecen en el selector del modal).
            DB::table('ordenes_produccion')
                ->where('id_orden', $request->id_orden)
                ->where('estado_pedido', 'En Espera')
                ->update(['estado_pedido' => 'En Fabricación']);

            // 3. Registrar en bitacora para que los KPIs de hoy/mes cuenten correctamente
            DB::table('bitacora_auditoria')->insert([
                'fecha'            => Carbon::now()->toDateString(),
                'hora'             => Carbon::now()->toTimeString(),
                'id_usuario'       => auth()->id(),
                'tipo_accion'      => 'INSERT',
                'tabla_afectada'   => 'materias_primas',
                'accion_realizada' => 'Se registró salida de ' . $request->cantidad_descontada . ' unidades de ' . $material->nombre_material . ' para la Orden #' . $request->id_orden,
            ]);

            DB::commit();
            return redirect()->route('admin.salidas.index')
                ->with('exito', 'Consumo registrado y stock actualizado con éxito.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withErrors(['error' => 'Error en el procesamiento de la solicitud: ' . $e->getMessage()])
                ->withInput();
        }
    }
}