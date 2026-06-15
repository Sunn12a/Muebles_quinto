<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('mantenimientos_preventivos', function (Blueprint $table) {
            $table->date('Fecha_finalizacion')->nullable();
            $table->decimal('costo', 12, 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mantenimientos_preventivos', function (Blueprint $table) {
            $table->dropColumn(['Fecha_finalizacion', 'costo']);
        });
    }
};
