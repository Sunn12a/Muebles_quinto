<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mantenimientos_preventivos', function (Blueprint $table) {
            $table->id('id_mantenimiento');
            $table->unsignedBigInteger('id_equipo');
            $table->date('fecha_programada');
            $table->text('notas_tecnicas')->nullable();

            $table->foreign('id_equipo')->references('id_equipo')->on('herramientas_maquinaria')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mantenimientos_preventivos');
    }
};