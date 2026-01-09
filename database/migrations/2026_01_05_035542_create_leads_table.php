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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_completo');
            $table->string('email')->nullable();
            $table->string('telefono');
            $table->enum('area_interes', ['JURIDICO', 'CONTABLE', 'INMOBILIARIO', 'OTRO']);
            $table->text('mensaje_breve');
            $table->enum('estado', ['PENDIENTE', 'CONTACTADO', 'TURNO_AGENDADO', 'DESCARTADO'])->default('PENDIENTE');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
