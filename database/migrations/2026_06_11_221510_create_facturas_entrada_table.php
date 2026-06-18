<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('facturas_entrada', function (Blueprint $table) {
        $table->id('id_factura');
        $table->string('codigo_factura', 30)->unique();
        $table->date('fecha_ingreso');
        $table->foreignId('id_administrador')->constrained('usuarios', 'id_usuario')->onUpdate('cascade');
    });
}
    public function down(): void
    {
        Schema::dropIfExists('facturas_entrada');
    }
};