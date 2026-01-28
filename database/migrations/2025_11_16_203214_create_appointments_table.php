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

        // Relación con paciente (puede ser NULL para walk-ins)
        $table->foreignId('patient_id')->nullable()->constrained()->onDelete('cascade');

        // Campos para pacientes no registrados (walk-ins)
        $table->boolean('is_walk_in')->default(false);
        $table->string('walk_in_name')->nullable();
        $table->string('walk_in_phone')->nullable();
        $table->string('walk_in_email')->nullable();

        // Información de la cita
        $table->datetime('appointment_date');
        $table->integer('duration')->default(60); // minutos
        $table->enum('type', [
            'consultation',     // Consulta
            'evaluation',       // Evaluación
            'follow_up',        // Seguimiento
            'therapy',          // Terapia
            'emergency',        // Emergencia
            'other'             // Otro
        ])->default('consultation');

        $table->enum('status', [
            'scheduled',        // Programada
            'confirmed',        // Confirmada
            'completed',        // Completada
            'cancelled',        // Cancelada
            'no_show'          // No se presentó
        ])->default('scheduled');

        $table->text('notes')->nullable();
        $table->string('color')->nullable();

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
