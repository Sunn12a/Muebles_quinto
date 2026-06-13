<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transacciones_abonos', function (Blueprint $table) {
            $table->id('id_transaccion');
            $table->unsignedBigInteger('id_orden');
            $table->decimal('monto_abonado', 12, 2);
            $table->date('fecha_pago');

            $table->foreign('id_orden')->references('id_orden')->on('ordenes_produccion')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transacciones_abonos');
    }
};
