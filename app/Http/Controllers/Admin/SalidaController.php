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
                  ->orWhere('consumo_insumos_produccion.id_consumo', 'like', "%{$buscar}%")
                  ->orWhere('consumo_insumos_produccion.id_orden', 'like', "%{$buscar}%");
            });
        }

        $salidas = $query->orderBy('consumo_insumos_produccion.id_consumo', 'desc')
            ->paginate(10);

        // Cargar materias primas para el formulario
        $materiasPrimas = DB::table('materias_primas')
            ->select('id_material', 'nombre_material', 'stock_actual', 'unidad_medida')
            ->orderBy('nombre_material', 'asc')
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

        // Indicadores corregidos utilizando la fecha del comprobante digital asociado de manera directa
        $salidasHoy = DB::table('comprobantes_salida')
            ->whereDate('fecha_emision', Carbon::today())
            ->count();

        $salidasEsteMes = DB::table('comprobantes_salida')
            ->whereMonth('fecha_emision', Carbon::now()->month)
            ->whereYear('fecha_emision', Carbon::now()->year)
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
            $material = DB::table('materias_primas')
                ->where('id_material', $request->id_material)
                ->first();

            if (!$material || $material->stock_actual < $request->cantidad_descontada) {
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

            // 3. Generar comprobante si es la primera salida de la orden
            $existeComprobante = DB::table('comprobantes_salida')
                ->where('id_orden', $request->id_orden)
                ->exists();

            if (!$existeComprobante) {
                DB::table('comprobantes_salida')->insert([
                    'id_orden' => $request->id_orden,
                    'numero_comprobante_digital' => 'CS-' . Carbon::now()->year . '-' . str_pad($request->id_orden, 4, '0', STR_PAD_LEFT),
                    'fecha_emision' => Carbon::now()
                ]);
            }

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