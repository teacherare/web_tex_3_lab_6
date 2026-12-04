<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'category',
        'name',
        'card_photo',
        'profile_photo',
        'short_description',
        'profile_description',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
