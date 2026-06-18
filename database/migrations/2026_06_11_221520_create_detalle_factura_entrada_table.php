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
        $table->foreignId('id_factura')->constrained('facturas_entrada', 'id_factura')->onUpdate('cascade');
        $table->foreignId('id_material')->constrained('materias_primas', 'id_material')->onUpdate('cascade');
        $table->decimal('cantidad_ingresada', 10, 2);
        
        // Nuevos campos agregados
        $table->decimal('precio_unitario', 15, 4);
        $table->decimal('subtotal', 15, 4); 
    });
}
    public function down(): void
    {
        Schema::dropIfExists('detalle_factura_entrada');
    }
};