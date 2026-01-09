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
     Schema::create('horarios', function (Blueprint $table) {
        $table->id();
        $table->foreignId('materia_id')->constrained('materias');
        $table->foreignId('profesor_id')->constrained('profesores');
        $table->foreignId('periodo_id')->constrained('periodos');
        $table->string('dia',15);
        $table->time('hora_inicio');
        $table->time('hora_fin');
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('horarios');
    }
};
