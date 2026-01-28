<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id',
        'is_walk_in',
        'walk_in_name',
        'walk_in_phone',
        'walk_in_email',
        'appointment_date',
        'duration',
        'type',
        'status',
        'notes',
        'color'
    ];

    protected $casts = [
        'appointment_date' => 'datetime',
        'is_walk_in' => 'boolean'
    ];

    // Relación con paciente
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // Accessor para el nombre del paciente (registrado o walk-in)
    public function getPatientNameAttribute()
    {
        if ($this->is_walk_in) {
            return $this->walk_in_name . ' 🆕';
        }

        return $this->patient ? $this->patient->full_name : 'Paciente no especificado';
    }

    // Accessor para el teléfono de contacto
    public function getContactPhoneAttribute()
    {
        if ($this->is_walk_in) {
            return $this->walk_in_phone;
        }

        return $this->patient ? ($this->patient->mobile_phone ?? $this->patient->home_phone) : null;
    }

    // Accessor para el color basado en el tipo
    public function getColorAttribute()
    {
        if ($this->attributes['color']) {
            return $this->attributes['color'];
        }

        $colors = [
            'consultation' => '#3498db', // Azul
            'evaluation' => '#9b59b6',   // Morado
            'follow_up' => '#2ecc71',    // Verde
            'therapy' => '#e74c3c',      // Rojo
            'emergency' => '#f39c12',    // Naranja
            'other' => '#95a5a6'         // Gris
        ];

        return $colors[$this->type] ?? '#3498db';
    }

    // Accessor para el nombre del tipo en español
    public function getTypeNameAttribute()
    {
        $types = [
            'consultation' => 'Consulta',
            'evaluation' => 'Evaluación',
            'follow_up' => 'Seguimiento',
            'therapy' => 'Terapia',
            'emergency' => 'Emergencia',
            'other' => 'Otro'
        ];

        return $types[$this->type] ?? 'Consulta';
    }

    // Accessor para el nombre del estado en español
    public function getStatusNameAttribute()
    {
        $statuses = [
            'scheduled' => 'Programada',
            'confirmed' => 'Confirmada',
            'completed' => 'Completada',
            'cancelled' => 'Cancelada',
            'no_show' => 'No se presentó'
        ];

        return $statuses[$this->status] ?? 'Programada';
    }


    

}
