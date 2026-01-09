<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'name',
        'slug',
        'category',
        'price',
        'img',
        'images',
        'description',
    ];

    /**
     * Casts
     * If you store multiple images as JSON in the `images` column, cast it to array.
     */
    protected $casts = [
        'images' => 'array',
        'price' => 'decimal:2',
    ];

    /**
     * Boot method to auto-generate slug from name on create/update
     */
    protected static function booted()
    {
        static::creating(function ($product) {
            if (empty($product->slug) && !empty($product->name)) {
                $product->slug = Str::slug($product->name);
            }
        });

        static::updating(function ($product) {
            if (empty($product->slug) && !empty($product->name)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    /**
     * Use slug for route model binding
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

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
