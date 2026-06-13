<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facturas_entrada', function (Blueprint $table) {
            $table->id('id_factura'); // Esto genera un BIGINT UNSIGNED AUTO_INCREMENT
            $table->string('numero_documento', 50);
            $table->date('fecha_ingreso');
            $table->unsignedBigInteger('id_administrador');

            $table->foreign('id_administrador')->references('id_usuario')->on('usuarios')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facturas_entrada');
    }
};