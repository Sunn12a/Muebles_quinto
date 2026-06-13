<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materias_primas', function (Blueprint $table) {
            $table->id('id_material'); // Esto genera un BIGINT UNSIGNED AUTO_INCREMENT
            $table->string('nombre_material', 100)->unique();
            $table->string('unidad_medida', 20); 
            $table->decimal('stock_actual', 10, 2)->default(0.00);
            $table->decimal('stock_minimo', 10, 2)->default(0.00);
            $table->unsignedBigInteger('id_proveedor');

            $table->foreign('id_proveedor')->references('id_proveedor')->on('proveedores')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materias_primas');
    }
};