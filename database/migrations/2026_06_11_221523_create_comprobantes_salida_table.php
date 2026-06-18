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
        $table->foreignId('id_orden')->unique()->constrained('ordenes_produccion', 'id_orden')->onUpdate('cascade');
        $table->string('numero_comprobante_digital', 50)->unique();
        $table->dateTime('fecha_emision');
    });
}

    public function down(): void
    {
        Schema::dropIfExists('comprobantes_salida');
    }
};