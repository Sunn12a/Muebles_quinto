<?php

namespace App\Http\Controllers\Operario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OperarioOrdenController extends Controller
{
    /**
     * Muestra el listado de órdenes asignadas al operario con paginación
     */
    public function index(Request $request)
    {
        $query = DB::table('ordenes_produccion')
            ->select('id_orden', 'especificaciones_mueble', 'fecha_entrega', 'estado_pedido')
            ->orderBy('id_orden', 'asc');

        // Aplicar filtro por estado si se recibe por query string
        if ($request->filled('estado')) {
            $query->where('estado_pedido', $request->input('estado'));
        } else {
            // Por defecto, mostrar los estados relevantes para operario
            $query->whereIn('estado_pedido', ['En Espera', 'En Fabricación']);
        }

        // Búsqueda libre por ID o por estado (texto parcial)
        if ($request->filled('search')) {
            $buscar = $request->input('search');
            $query->where(function ($q) use ($buscar) {
                $q->where('id_orden', 'like', "%{$buscar}%")
                  ->orWhere('estado_pedido', 'like', "%{$buscar}%");
            });
        }

        $ordenes = $query->paginate(10)->withQueryString();

        $buscar = $request->input('search', '');

        // Los KPIs siguen contando el total general de la base de datos
        $enEspera = DB::table('ordenes_produccion')->where('estado_pedido', 'En Espera')->count();
        $enFabricacion = DB::table('ordenes_produccion')->where('estado_pedido', 'En Fabricación')->count();

        $kpi = [
            'ordenes_a_realizar' => $enEspera + $enFabricacion,
            'espera'             => $enEspera,
            'fabricacion'        => $enFabricacion,
        ];

        return view('operario.ordenes', compact('ordenes', 'kpi', 'buscar'));
    }
}