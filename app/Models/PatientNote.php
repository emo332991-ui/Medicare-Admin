<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientNote extends Model
{
    protected $fillable = [
        'patient_id',
        'researcher_id',
        'note',
        'note_type',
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
