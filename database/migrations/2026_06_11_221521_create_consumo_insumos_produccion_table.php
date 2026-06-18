<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('consumo_insumos_produccion', function (Blueprint $table) {
        $table->id('id_consumo');
        $table->foreignId('id_orden')->constrained('ordenes_produccion', 'id_orden')->onUpdate('cascade');
        $table->foreignId('id_material')->constrained('materias_primas', 'id_material')->onUpdate('cascade');
        $table->decimal('cantidad_descontada', 10, 4);
    });
}

    public function down(): void
    {
        Schema::dropIfExists('consumo_insumos_produccion');
    }
};