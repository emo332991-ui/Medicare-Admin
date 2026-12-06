<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Researcher extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'researchers';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'remember_token',
        'otp',
        'otp_expires_at',
        'phone',
        'address',
        'profile_picture',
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
