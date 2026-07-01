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
        // I. INSERCIÓN DE DATOS REQUERIDOS
        // =====================================================================

        // Solo se mantiene el usuario Administrador Central
        DB::table('usuarios')->insert([
            'nombre_usuario' => 'Sebastian Bareño',
            'contrasena' => Hash::make('Admin2026*'),
            'rol' => 'Administrador',
            'correo_electronico' => 'tianbareno@gmail.com',
            'estado' => 'Activo',
        ]);

        DB::table('usuarios')->insert([
            'nombre_usuario' => 'Martin Lopez',
            'contrasena' => Hash::make('Operario2026*'),
            'rol' => 'Operario',
            'correo_electronico' => 'martinlopez@gmail.com',
            'estado' => 'Activo',
        ]);

        // 3. REACTIVAR las restricciones de llaves foráneas para devolver el comportamiento normal de MySQL
        DB::statement('SET FOREIGN_KEY_CHECKS = 1;');
    }
}