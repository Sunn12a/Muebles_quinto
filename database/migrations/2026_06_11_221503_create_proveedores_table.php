<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('proveedores', function (Blueprint $table) {
        $table->id('id_proveedor');
        $table->string('nombre_proveedor', 100);
        $table->string('nit_cc', 15)->unique();
        $table->string('telefono', 15);
        $table->string('correo', 100)->nullable();
        $table->string('direccion', 255)->nullable();
        $table->enum('estado', ['Activo', 'Inactivo'])->default('Activo');
    });
}

    public function down(): void
    {
        Schema::dropIfExists('proveedores');
    }
};