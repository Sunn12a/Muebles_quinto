<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    // Tabla puente: un material puede tener uno o varios proveedores,
    // y aquí se guarda la unidad_medida propia de esa relación.
    Schema::create('proveedor_materia_prima', function (Blueprint $table) {
        $table->foreignId('id_proveedor')->constrained('proveedores', 'id_proveedor')->onUpdate('cascade');
        $table->foreignId('id_material')->constrained('materias_primas', 'id_material')->onUpdate('cascade');
        $table->string('unidad_medida', 20);

        $table->primary(['id_proveedor', 'id_material']);
    });
}

    public function down(): void
    {
        Schema::dropIfExists('proveedor_materia_prima');
    }
};