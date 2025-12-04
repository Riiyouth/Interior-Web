<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavLink extends Model
{
    // Database table changed to `navlinks` (no underscore)
    protected $table = 'navlinks';

    protected $fillable = [
        'label',
        'href',
        'pattern',
        'position',
        'is_visible',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
    ];
}
