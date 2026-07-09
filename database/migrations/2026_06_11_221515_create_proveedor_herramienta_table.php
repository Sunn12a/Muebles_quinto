<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    // Tabla puente: un equipo puede tener uno o varios proveedores,
    // y aquí se guarda la fecha_adquisicion propia de esa relación.
    Schema::create('proveedor_herramienta', function (Blueprint $table) {
        $table->foreignId('id_proveedor')->constrained('proveedores', 'id_proveedor')->onUpdate('cascade');
        $table->foreignId('id_equipo')->constrained('herramientas_maquinaria', 'id_equipo')->onUpdate('cascade');
        $table->date('fecha_adquisicion')->nullable();

        $table->primary(['id_proveedor', 'id_equipo']);
    });
}

    public function down(): void
    {
        Schema::dropIfExists('proveedor_herramienta');
    }
};