<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $fillable = [
        'level',
        'institution',
        'speciality',
        'start_year',
        'end_year',
        'description',
    ];
}
