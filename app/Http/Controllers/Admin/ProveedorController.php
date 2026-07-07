<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProveedorController extends Controller
{
    /**
     * Muestra el listado de proveedores (Vista directa admin/proveedores.blade.php)
     */
/**
     * Muestra el listado de proveedores con paginación y estadísticas.
     */
    public function index(Request $request)
    {
        $buscar = $request->input('search');

        $query = DB::table('proveedores');

        if (!empty($buscar)) {
            $query->where(function($q) use ($buscar) {
                $q->where('nombre_proveedor', 'LIKE', "%{$buscar}%")
                  ->orWhere('nit_cc', 'LIKE', "%{$buscar}%");

                // 🌟 Permite buscar por estado escribiendo "activo" o "inactivo"
                //    directamente en la misma barra de búsqueda (coincidencia por
                //    prefijo, para que "activo" no traiga también los "Inactivo").
                $buscarLimpio = trim($buscar);
                if (stripos('activo', $buscarLimpio) === 0) {
                    $q->orWhere('estado', 'Activo');
                }
                if (stripos('inactivo', $buscarLimpio) === 0) {
                    $q->orWhere('estado', 'Inactivo');
                }
            });
        }

        // 🌟 Ordenamos por los más recientes primero (id_proveedor descendente,
        // ya que la tabla no cuenta con columna de fecha de creación)
        $query->orderByDesc('id_proveedor');

        // 🌟 CAMBIO: Reemplazamos ->get() por paginación de 10 registros
        $proveedores = $query->paginate(10)->withQueryString();

        // ESTADÍSTICAS EN BASE A TUS LLAVES FORÁNEAS
        // (id_proveedor ya no vive en materias_primas/herramientas_maquinaria,
        // ahora se consulta a través de las tablas puente)
        $totalProveedores = DB::table('proveedores')->count();
        $proveedoresMateriales = DB::table('proveedor_materia_prima')->distinct()->count('id_proveedor');
        $proveedoresMaquinaria = DB::table('proveedor_herramienta')->distinct()->count('id_proveedor');

        return view('admin.proveedores', compact(
            'proveedores', 'buscar', 'totalProveedores', 'proveedoresMateriales', 'proveedoresMaquinaria'
        ));
    }

    /**
     * Registrar proveedor
     */
    /**
     * Registrar proveedor
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nombre_proveedor' => 'required|string|max:100',
                // 🌟 Aplicando tu regex para el NIT + validación de duplicado
                'nit_cc'           => [
                    'required', 'max:15', 'regex:/^\d{4,10}-\d{1}$/',
                    Rule::unique('proveedores', 'nit_cc'),
                ],
                // 🌟 Aplicando tu regex para el Teléfono
                'telefono'         => ['required', 'max:15', 'regex:/^\+?\d{7,14}$/'],
                // 🌟 Validación de duplicado en correo (los NULL se ignoran automáticamente)
                'correo'           => [
                    'nullable', 'email', 'max:100',
                    'regex:/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/', // Exige dominio completo con extensión (ej: .com, .co)
                    Rule::unique('proveedores', 'correo'),
                ],
                'direccion'        => 'nullable|string|max:255',
                // 🌟 No se pide "estado" al registrar: todo proveedor nuevo entra como Activo por defecto
            ], [
                // Mensajes personalizados opcionales para que el usuario entienda el error
                'nit_cc.regex'     => 'El formato del NIT debe ser válido (Ej: 1234-5 o 1234567890-1).',
                'telefono.regex'   => 'El teléfono solo debe contener números y opcionalmente el símbolo + (Ej: +573124567890 o 3124567).',
                'correo.email'     => 'El correo electrónico no tiene un formato válido.',
                'correo.regex'     => 'El correo electrónico debe incluir un dominio completo (ej: proveedor@empresa.com).',
            ]);
        } catch (ValidationException $e) {
            $errores = $e->errors();
            // Priorizamos avisar cuál campo está duplicado, ya que cada uno es un dato único real
            if (isset($errores['nit_cc']) && str_contains($errores['nit_cc'][0], 'taken')) {
                return redirect()->route('admin.proveedores')->with('error', 'Ya existe un proveedor registrado con ese NIT/CC.');
            }
            if (isset($errores['correo']) && str_contains($errores['correo'][0], 'taken')) {
                return redirect()->route('admin.proveedores')->with('error', 'Ya existe un proveedor registrado con ese correo.');
            }
            // Cualquier otra falla de validación (formato, campos vacíos, etc.)
            return redirect()->route('admin.proveedores')->with('error', 'Revisa los datos del formulario: verifica el formato del NIT, el teléfono y el correo.');
        }

        DB::table('proveedores')->insert([
            'nombre_proveedor' => $request->input('nombre_proveedor'),
            'nit_cc'          => $request->input('nit_cc'),
            'telefono'         => $request->input('telefono'),
            'correo'           => $request->input('correo'),
            'direccion'        => $request->input('direccion'),
            'estado'           => 'Activo', // 🌟 Estado por defecto al crear
        ]);

        return redirect()->route('admin.proveedores')->with('exito', 'Proveedor registrado correctamente.');
    }

    /**
     * Actualizar proveedor
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'nombre_proveedor' => 'required|string|max:100',
                // 🌟 Aplicando tu regex para el NIT + validación de duplicado (ignorando el propio registro)
                'nit_cc'           => [
                    'required', 'max:15', 'regex:/^\d{4,10}-\d{1}$/',
                    Rule::unique('proveedores', 'nit_cc')->ignore($id, 'id_proveedor'),
                ],
                // 🌟 Aplicando tu regex para el Teléfono
                'telefono'         => ['required', 'max:15', 'regex:/^\+?\d{7,14}$/'],
                // 🌟 Validación de duplicado en correo (ignorando el propio registro)
                'correo'           => [
                    'nullable', 'email', 'max:100',
                    'regex:/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/', // Exige dominio completo con extensión (ej: .com, .co)
                    Rule::unique('proveedores', 'correo')->ignore($id, 'id_proveedor'),
                ],
                'direccion'        => 'nullable|string|max:255',
                'estado'           => 'required|in:Activo,Inactivo',
            ], [
                'nit_cc.regex'     => 'El formato del NIT debe ser válido (Ej: 1234-5 o 1234567890-1).',
                'telefono.regex'   => 'El teléfono solo debe contener números y opcionalmente el símbolo +.',
                'correo.email'     => 'El correo electrónico no tiene un formato válido.',
                'correo.regex'     => 'El correo electrónico debe incluir un dominio completo (ej: proveedor@empresa.com).',
                'estado.required'  => 'Debe seleccionar un estado para el proveedor.',
                'estado.in'        => 'El estado seleccionado no es válido.',
            ]);
        } catch (ValidationException $e) {
            $errores = $e->errors();
            if (isset($errores['nit_cc']) && str_contains($errores['nit_cc'][0], 'taken')) {
                return redirect()->route('admin.proveedores')->with('error', 'Ya existe un proveedor registrado con ese NIT/CC.');
            }
            if (isset($errores['correo']) && str_contains($errores['correo'][0], 'taken')) {
                return redirect()->route('admin.proveedores')->with('error', 'Ya existe un proveedor registrado con ese correo.');
            }
            return redirect()->route('admin.proveedores')->with('error', 'Revisa los datos del formulario: verifica el formato del NIT, el teléfono, el correo y el estado.');
        }

        DB::table('proveedores')
            ->where('id_proveedor', $id)
            ->update([
                'nombre_proveedor' => $request->input('nombre_proveedor'),
                'nit_cc'          => $request->input('nit_cc'),
                'telefono'         => $request->input('telefono'),
                'correo'           => $request->input('correo'),
                'direccion'        => $request->input('direccion'),
                'estado'           => $request->input('estado'),
            ]);

        return redirect()->route('admin.proveedores')->with('exito', 'Información del proveedor actualizada con éxito.');
    }

    
    
}