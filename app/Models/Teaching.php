<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teaching extends Model
{
    protected $fillable = [
        'category',
        'subject_name',
        'card_image',
        'short_description',
        'full_description',
        'video_lessons',
        'textbook_files',
        'book_files',
        'presentation_files',
        'additional_files',
        'additional_material_links',
    ];

    protected function casts(): array
    {
        return [
            'textbook_files' => 'array',
            'book_files' => 'array',
            'presentation_files' => 'array',
            'additional_files' => 'array',
        ];
    }
}
