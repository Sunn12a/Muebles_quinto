<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClienteController extends Controller
{
    /**
     * Muestra el directorio de clientes
     */
public function index(Request $request)
{
    $totalClientes = DB::table('clientes')->count();

    $clientesMes = DB::table('bitacora_auditoria')
        ->where('tabla_afectada', 'clientes')
        ->where('tipo_accion', 'INSERT')
        ->whereMonth('fecha', now()->month)
        ->whereYear('fecha', now()->year)
        ->count();

    $query = DB::table('clientes')->orderBy('id_cliente', 'desc');

    if ($request->filled('search')) {
        $s = $request->get('search');
        $query->where(function($q) use ($s) {
            $q->where('cedula_nit', 'like', "%{$s}%")
              ->orWhere('nombre_completo', 'like', "%{$s}%")
              ->orWhere('telefono', 'like', "%{$s}%")
              ->orWhere('correo_electronico', 'like', "%{$s}%");
        });
    }

    $clientes = $query->paginate(10)->withQueryString();

    return view('admin.clientes', compact('clientes', 'clientesMes', 'totalClientes'));
}
    /**
     * Registra un nuevo cliente
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'cedula_nit' => [
                    'required',
                    'string',
                    'max:15',
                    'regex:/^(?:\d+|\d{4,10}-\d)$/', // Solo números O formato NIT
                    'unique:clientes,cedula_nit' // Validar que no exista en la tabla clientes
                ],
                'nombre_completo' => 'required|string|max:100',
                'telefono' => [
                    'required',
                    'string',
                    'regex:/^\+?\d{7,14}$/'
                ],
                'correo_electronico' => [
                    'nullable',
                    'email',
                    'max:100',
                    'regex:/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/' // Exige dominio completo con extensión (ej: .com, .co)
                ],
            ], [
                // Mensajes de error personalizados en español
                'cedula_nit.required' => 'La cédula o NIT es obligatoria.',
                'cedula_nit.max' => 'La cédula o NIT no puede tener más de 15 caracteres.',
                'cedula_nit.regex' => 'El formato del documento debe ser numérico o un NIT válido (ej: 900123456-1).',
                'cedula_nit.unique' => 'La cédula o NIT ya se encuentra registrada en el sistema.',
                'telefono.regex' => 'El teléfono debe contener únicamente números (entre 7 y 14 dígitos) y puede iniciar opcionalmente con +.',
                'correo_electronico.email' => 'El correo electrónico no tiene un formato válido.',
                'correo_electronico.regex' => 'El correo electrónico debe incluir un dominio completo (ej: contacto@empresa.com).',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Enrutamos el primer mensaje de validación (incluye el de duplicado) por el mismo
            // canal session('error') que usa el resto de módulos, en vez de dejarlo en $errors
            return redirect()->route('admin.clientes')
                             ->withInput()
                             ->with('error', collect($e->errors())->flatten()->first());
        }

        DB::table('clientes')->insert([
            'cedula_nit'      => $request->cedula_nit,
            'nombre_completo' => $request->nombre_completo,
            'telefono'        => $request->telefono,
            'correo_electronico'  => $request->correo_electronico,
        ]);

        return redirect()->route('admin.clientes')->with('exito', '¡Cliente registrado correctamente!');
    }

    /**
     * Actualiza los datos de un cliente existente
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'cedula_nit' => [
                    'required',
                    'string',
                    'max:15',
                    'regex:/^(?:\d+|\d{4,10}-\d)$/',
                    'unique:clientes,cedula_nit,' . $id . ',id_cliente' // Ignorar el ID actual para permitir guardar sin cambiar el NIT
                ],
                'nombre_completo' => 'required|string|max:100',
                'telefono' => [
                    'required',
                    'string',
                    'regex:/^\+?\d{7,14}$/'
                ],
                'correo_electronico' => [
                    'nullable',
                    'email',
                    'max:100',
                    'regex:/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/' // Exige dominio completo con extensión (ej: .com, .co)
                ],
            ], [
                // Mensajes de error personalizados en español
                'cedula_nit.required' => 'La cédula o NIT es obligatoria.',
                'cedula_nit.regex' => 'El formato del documento debe ser numérico o un NIT válido (ej: 900123456-1).',
                'cedula_nit.unique' => 'La cédula o NIT ya pertenece a otro cliente registrado.',
                'telefono.regex' => 'El teléfono debe contener únicamente números (entre 7 y 14 dígitos) y puede iniciar opcionalmente con +.',
                'correo_electronico.email' => 'El correo electrónico no tiene un formato válido.',
                'correo_electronico.regex' => 'El correo electrónico debe incluir un dominio completo (ej: contacto@empresa.com).',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('admin.clientes')
                             ->withInput()
                             ->with('error', collect($e->errors())->flatten()->first());
        }

        DB::table('clientes')->where('id_cliente', $id)->update([
            'cedula_nit'      => $request->cedula_nit,
            'nombre_completo' => $request->nombre_completo,
            'telefono'        => $request->telefono,
            'correo_electronico'  => $request->correo_electronico,
        ]);

        return redirect()->route('admin.clientes')->with('exito', '¡Datos del cliente actualizados con éxito!');
    }
}