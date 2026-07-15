<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reading extends Model
{
    protected $table = 'readings';

    protected $fillable = [
        'tag',
        'status',
        'painted_number',
        'material_number',
        'geometry',
        'color',
        'booked',
        'control',
    ];
}