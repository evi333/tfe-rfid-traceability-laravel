<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class readings extends Model
{
    protected $fillable = [
        "id",
        "tag",
        "status",
        "painted_number",
        "material_number",
        "geometry",
        "color",
        "booked",
        "control",
    ];
    use HasFactory;
}