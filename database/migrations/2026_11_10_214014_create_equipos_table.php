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
    Schema::create('equipos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('torneo_id')->constrained('torneos')->onDelete('cascade');
        $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
        $table->string('nombre_equipo', 80);
        $table->string('nombre_capitan', 100);
        $table->string('correo_notificacion', 100);
        $table->integer('pj')->default(0);
        $table->integer('pg')->default(0);
        $table->integer('pe')->default(0);
        $table->integer('pp')->default(0);
        $table->integer('puntos')->default(0);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
