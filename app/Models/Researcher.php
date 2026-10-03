<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Researcher extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'researchers';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'remember_token',
        'otp',
        'otp_expires_at',
    ];

    protected $hidden = ['password', 'remember_token', 'otp'];

    protected $casts = [
        'otp_expires_at' => 'datetime',
    ];

    public function patientNotes()
    {
        return $this->hasMany(PatientNote::class);
    }

    public function patientVisits()
    {
        return $this->hasMany(PatientVisit::class);
    }

    public function patientScans()
    {
        return $this->hasMany(PatientScan::class);
    }
}
