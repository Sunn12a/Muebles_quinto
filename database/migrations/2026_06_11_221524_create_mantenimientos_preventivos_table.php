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
        $table->foreignId('id_equipo')->constrained('herramientas_maquinaria', 'id_equipo')->onUpdate('cascade');
        $table->date('fecha_programada');
        $table->text('notas_tecnicas')->nullable();
        $table->date('fecha_finalizacion')->nullable();
        $table->decimal('costo', 15, 4);
    });
}
    public function down(): void
    {
        Schema::dropIfExists('mantenimientos_preventivos');
    }
};