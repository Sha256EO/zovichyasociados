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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            // Vinculamos el turno al Lead existente
            $table->foreignId('lead_id')->constrained('leads')->onDelete('cascade');

            // Fecha y Hora exacta
            $table->dateTime('fecha_hora');

            // Notas específicas para la reunión (ej: "Traer dni y escritura")
            $table->text('notas')->nullable();

            $table->enum('estado', ['PROGRAMADO', 'REALIZADO', 'CANCELADO'])->default('PROGRAMADO');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
