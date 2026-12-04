<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Publication extends Model
{
    protected $fillable = [
        'category',
        'title',
        'abstract',
        'authors',
        'source',
        'year',
        'academic_year',
        'pages',
        'doi',
        'language',
        'pdf_file',
        'word_file',
        'translation_file',
        'indexed_database',
        'citation',
        'citation_format',
    ];

}
