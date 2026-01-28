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
        Schema::create('consultations', function (Blueprint $table) {
             $table->id();
        $table->foreignId('patient_id')->constrained()->onDelete('cascade');

        // Información de la consulta
        $table->date('consultation_date');
        $table->time('consultation_time')->nullable();
        $table->enum('session_type', [
            'initial_evaluation',    // Evaluación Inicial
            'individual_therapy',    // Terapia Individual
            'family_therapy',        // Terapia Familiar
            'couples_therapy',       // Terapia de Pareja
            'group_therapy',         // Terapia Grupal
            'crisis_intervention',   // Intervención en Crisis
            'follow_up',             // Seguimiento
            'other'                  // Otro
        ])->default('individual_therapy');

        $table->enum('status', [
            'completed',             // Completada
            'scheduled',             // Programada
            'cancelled',             // Cancelada
            'no_show'               // No se presentó
        ])->default('completed');

        // Historial clínico de la consulta
        $table->text('reason_visit')->nullable();        // Motivo de consulta
        $table->text('subjective')->nullable();          // Subjetivo
        $table->text('objective')->nullable();           // Objetivo
        $table->text('assessment')->nullable();          // Evaluación
        $table->text('plan')->nullable();                // Plan de tratamiento
        $table->text('treatment_applied')->nullable();   // Tratamiento aplicado
        $table->text('prescriptions')->nullable();       // Medicamentos/indicaciones
        $table->text('recommendations')->nullable();     // Recomendaciones
        $table->text('notes')->nullable();               // Notas adicionales

        // Información financiera
        $table->decimal('fee', 8, 2)->nullable();        // Honorarios
        $table->boolean('payment_received')->default(false); // Pago recibido
        $table->date('next_appointment')->nullable();    // Próxima cita

        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
