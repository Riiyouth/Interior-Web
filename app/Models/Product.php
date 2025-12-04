<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'name',
        'category',
        'price',
        'img',
        'description',
    ];

    /**
     * Return a usable image URL for the product.
     * If `img` is an absolute URL, return it as-is; otherwise use `asset()` with the path.
     */
    public function getImgUrlAttribute()
    {
        if (empty($this->img)) {
            return asset('img/placeholder.png');
        }

        // If it's already a URL, return directly
        if (filter_var($this->img, FILTER_VALIDATE_URL)) {
            return $this->img;
        }

        return asset($this->img);
    }

    /**
     * Formatted price accessor (Rp 1.250.000)
     */
    public function getFormattedPriceAttribute()
    {
        // Use App\Support\Money for centralized formatting
        return \App\Support\Money::format($this->price);
    }
}
