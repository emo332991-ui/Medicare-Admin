<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientScan extends Model
{
    protected $fillable = [
        'patient_id',
        'researcher_id',
        'file_path',
        'file_name',
        'file_type',
        'description',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function researcher()
    {
        return $this->belongsTo(Researcher::class);
    }
}
