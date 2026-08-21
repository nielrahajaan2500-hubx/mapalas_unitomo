<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'full_name',
        'nim',
        'faculty_major',
        'phone',
        'interest',
        'motivation',
        'status',
        'notes',
    ];

    protected $casts = [
        'status' => 'string',
        'interest' => 'string',
    ];
}
