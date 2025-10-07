<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'title',
        'credentials',
        'image',
        'email',
        'phone',
        'bio',
        'education',
        'courses',
        'publications',
        'research',
        'office_hours', // keep snake_case since DB uses it
    ];

    protected $casts = [
        'education' => 'array',
        'courses' => 'array',
        'publications' => 'array',
        'research' => 'array',
        'office_hours' => 'array',
    ];
}
