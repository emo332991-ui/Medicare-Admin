<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $table = 'patients';

    protected $fillable = [
        'name',
        'profile_picture',
        'email',
        'age',
        'gender',
        'disease_type',
        'blood_pressure',
        'sugar_level',
        'bmi',
        'phone',
        'address',
        'medical_history',
        'last_visit_at',
    ];

    protected $casts = [
        'last_visit_at' => 'date',
    ];

    public function notes()
    {
        return $this->hasMany(PatientNote::class);
    }

    public function visits()
    {
        return $this->hasMany(PatientVisit::class);
    }

    public function scans()
    {
        return $this->hasMany(PatientScan::class);
    }
}
