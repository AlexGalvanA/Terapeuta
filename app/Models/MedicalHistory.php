<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalHistory extends Model
{
    protected $fillable = [
        'patient_id',
        'name',
        'file_path',
        'description',
        'document_date'
    ];

    protected $casts = [
        'document_date' => 'date'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
