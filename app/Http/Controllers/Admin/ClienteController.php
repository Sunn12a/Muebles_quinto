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
    public function index()
{
    // 1. Obtener todos los clientes para el directorio principal
    $clientes = DB::table('clientes')->get();

    // 2. Contar las inserciones de clientes en la bitácora para el mes actual
    $clientesMes = DB::table('bitacora_auditoria')
        ->where('tabla_afectada', 'clientes')
        ->where('tipo_accion', 'INSERT')
        ->whereMonth('fecha', now()->month)
        ->whereYear('fecha', now()->year)
        ->count(); // Cuenta cuántos registros cumplen las condiciones

    return view('admin.clientes', compact('clientes', 'clientesMes'));
}

    /**
     * Registra un nuevo cliente
     */
    /**
     * Registra un nuevo cliente
     */
    public function store(Request $request)
    {
        $request->validate([
            'cedula_nit' => [
                'required',
                'string',
                'max:20',
                'regex:/^(?:\d+|\d{4,10}-\d)$/', // Solo números O formato NIT
                'unique:clientes,cedula_nit' // Validar que no exista en la tabla clientes
            ],
            'nombre_completo' => 'required|string|max:100',
            'telefono' => [
                'required',
                'string',
                'regex:/^\+?\d{7,14}$/'
            ],
            'correo_electronico' => 'required|email|max:100',
        ], [
            // Mensajes de error personalizados en español
            'cedula_nit.required' => 'La cédula o NIT es obligatoria.',
            'cedula_nit.regex' => 'El formato del documento debe ser numérico o un NIT válido (ej: 900123456-1).',
            'cedula_nit.unique' => 'La cédula o NIT ya se encuentra registrada en el sistema.',
            'telefono.regex' => 'El teléfono debe contener únicamente números (entre 7 y 14 dígitos) y puede iniciar opcionalmente con +.',
        ]);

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
        $request->validate([
            'cedula_nit' => [
                'required',
                'string',
                'max:20',
                'regex:/^(?:\d+|\d{4,10}-\d)$/',
                'unique:clientes,cedula_nit,' . $id . ',id_cliente' // Ignorar el ID actual para permitir guardar sin cambiar el NIT
            ],
            'nombre_completo' => 'required|string|max:100',
            'telefono' => [
                'required',
                'string',
                'regex:/^\+?\d{7,14}$/'
            ],
            'correo_electronico' => 'required|email|max:100',
        ], [
            // Mensajes de error personalizados en español
            'cedula_nit.required' => 'La cédula o NIT es obligatoria.',
            'cedula_nit.regex' => 'El formato del documento debe ser numérico o un NIT válido (ej: 900123456-1).',
            'cedula_nit.unique' => 'La cédula o NIT ya pertenece a otro cliente registrado.',
            'telefono.regex' => 'El teléfono debe contener únicamente números (entre 7 y 14 dígitos) y puede iniciar opcionalmente con +.',
        ]);

        DB::table('clientes')->where('id_cliente', $id)->update([
            'cedula_nit'      => $request->cedula_nit,
            'nombre_completo' => $request->nombre_completo,
            'telefono'        => $request->telefono,
            'correo_electronico'  => $request->correo_electronico,
        ]);

        return redirect()->route('admin.clientes')->with('exito', '¡Datos del cliente actualizados con éxito!');
    

        DB::table('clientes')->where('id_cliente', $id)->update([
            'cedula_nit'      => $request->cedula_nit,
            'nombre_completo' => $request->nombre_completo,
            'telefono'        => $request->telefono,
            'correo_electronico'  => $request->correo_electronico,
        ]);

        return redirect()->route('admin.clientes')->with('exito', '¡Datos del cliente actualizados con éxito!');
    }
}