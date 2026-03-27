<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Word extends Model
{
    protected $fillable = [
         'word',
        'reading',
        'meaning',
        'example',
        'level',
        'review_count',
    ];
}

