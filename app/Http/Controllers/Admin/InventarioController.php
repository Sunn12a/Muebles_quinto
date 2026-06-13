<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class InventarioController extends Controller
{
    public function index(Request $request)
{
    $buscar = $request->input('search');

    $query = DB::table('materias_primas')
        ->join('proveedores', 'materias_primas.id_proveedor', '=', 'proveedores.id_proveedor')
        ->select('materias_primas.*', 'proveedores.nombre_proveedor as proveedor');

    if (!empty($buscar)) {
        $query->where('materias_primas.nombre_material', 'LIKE', "%{$buscar}%");
    }

    $materiales = $query->get();

    // VARIABLES REQUERIDAS POR LOS TARJETONES
    $totalMateriales = DB::table('materias_primas')->count();
    $bajoMinimo = DB::table('materias_primas')->whereRaw('stock_actual <= stock_minimo')->count();
    $stockNormal = DB::table('materias_primas')->whereRaw('stock_actual > stock_minimo')->count();

    return view('admin.inventario.index', compact('materiales', 'totalMateriales', 'stockNormal', 'bajoMinimo', 'buscar'));
}

    public function create() { return "Formulario de creación en desarrollo"; }
    public function store(Request $request) {}
    public function edit($id) { return "Formulario de edición para el ID: " . $id; }
    public function update(Request $request, $id) {}
    
    public function destroy($id)
    {
        DB::table('materias_primas')->where('id_material', $id)->delete();
        return redirect()->route('admin.inventario.index')->with('exito', 'Material eliminado correctamente.');
    }
}