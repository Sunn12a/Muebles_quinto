<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('clientes', function (Blueprint $table) {
        $table->id('id_cliente');
        $table->string('cedula_nit', 15)->unique();
        $table->string('nombre_completo', 100);
        $table->string('telefono', 15);
        $table->string('correo_electronico', 100)->nullable();
        $table->enum('estado', ['Activo', 'Inactivo'])->default('Activo');
        $table->dateTime('fecha_activacion')->nullable();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};