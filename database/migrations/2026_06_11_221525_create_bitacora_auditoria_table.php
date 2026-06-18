<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('bitacora_auditoria', function (Blueprint $table) {
        $table->id('id_auditoria');
        $table->date('fecha');
        $table->time('hora');
        $table->foreignId('id_usuario')->constrained('usuarios', 'id_usuario')->onUpdate('cascade');
        $table->enum('tipo_accion', ['INSERT', 'UPDATE', 'DELETE', 'LOGIN', 'LOGOUT']);
        $table->string('tabla_afectada', 50);
        $table->text('accion_realizada');
    });
}

    public function down(): void
    {
        Schema::dropIfExists('bitacora_auditoria');
    }
};