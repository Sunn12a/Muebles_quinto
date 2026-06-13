<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuario');
            $table->string('nombre_usuario', 50)->unique();
            $table->string('contrasena', 255);
            $table->enum('rol', ['Administrador', 'Operario']);
            $table->integer('intentos_fallidos')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
