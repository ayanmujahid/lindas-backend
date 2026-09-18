<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariation extends Model
{
    use HasFactory;

    protected $appends = ['image_urls'];

    protected $fillable = [
        'product_id',
        'is_default',
        'in_stock',
        'price',
        'quantity_discounts_tier_id',
        'part_number',
        'description',
        'other_description',
        'images',
        'shape',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variation_values()
    {
        return $this->hasMany(ProductVariationOption::class);
    }

    public function sippingclass()
    {
        return $this->hasOne(ShippingClass::class);
    }

    public function getImageUrlsAttribute()
{
    if (empty($this->images)) {
        return [];
    }

    $images = is_array($this->images)
        ? $this->images
        : json_decode($this->images, true);

    if (!is_array($images)) {
        return [];
    }

    return collect($images)
        ->filter(function ($image) {
            return !empty($image);
        })
        ->map(function ($image) {

            $image = trim($image);

            /*
            |--------------------------------------------------------------------------
            | External URL
            |--------------------------------------------------------------------------
            | YUPOO stays unchanged.
            */
            if (filter_var($image, FILTER_VALIDATE_URL)) {
                return $image;
            }

            /*
            |--------------------------------------------------------------------------
            | Local/admin image
            |--------------------------------------------------------------------------
            */
            if ($this->product) {
                return $this->product->resolveImageUrl($image);
            }

            /*
            |--------------------------------------------------------------------------
            | Fallback
            |--------------------------------------------------------------------------
            */
            $path = ltrim($image, '/');

            if (str_starts_with($path, 'storage/')) {
                return asset($path);
            }

            return asset('storage/' . $path);
        })
        ->values()
        ->toArray();
}
}
