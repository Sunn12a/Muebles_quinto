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
        $table->foreignId('id_orden')->constrained('ordenes_produccion', 'id_orden')->onUpdate('cascade');
        $table->decimal('monto_abonado', 15, 4);
        $table->date('fecha_pago');
    });
}

    public function down(): void
    {
        Schema::dropIfExists('transacciones_abonos');
    }
};
