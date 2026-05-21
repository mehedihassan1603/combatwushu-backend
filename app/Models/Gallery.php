<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $table = 'galleries';

    // Mass assignable fields
    protected $fillable = [
        'title',
        'category',
        'image',
    ];
}