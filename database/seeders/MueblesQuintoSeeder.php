<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class MueblesQuintoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. DESACTIVAR restricciones de llaves foráneas temporalmente por seguridad
        DB::statement('SET FOREIGN_KEY_CHECKS = 0;');

        // 2. LIMPIEZA PROFUNDA: Vaciar tablas en el orden correcto para reiniciar autoincrementos desde 1
        DB::table('bitacora_auditoria')->truncate();
        DB::table('comprobantes_salida')->truncate();
        DB::table('transacciones_abonos')->truncate();
        DB::table('consumo_insumos_produccion')->truncate();
        DB::table('ordenes_produccion')->truncate();
        DB::table('detalle_factura_entrada')->truncate();
        DB::table('facturas_entrada')->truncate();
        DB::table('mantenimientos_preventivos')->truncate();
        DB::table('herramientas_maquinaria')->truncate();
        DB::table('materias_primas')->truncate();
        DB::table('proveedores')->truncate();
        DB::table('clientes')->truncate();
        DB::table('usuarios')->truncate();

        // =====================================================================
        // I. INSERCIÓN DE DATOS ORIGINALES
        // =====================================================================

        // 1. USUARIOS (Administradores y Operarios)
        $adminId = DB::table('usuarios')->insertGetId([
            'nombre_usuario' => 'admin_central',
            'contrasena' => Hash::make('Admin2026*'),
            'rol' => 'Administrador',
            'intentos_fallidos' => 0,
        ]);

        $operarioId = DB::table('usuarios')->insertGetId([
            'nombre_usuario' => 'juan_carpintero',
            'contrasena' => Hash::make('Operario2026*'),
            'rol' => 'Operario',
            'intentos_fallidos' => 0,
        ]);

        // 2. CLIENTES
        $clienteId1 = DB::table('clientes')->insertGetId([
            'cedula_nit' => '1094001002',
            'nombre_completo' => 'Carlos Mendoza',
            'telefono' => '3157654321',
            'correo_electronico' => 'carlos.mendoza@email.com',
        ]);

        $clienteId2 = DB::table('clientes')->insertGetId([
            'cedula_nit' => '900543210-1',
            'nombre_completo' => 'Inmobiliaria del Norte S.A.S.',
            'telefono' => '6075712345',
            'correo_electronico' => 'compras@inmobnorte.com',
        ]);

        // 3. PROVEEDORES
        $proveedorMaderasId = DB::table('proveedores')->insertGetId([
            'nombre_proveedor' => 'Maderas del Oriente Colombiano',
            'nit_rut' => '800123456-7',
            'telefono' => '3209876543',
            'correo' => 'ventas@maderasoriente.com',
            'direccion' => 'Calle 10 #4-20 Barrio Centro'
        ]);

        $proveedorHerramientasId = DB::table('proveedores')->insertGetId([
            'nombre_proveedor' => 'Ferretería Industrial El Tornillo',
            'nit_rut' => '900654321-0',
            'telefono' => '3114567890',
            'correo' => 'contacto@eltornilloind.com',
            'direccion' => 'Avenida 5 #12-34 Zona Industrial'
        ]);

        // 4. MATERIAS PRIMAS
        $materialMaderaId = DB::table('materias_primas')->insertGetId([
            'nombre_material' => 'Tablero Melamina Roble 18mm',
            'unidad_medida' => 'Unidad',
            'stock_actual' => 45.00,
            'stock_minimo' => 10.00,
            'id_proveedor' => $proveedorMaderasId,
        ]);

        $materialTornillosId = DB::table('materias_primas')->insertGetId([
            'nombre_material' => 'Tornillo Ensamble 6x2 Pulgadas',
            'unidad_medida' => 'Caja x100',
            'stock_actual' => 15.00,
            'stock_minimo' => 3.00,
            'id_proveedor' => $proveedorHerramientasId,
        ]);

        // 5. HERRAMIENTAS Y MAQUINARIA
        $equipoSierraId = DB::table('herramientas_maquinaria')->insertGetId([
            'codigo_interno' => 'MAQ-SIRC-01',
            'nombre' => 'Sierra Circular Escuadradora',
            'marca' => 'Makita',
            'categoria' => 'Maquinaria',
            'fecha_adquisicion' => '2025-01-15',
            'estado_operativo' => 'Disponible',
            'id_proveedor' => $proveedorHerramientasId,
        ]);

        $equipoTaladroId = DB::table('herramientas_maquinaria')->insertGetId([
            'codigo_interno' => 'HERR-TAL-03',
            'nombre' => 'Taladro Percutor Inalámbrico 20V',
            'marca' => 'DeWalt',
            'categoria' => 'Herramienta',
            'fecha_adquisicion' => '2025-06-20',
            'estado_operativo' => 'Disponible',
            'id_proveedor' => $proveedorHerramientasId,
        ]);

        // 6. MANTENIMIENTOS PREVENTIVOS (Corregido y Limpio sin duplicados)
        DB::table('mantenimientos_preventivos')->insert([
            'id_equipo' => $equipoSierraId,
            'fecha_programada' => Carbon::now()->addDays(15)->toDateString(),
            'notas_tecnicas' => 'Calibración de disco de corte y limpieza general de guías mecánicas.',
            'Fecha_finalizacion' => null,
            'costo' => 120000.00,
        ]);

        // 7. FACTURAS DE ENTRADA (Abastecimiento de inventario)
        $facturaEntradaId = DB::table('facturas_entrada')->insertGetId([
            'numero_documento' => 'FAC-ENT-9854',
            'fecha_ingreso' => Carbon::now()->subDays(5)->toDateString(),
            'id_administrador' => $adminId,
        ]);

        // 8. DETALLE DE FACTURA DE ENTRADA
        DB::table('detalle_factura_entrada')->insert([
            'id_factura' => $facturaEntradaId,
            'id_material' => $materialMaderaId,
            'cantidad_ingresada' => 20.00,
        ]);

        // 9. ÓRDENES DE PRODUCCIÓN
        $ordenId1 = DB::table('ordenes_produccion')->insertGetId([
            'id_cliente' => $clienteId1,
            'especificaciones_mueble' => 'Escritorio para oficina en L con pasacables. Color industrial/madera oscura.',
            'fecha_limite' => Carbon::now()->addDays(10)->toDateString(),
            'valor_total_cotizado' => 1250000.00,
            'estado_pedido' => 'En Fabricación',
        ]);

        $ordenId2 = DB::table('ordenes_produccion')->insertGetId([
            'id_cliente' => $clienteId2,
            'especificaciones_mueble' => 'Juego de 5 archivadores modulares de melamina con cerradura integrada.',
            'fecha_limite' => Carbon::now()->addDays(20)->toDateString(),
            'valor_total_cotizado' => 3800000.00,
            'estado_pedido' => 'En Espera',
        ]);

        // 10. CONSUMO DE INSUMOS DE PRODUCCIÓN
        $consumoInsumos = DB::table('consumo_insumos_produccion')->insert([
            'id_orden' => $ordenId1,
            'id_material' => $materialMaderaId,
            'cantidad_descontada' => 3.00,
        ]);

        // 11. TRANSACCIONES / ABONOS
        DB::table('transacciones_abonos')->insert([
            'id_orden' => $ordenId1,
            'monto_abonado' => 600000.00,
            'fecha_pago' => Carbon::now()->subDays(2)->toDateString(),
        ]);

        // 12. COMPROBANTES DE SALIDA (Para órdenes terminadas)
        $ordenTerminadaId = DB::table('ordenes_produccion')->insertGetId([
            'id_cliente' => $clienteId1,
            'especificaciones_mueble' => 'Mesa de centro rústica restaurada.',
            'fecha_limite' => Carbon::now()->subDays(3)->toDateString(),
            'valor_total_cotizado' => 450000.00,
            'estado_pedido' => 'Terminado',
        ]);

        DB::table('comprobantes_salida')->insert([
            'id_orden' => $ordenTerminadaId,
            'numero_comprobante_digital' => 'COMP-SAL-2026-0001',
            'fecha_emision' => Carbon::now()->subDays(1)->toDateTimeString(),
        ]);

        // 13. BITÁCORA DE AUDITORÍA
        DB::table('bitacora_auditoria')->insert([
            'fecha' => Carbon::now()->toDateString(),
            'hora' => Carbon::now()->toTimeString(),
            'id_usuario' => $adminId,
            'tipo_accion' => 'INSERT',
            'tabla_afectada' => 'ordenes_produccion',
            'accion_realizada' => 'El administrador registró una nueva orden de producción para el cliente corporativo.',
        ]);

        // 3. REACTIVAR las restricciones de llaves foráneas para devolver el comportamiento normal de MySQL
        DB::statement('SET FOREIGN_KEY_CHECKS = 1;');
    }
}