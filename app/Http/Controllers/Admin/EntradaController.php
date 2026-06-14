<?php

namespace App\Http\Controllers\Admin; 

use App\Http\Controllers\Controller; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EntradaController extends Controller
{
    public function index()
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

        // Agregamos las IDs a la selección para que JavaScript pueda usarlas al editar
        $entradas = DB::table('detalle_factura_entrada')
            ->join('facturas_entrada', 'detalle_factura_entrada.id_factura', '=', 'facturas_entrada.id_factura')
            ->join('materias_primas', 'detalle_factura_entrada.id_material', '=', 'materias_primas.id_material')
            ->select(
                'facturas_entrada.id_factura',
                'detalle_factura_entrada.id_material',
                'facturas_entrada.numero_documento',
                'facturas_entrada.fecha_ingreso',
                'materias_primas.nombre_material',
                'detalle_factura_entrada.cantidad_ingresada'
            )
            ->orderBy('facturas_entrada.fecha_ingreso', 'desc')
            ->orderBy('facturas_entrada.id_factura', 'desc')
            ->get();

        $materiasPrimas = DB::table('materias_primas')
            ->select('id_material', 'nombre_material')
            ->orderBy('nombre_material', 'asc')
            ->get();

        return view('admin.entradas', compact('entradasHoy', 'entradasMes', 'entradas', 'materiasPrimas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero_documento'   => 'required|string|max:50',
            'fecha_ingreso'      => 'required|date',
            'id_material'        => 'required|integer',
            'cantidad_ingresada' => 'required|numeric|min:0.01',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $idAdmin = Auth::id() ?? 1;

                $idFactura = DB::table('facturas_entrada')->insertGetId([
                    'numero_documento' => $request->numero_documento,
                    'fecha_ingreso'    => $request->fecha_ingreso,
                    'id_administrador' => $idAdmin,
                ]);

                DB::table('detalle_factura_entrada')->insert([
                    'id_factura'         => $idFactura,
                    'id_material'        => $request->id_material,
                    'cantidad_ingresada' => $request->cantidad_ingresada,
                ]);

                DB::table('materias_primas')
                    ->where('id_material', $request->id_material)
                    ->increment('stock_actual', $request->cantidad_ingresada);
            });

            return redirect()->back()->with('exito', '¡Factura de entrada registrada y stock actualizado con éxito!');

        } catch (\Exception $e) {
            logger("Error al registrar entrada: " . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'No se pudo procesar el ingreso de inventario.']);
        }
    }

    // 🌟 NUEVO MÉTODO: Procesa la edición recalculando los stocks de forma segura
    public function update(Request $request, $id)
    {
        $request->validate([
            'numero_documento'   => 'required|string|max:50',
            'fecha_ingreso'      => 'required|date',
            'id_material'        => 'required|integer',
            'cantidad_ingresada' => 'required|numeric|min:0.01',
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                
                // 1. Obtener la entrada de inventario antigua antes de alterarla
                $detalleAntiguo = DB::table('detalle_factura_entrada')
                    ->where('id_factura', $id)
                    ->first();

                if ($detalleAntiguo) {
                    // Revertimos completamente el stock sumado anteriormente
                    DB::table('materias_primas')
                        ->where('id_material', $detalleAntiguo->id_material)
                        ->decrement('stock_actual', $detalleAntiguo->cantidad_ingresada);
                }

                // 2. Actualizamos la Factura Maestra
                DB::table('facturas_entrada')
                    ->where('id_factura', $id)
                    ->update([
                        'numero_documento' => $request->numero_documento,
                        'fecha_ingreso'    => $request->fecha_ingreso,
                    ]);

                // 3. Actualizamos el Detalle del material y cantidad nueva
                DB::table('detalle_factura_entrada')
                    ->where('id_factura', $id)
                    ->update([
                        'id_material'        => $request->id_material,
                        'cantidad_ingresada' => $request->cantidad_ingresada,
                    ]);

                // 4. Incrementamos el stock en el nuevo o actual material modificado
                DB::table('materias_primas')
                    ->where('id_material', $request->id_material)
                    ->increment('stock_actual', $request->cantidad_ingresada);
            });

            return redirect()->back()->with('exito', '¡Entrada actualizada correctamente y stock recalculado!');

        } catch (\Exception $e) {
            logger("Error al editar entrada: " . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'No se pudo actualizar el registro de inventario.']);
        }
    }
}