<?php

namespace App\Http\Controllers\Operario; // 🌟 Namespace cambiado para Operario

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OperarioSalidaController extends Controller
{
    /**
     * Muestra la lista de salidas de insumos con paginación para el operario.
     */
    public function index(Request $request)
    {
        // Obtener el historial de consumos paginado a 10 registros
        $query = DB::table('consumo_insumos_produccion')
            ->join('materias_primas', 'consumo_insumos_produccion.id_material', '=', 'materias_primas.id_material')
            ->join('ordenes_produccion', 'consumo_insumos_produccion.id_orden', '=', 'ordenes_produccion.id_orden')
            ->select(
                'consumo_insumos_produccion.id_consumo',
                'consumo_insumos_produccion.cantidad_descontada',
                'consumo_insumos_produccion.id_orden',
                'materias_primas.nombre_material',
                'ordenes_produccion.especificaciones_mueble',
                'ordenes_produccion.estado_pedido'
            );

        if ($request->filled('search')) {
            $buscar = $request->input('search');
            $query->where(function($q) use ($buscar) {
                $q->where('materias_primas.nombre_material', 'like', "%{$buscar}%")
                  ->orWhere('consumo_insumos_produccion.id_orden', 'like', "%{$buscar}%");
            });
        }

        $salidas = $query->orderBy('consumo_insumos_produccion.id_consumo', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Cargar materias primas para el formulario del operario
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
            ->get();

        // Cargar órdenes activas
        $ordenesActivas = DB::table('ordenes_produccion')
            ->whereIn('estado_pedido', ['En Espera', 'En Fabricación'])
            ->select('id_orden', 'especificaciones_mueble')
            ->get();

        // Indicadores KPI por bitácora (cuenta cada salida individual de cualquier usuario)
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

        // 🌟 Retorna la vista correspondiente al módulo de operarios
        return view('operario.salidas', compact(
            'salidas',
            'materiasPrimas',
            'ordenesActivas',
            'salidasHoy',
            'salidasEsteMes'
        ))->with('buscar', $request->input('search'));
    }

    /**
     * Registra el consumo por parte del operario y descuenta el inventario.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_material' => 'required|integer',
            'id_orden' => 'required|integer',
            'cantidad_descontada' => 'required|numeric|min:0.01',
        ], [
            'id_material.required'         => 'Debe seleccionar un material.',
            'id_orden.required'            => 'Debe seleccionar una orden.',
            'cantidad_descontada.required' => 'La cantidad descontada es obligatoria.',
            'cantidad_descontada.min'      => 'La cantidad descontada debe ser mayor a cero.',
        ]);

        DB::beginTransaction();

        try {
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

           // 2. Registrar movimiento en el historial
            DB::table('consumo_insumos_produccion')->insert([
                'id_orden' => $request->id_orden,
                'id_material' => $request->id_material,
                'cantidad_descontada' => $request->cantidad_descontada
            ]);

            // 2.1. Si la orden todavía está "En Espera", al registrar su primera salida
            // pasa automáticamente a "En Fabricación".
            DB::table('ordenes_produccion')
                ->where('id_orden', $request->id_orden)
                ->where('estado_pedido', 'En Espera')
                ->update(['estado_pedido' => 'En Fabricación']);

            // 3. Registrar en bitácora para que los KPIs cuenten correctamente
            DB::table('bitacora_auditoria')->insert([
                'fecha'            => Carbon::now()->toDateString(),
                'hora'             => Carbon::now()->toTimeString(),
                'id_usuario'       => auth()->id(),
                'tipo_accion'      => 'INSERT',
                'tabla_afectada'   => 'materias_primas',
                'accion_realizada' => 'Se registró salida de ' . $request->cantidad_descontada . ' unidades de ' . $material->nombre_material . ' para la Orden #' . $request->id_orden,
            ]);

            DB::commit();
            
            // 🌟 Redirección corregida hacia la ruta del panel de operario
            return redirect()->route('operario.salidas.index')
                ->with('exito', 'Consumo registrado y stock actualizado con éxito.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withErrors(['error' => 'Error en el procesamiento de la solicitud: ' . $e->getMessage()])
                ->withInput();
        }
    }
}