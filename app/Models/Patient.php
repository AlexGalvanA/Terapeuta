<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'first_name',
        'paternal_last_name',
        'maternal_last_name',
        'birth_date',
        'gender',
        'occupation',
        'address',
        'marital_status',
        'home_phone',
        'mobile_phone',
        'email',
        'chronic_diseases',
        'observations'
    ];

    protected $casts = [
        'birth_date' => 'date'
    ];

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->paternal_last_name} {$this->maternal_last_name}";
    }

    // Accessor for age
    public function getAgeAttribute()
    {
        return $this->birth_date->age;
    }
}
