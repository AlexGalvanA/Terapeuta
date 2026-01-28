<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Study extends Model
{
    protected $fillable = [
        'patient_id',
        'type',
        'name',
        'file_path',
        'notes',
        'study_date'
    ];

    protected $casts = [
        'study_date' => 'date'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // Accessor para el tipo de estudio
    public function getTypeNameAttribute()
    {
        return $this->type == 'clinical_analysis' ? 'Análisis Clínicos' : 'Radiografía';
    }
}
