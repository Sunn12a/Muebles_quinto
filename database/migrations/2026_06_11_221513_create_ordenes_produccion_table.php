<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('ordenes_produccion', function (Blueprint $table) {
        $table->id('id_orden');
        $table->foreignId('id_cliente')->constrained('clientes', 'id_cliente')->onUpdate('cascade');
        $table->text('especificaciones_mueble');
        $table->date('fecha_entrega');
        $table->decimal('valor_total_cotizado', 15, 4);
        $table->enum('estado_pedido', ['En Espera', 'En Fabricación', 'Terminado', 'Cancelado'])->default('En Espera');
        $table->dateTime('fecha_cancelacion')->nullable();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('ordenes_produccion');
    }
};