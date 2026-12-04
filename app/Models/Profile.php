<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'name',
        'position',
        'phone',
        'photo',
        'student_email',
        'research_email',
        'university_email',
        'short_intro',
    ];
}
