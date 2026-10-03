<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Study extends Model
{
    protected $table = 'studies';

    protected $fillable = [
        'title',
        'description',
        'created_by',
        'created_by_id',
    ];
}
