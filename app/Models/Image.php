<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $table = 'images';

    protected $fillable = [
        'path',
        'title',
        'subtitle',
        'position',
        'is_visible',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
    ];
}
