<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientVisit extends Model
{
    protected $fillable = [
        'patient_id',
        'researcher_id',
        'visited_at',
        'chief_complaint',
        'diagnosis',
        'prescription',
        'next_visit',
    ];

    protected $casts = [
        'visited_at' => 'date',
        'next_visit' => 'date',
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
