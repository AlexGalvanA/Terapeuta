<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = [
        'patient_id',
        'consultation_date',
        'consultation_time',
        'session_type',
        'status',
        'reason_visit',
        'subjective',
        'objective',
        'assessment',
        'plan',
        'treatment_applied',
        'prescriptions',
        'recommendations',
        'notes',
        'fee',
        'payment_received',
        'next_appointment'
    ];

    protected $casts = [
        'consultation_date' => 'date',
        'next_appointment' => 'date',
        'payment_received' => 'boolean',
        'fee' => 'decimal:2'
    ];

    // Relación con paciente
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // Accessor para el tipo de sesión
    public function getSessionTypeNameAttribute()
    {
        $types = [
            'initial_evaluation' => 'Evaluación Inicial',
            'individual_therapy' => 'Terapia Individual',
            'family_therapy' => 'Terapia Familiar',
            'couples_therapy' => 'Terapia de Pareja',
            'group_therapy' => 'Terapia Grupal',
            'crisis_intervention' => 'Intervención en Crisis',
            'follow_up' => 'Seguimiento',
            'other' => 'Otro'
        ];

        return $types[$this->session_type] ?? 'No especificado';
    }

    // Accessor para el estado
    public function getStatusNameAttribute()
    {
        $statuses = [
            'completed' => 'Completada',
            'scheduled' => 'Programada',
            'cancelled' => 'Cancelada',
            'no_show' => 'No se presentó'
        ];

        return $statuses[$this->status] ?? 'Completada';
    }

    // Accessor para fecha y hora completa
    public function getConsultationDateTimeAttribute()
    {
        if ($this->consultation_time) {
            return $this->consultation_date->format('d/m/Y') . ' ' . $this->consultation_time;
        }
        return $this->consultation_date->format('d/m/Y');
    }
}
