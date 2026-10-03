<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyPatient extends Model
{
    protected $table = 'study_patients';

    protected $fillable = [
        'patient_id',
        'study_id',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function study()
    {
        return $this->belongsTo(Study::class, 'study_id');
    }
}
