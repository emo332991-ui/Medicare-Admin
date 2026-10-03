<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $table = 'patients';

    protected $fillable = [
        'name',
        'age',
        'gender',
        'disease_type',
        'blood_pressure',
        'sugar_level',
        'bmi',
    ];
}
