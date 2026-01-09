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
       Schema::create('profesores', function (Blueprint $table) {
        $table->id();
        $table->foreignId('usuario_id')->unique()->constrained('usuarios');
        $table->string('titulo',100)->nullable();
        $table->string('especialidad',100)->nullable();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profesores');
    }
};
