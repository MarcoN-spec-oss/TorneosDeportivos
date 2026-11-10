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
    Schema::create('partidos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('torneo_id')->constrained('torneos')->onDelete('cascade');
        $table->string('jornada', 40);
        $table->string('enfrentamiento', 150);
        $table->string('horario', 50);
        $table->string('marcador', 30)->default('Pendiente');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partidos');
    }
};
