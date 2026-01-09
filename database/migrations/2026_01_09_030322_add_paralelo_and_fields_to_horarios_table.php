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
            $table->string('paralelo', 10)->nullable()->after('materia_id');
            $table->string('aula', 50)->nullable()->after('hora_fin');
            $table->integer('cupo_maximo')->default(30)->after('aula');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('horarios', function (Blueprint $table) {
            $table->dropColumn(['paralelo', 'aula', 'cupo_maximo']);
        });
    }
};
