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
        Schema::table('horarios', function (Blueprint $table) {
            // Eliminar la columna paralelo string si existe
            if (Schema::hasColumn('horarios', 'paralelo')) {
                $table->dropColumn('paralelo');
            }
            // Agregar la foreign key a paralelos
            $table->foreignId('paralelo_id')->nullable()->after('materia_id')->constrained('paralelos')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('horarios', function (Blueprint $table) {
            $table->dropForeign(['paralelo_id']);
            $table->dropColumn('paralelo_id');
            // Restaurar la columna string
            $table->string('paralelo', 10)->nullable();
        });
    }
};
