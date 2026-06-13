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
            $table->unsignedBigInteger('id_cliente');
            $table->text('especificaciones_mueble');
            $table->date('fecha_limite');
            $table->decimal('valor_total_cotizado', 12, 2);
            $table->enum('estado_pedido', ['En Espera', 'En Fabricación', 'Terminado'])->default('En Espera');

            $table->foreign('id_cliente')->references('id_cliente')->on('clientes')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordenes_produccion');
    }
};