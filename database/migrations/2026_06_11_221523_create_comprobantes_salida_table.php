<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comprobantes_salida', function (Blueprint $table) {
            $table->id('id_comprobante');
            $table->unsignedBigInteger('id_orden')->unique();
            $table->string('numero_comprobante_digital', 50)->unique();
            $table->datetime('fecha_emision');

            $table->foreign('id_orden')->references('id_orden')->on('ordenes_produccion')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comprobantes_salida');
    }
};