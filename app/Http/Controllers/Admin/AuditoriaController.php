<?php

namespace App\Http\Controllers\Admin; // <-- Cambiado para incluir \Admin

use App\Http\Controllers\Controller; // <-- Importación necesaria del controlador base
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuditoriaController extends Controller
{
    public function index(Request $request)
    {
        // Capturar los parámetros de filtrado desde la URL (Método GET)
        $buscar = $request->input('buscar');
        $tablaFiltro = $request->input('tabla');

        // Construir la consulta base uniendo la bitácora con la tabla de usuarios
        $query = DB::table('bitacora_auditoria as ba')
            ->join('usuarios as u', 'ba.id_usuario', '=', 'u.id_usuario')
            ->select(
                'ba.fecha',
                'ba.hora',
                'u.nombre_usuario',
                'ba.tipo_accion',
                'ba.tabla_afectada',
                'ba.accion_realizada'
            );

        // Aplicar filtro por palabra clave si el usuario escribió en el buscador
        if (!empty($buscar)) {
            $query->where(function($q) use ($buscar) {
                $q->where('u.nombre_usuario', 'LIKE', "%{$buscar}%")
                  ->orWhere('ba.accion_realizada', 'LIKE', "%{$buscar}%");
            });
        }

        // Aplicar filtro por nombre de tabla específica si se seleccionó en el dropdown
        if (!empty($tablaFiltro)) {
            $query->where('ba.tabla_afectada', $tablaFiltro);
        }

        // Ordenar cronológicamente (más recientes primero) y paginar a 15 registros
        $registros = $query->orderBy('ba.fecha', 'desc')
                           ->orderBy('ba.hora', 'desc')
                           ->paginate(15)
                           ->withQueryString(); // Mantiene los filtros activos al cambiar de página

        // Obtener la fecha actual del servidor para las estadísticas del día
        $hoy = now()->toDateString();
        
        // Consultas rápidas para las tarjetas KPI de la parte superior
        $totalHoy = DB::table('bitacora_auditoria')->where('fecha', $hoy)->count();
        $insertsHoy = DB::table('bitacora_auditoria')->where('fecha', $hoy)->where('tipo_accion', 'INSERT')->count();
        $updatesHoy = DB::table('bitacora_auditoria')->where('fecha', $hoy)->where('tipo_accion', 'UPDATE')->count();
        $deletesHoy = DB::table('bitacora_auditoria')->where('fecha', $hoy)->where('tipo_accion', 'DELETE')->count();

        // Retornar la vista enviando las variables correspondientes
        return view('admin.auditoria', compact(
            'registros', 
            'totalHoy', 
            'insertsHoy', 
            'updatesHoy', 
            'deletesHoy',
            'buscar',
            'tablaFiltro'
        ));
    }
}