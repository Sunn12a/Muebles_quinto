<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalle_factura_entrada', function (Blueprint $table) {
            $table->id('id_detalle_entrada');
            
            // Declaramos las columnas explícitamente como enteros grandes sin signo
            $table->unsignedBigInteger('id_factura');
            $table->unsignedBigInteger('id_material');
            $table->decimal('cantidad_ingresada', 10, 2);

            // Asignamos las restricciones asegurando la compatibilidad estricta
            $table->foreign('id_factura')
                  ->references('id_factura')
                  ->on('facturas_entrada')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('id_material')
                  ->references('id_material')
                  ->on('materias_primas')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_factura_entrada');
    }
};