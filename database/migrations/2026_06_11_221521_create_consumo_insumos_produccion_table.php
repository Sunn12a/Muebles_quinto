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
            $table->unsignedBigInteger('id_orden');
            $table->unsignedBigInteger('id_material');
            $table->decimal('cantidad_descontada', 10, 2);

            $table->foreign('id_orden')->references('id_orden')->on('ordenes_produccion')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_material')->references('id_material')->on('materias_primas')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consumo_insumos_produccion');
    }
};