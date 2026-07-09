<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('materias_primas', function (Blueprint $table) {
        $table->id('id_material');
        $table->string('nombre_material', 100)->unique();
        $table->decimal('stock_actual', 10, 4)->default(0.0000);
        $table->decimal('stock_minimo', 10, 4)->default(0.0000);
    });
}

    public function down(): void
    {
        Schema::dropIfExists('materias_primas');
    }
};