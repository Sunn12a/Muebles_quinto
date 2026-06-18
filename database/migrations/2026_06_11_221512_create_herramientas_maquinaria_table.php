<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('herramientas_maquinaria', function (Blueprint $table) {
        $table->id('id_equipo');
        $table->string('codigo_interno', 30)->unique();
        $table->string('nombre', 100);
        $table->string('marca', 50)->nullable();
        $table->enum('categoria', ['Herramienta', 'Maquinaria']);
        $table->date('fecha_adquisicion')->nullable();
        $table->enum('estado_operativo', ['Disponible', 'En Reparación', 'Dañada'])->default('Disponible');
        $table->foreignId('id_proveedor')->constrained('proveedores', 'id_proveedor')->onUpdate('cascade');
    });
}

    public function down(): void
    {
        Schema::dropIfExists('herramientas_maquinaria');
    }
};