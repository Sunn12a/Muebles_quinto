<?php

namespace App\Http\Controllers\Admin; 

use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class EntradaController extends Controller
{
    public function index(Request $request)
    {
        $hoy = Carbon::today()->toDateString();
        $inicioMes = Carbon::now()->startOfMonth()->toDateString();
        $finMes = Carbon::now()->endOfMonth()->toDateString();

        $entradasHoy = DB::table('facturas_entrada')
            ->whereDate('fecha_ingreso', $hoy)
            ->count();

        $entradasMes = DB::table('facturas_entrada')
            ->whereBetween('fecha_ingreso', [$inicioMes, $finMes])
            ->count();

        $materialesFiltro = DB::table('materias_primas')
            ->select('id_material', 'nombre_material')
            ->orderBy('nombre_material', 'asc')
            ->get();

        // Consulta base para construir el listado del historial
        $query = DB::table('detalle_factura_entrada')
            ->join('facturas_entrada', 'detalle_factura_entrada.id_factura', '=', 'facturas_entrada.id_factura')
            ->join('materias_primas', 'detalle_factura_entrada.id_material', '=', 'materias_primas.id_material')
            ->select(
                'facturas_entrada.id_factura',
                'detalle_factura_entrada.id_material',
                'facturas_entrada.codigo_factura as numero_documento', // 🌟 ALIAS CORREGIDO AQUÍ
                'facturas_entrada.fecha_ingreso',
                'materias_primas.nombre_material',
                'detalle_factura_entrada.cantidad_ingresada',
                'detalle_factura_entrada.precio_unitario', 
                'detalle_factura_entrada.subtotal'         
            );

        if ($request->filled('id_material')) {
            $query->where('detalle_factura_entrada.id_material', $request->input('id_material'));
        }

        // Búsqueda libre (por nombre de material o número de documento)
        $buscar = $request->input('search');
        if ($request->filled('search')) {
            $query->where(function($q) use ($buscar) {
                $q->where('materias_primas.nombre_material', 'like', "%{$buscar}%")
                  ->orWhere('facturas_entrada.codigo_factura', 'like', "%{$buscar}%");
            });
        }

        $entradas = $query->orderBy('facturas_entrada.fecha_ingreso', 'desc')
            ->orderBy('facturas_entrada.id_factura', 'desc')
            ->paginate(10)
            ->withQueryString();

        $materiasPrimas = DB::table('materias_primas')
            ->select('id_material', 'nombre_material')
            ->orderBy('nombre_material', 'asc')
            ->get();

        return view('admin.entradas', compact('entradas', 'materiasPrimas', 'entradasHoy', 'entradasMes', 'materialesFiltro', 'buscar'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'numero_documento' => 'required|string|max:50',
                'fecha_ingreso'      => 'required|date|before_or_equal:today',
                'id_material'        => 'required|integer',
                'cantidad_ingresada' => 'required|numeric|min:0.01',
                'precio_unitario'    => 'required|numeric|min:0',
                'subtotal'           => 'required|numeric|min:0.01',
            ]);
        } catch (ValidationException $e) {
            $errores = $e->errors();
            return redirect()->back()->with('error', 'Revisa los datos del formulario.');
        }

        try {
            DB::transaction(function () use ($request) {
                // 🌟 El subtotal ahora lo ingresa el usuario manualmente,
                //    ya no se calcula automáticamente (cantidad * precio).
                $subtotal = $request->subtotal;

                // Si ya existe una factura con este código, reutilizamos su id_factura
                // (así varios materiales del mismo proveedor quedan agrupados bajo
                // una sola fila maestra, en vez de crear una factura nueva por cada material).
                $facturaExistente = DB::table('facturas_entrada')
                    ->where('codigo_factura', $request->numero_documento)
                    ->first();

                if ($facturaExistente) {
                    $idFactura = $facturaExistente->id_factura;
                } else {
                    $idFactura = DB::table('facturas_entrada')->insertGetId([
                        'id_administrador' => Auth::id() ?? 1,
                        'codigo_factura'   => $request->numero_documento,
                        'fecha_ingreso'    => $request->fecha_ingreso,
                    ]);
                }

                DB::table('detalle_factura_entrada')->insert([
                    'id_factura'         => $idFactura,
                    'id_material'        => $request->id_material,
                    'cantidad_ingresada' => $request->cantidad_ingresada,
                    'precio_unitario'    => $request->precio_unitario,
                    'subtotal'           => $subtotal,
                ]);

                DB::table('materias_primas')
                    ->where('id_material', $request->id_material)
                    ->increment('stock_actual', $request->cantidad_ingresada);
            });

            return redirect()->back()->with('exito', '¡Factura de entrada registrada y stock actualizado con éxito!');

        } catch (\Exception $e) {
            logger("Error al registrar entrada: " . $e->getMessage());
            return redirect()->back()->with('error', 'No se pudo registrar la entrada. Intenta nuevamente.');
        }
    }
    
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'numero_documento' => 'required|string|max:50',
                'fecha_ingreso'      => 'required|date|before_or_equal:today',
                'id_material'        => 'required|integer',
                'cantidad_ingresada' => 'required|numeric|min:0.01',
                'precio_unitario'    => 'required|numeric|min:0',
                'subtotal'           => 'required|numeric|min:0.01',
            ]);
        } catch (ValidationException $e) {
            $errores = $e->errors();
            return redirect()->back()->with('error', 'Revisa los datos del formulario.');
        }

        try {
            DB::transaction(function () use ($request, $id) {
                // 🌟 El subtotal ahora lo ingresa el usuario manualmente,
                //    ya no se calcula automáticamente (cantidad * precio).
                $subtotal = $request->subtotal;

                // 1. Obtener la entrada de inventario antigua antes de alterarla
                $detalleAntiguo = DB::table('detalle_factura_entrada')
                    ->where('id_factura', $id)
                    ->first();

                if ($detalleAntiguo) {
                    DB::table('materias_primas')
                        ->where('id_material', $detalleAntiguo->id_material)
                        ->decrement('stock_actual', $detalleAntiguo->cantidad_ingresada);
                }

                // 2. Actualizamos la Factura Maestra con la columna correcta
                DB::table('facturas_entrada')
                    ->where('id_factura', $id)
                    ->update([
                        'codigo_factura' => $request->numero_documento, // 🌟 CORRECCIÓN AQUÍ
                        'fecha_ingreso'  => $request->fecha_ingreso,
                    ]);

                // 3. Actualizamos el Detalle
                DB::table('detalle_factura_entrada')
                    ->where('id_factura', $id)
                    ->update([
                        'id_material'        => $request->id_material,
                        'cantidad_ingresada' => $request->cantidad_ingresada,
                        'precio_unitario'    => $request->precio_unitario,
                        'subtotal'           => $subtotal,
                    ]);

                // 4. Incrementamos el stock en el material modificado
                DB::table('materias_primas')
                    ->where('id_material', $request->id_material)
                    ->increment('stock_actual', $request->cantidad_ingresada);
            });

            return redirect()->back()->with('exito', '¡Entrada actualizada correctamente y stock recalculado!');

        } catch (\Exception $e) {
            logger("Error al editar entrada: " . $e->getMessage());
            return redirect()->back()->with('error', 'No se pudo actualizar el registro de inventario. Intenta nuevamente.');
        }
    }
}