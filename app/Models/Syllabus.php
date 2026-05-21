<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Syllabus extends Model
{
    protected $fillable = [
        'name',
        'belt_level',
        'thumbnail',
        'pdf',
        'short_pdf',
        'full_pdf',
    ];
}
