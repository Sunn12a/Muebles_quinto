<?php

namespace App\Http\Controllers\Admin; // <-- Cambiado para incluir \Admin

use App\Http\Controllers\Controller; // <-- Importación necesaria del controlador base
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuditoriaController extends Controller
{
    public function index(Request $request)
{
    $buscar          = $request->input('buscar');
    $tablaFiltro     = $request->input('tabla');
    $tipoAccionFiltro = $request->input('tipo_accion');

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

    if (!empty($buscar)) {
        $query->where('u.nombre_usuario', 'LIKE', "%{$buscar}%");
    }

    if (!empty($tablaFiltro)) {
        $query->where('ba.tabla_afectada', $tablaFiltro);
    }

    if (!empty($tipoAccionFiltro)) {
        $query->where('ba.tipo_accion', $tipoAccionFiltro);
    }

    $registros = $query->orderBy('ba.fecha', 'desc')
                       ->orderBy('ba.hora', 'desc')
                       ->paginate(15)
                       ->withQueryString();

    $hoy         = now()->toDateString();
    $totalHoy    = DB::table('bitacora_auditoria')->where('fecha', $hoy)->count();
    $insertsHoy  = DB::table('bitacora_auditoria')->where('fecha', $hoy)->where('tipo_accion', 'INSERT')->count();
    $updatesHoy  = DB::table('bitacora_auditoria')->where('fecha', $hoy)->where('tipo_accion', 'UPDATE')->count();
    $deletesHoy  = DB::table('bitacora_auditoria')->where('fecha', $hoy)->where('tipo_accion', 'DELETE')->count();

    return view('admin.auditoria', compact(
        'registros',
        'totalHoy', 'insertsHoy', 'updatesHoy', 'deletesHoy',
        'buscar', 'tablaFiltro', 'tipoAccionFiltro'
    ));
}
}