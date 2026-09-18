<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $appends = ['image_url', 'default_selection_variation'];

    // category_id column is deprecated
    protected $fillable = [
        'category_id', 'product_name', 'product_slug', 'discount', 'price', 
        'description', 'is_active', 'type', 'is_featured', 'is_discounted', 'other_selections',
    ];

    public function image(){
        return $this->morphOne(File::class,'fileable');
    }
    public function getImageUrlAttribute()
{
    /*
    |--------------------------------------------------------------------------
    | 1. ADMIN PRODUCT IMAGE
    |--------------------------------------------------------------------------
    */
    if ($this->image && !empty($this->image->url)) {
        return $this->resolveImageUrl($this->image->url);
    }

    /*
    |--------------------------------------------------------------------------
    | 2. DEFAULT SELECTION / DEFAULT VARIATION IMAGE
    |--------------------------------------------------------------------------
    */
    $variation = $this->default_selection_variation;

    if ($variation && !empty($variation->images)) {

        $images = is_array($variation->images)
            ? $variation->images
            : json_decode($variation->images, true);

        if (is_array($images)) {

            foreach ($images as $image) {

                if (!empty($image)) {
                    return $this->resolveImageUrl($image);
                }
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | 3. FALLBACK
    |--------------------------------------------------------------------------
    */
    return asset('assets/images/no-image.png');
}


/**
 * Convert any image path into the correct URL.
 */
public function resolveImageUrl($image)
{
    if (empty($image)) {
        return asset('assets/images/no-image.png');
    }

    $image = trim($image);

    /*
    |--------------------------------------------------------------------------
    | 1. Full URL
    |--------------------------------------------------------------------------
    |
    | IMPORTANT:
    | If the URL belongs to our own website, we must still normalize
    | the path because old admin images may be stored as:
    |
    | https://loveoffashion.net/cpxp/image.jpg
    |
    | which should become:
    |
    | https://loveoffashion.net/storage/cpxp/image.jpg
    |
    */

    if (filter_var($image, FILTER_VALIDATE_URL)) {

        $urlHost = parse_url($image, PHP_URL_HOST);
        $appHost = parse_url(config('app.url'), PHP_URL_HOST);

        /*
        |--------------------------------------------------------------------------
        | Our own domain
        |--------------------------------------------------------------------------
        */
        if ($urlHost && $appHost && strcasecmp($urlHost, $appHost) === 0) {

            $path = parse_url($image, PHP_URL_PATH) ?? '';

            $path = ltrim($path, '/');

            /*
            | Already has storage/
            */
            if (str_starts_with($path, 'storage/')) {
                return asset($path);
            }

            /*
            | Our own local image needs storage/
            */
            return asset('storage/' . $path);
        }

        /*
        |--------------------------------------------------------------------------
        | External image - YUPOO, CDN, etc.
        |--------------------------------------------------------------------------
        |
        | DO NOT modify external URLs.
        */
        return $image;
    }

    /*
    |--------------------------------------------------------------------------
    | 2. Relative/local path
    |--------------------------------------------------------------------------
    */

    $path = ltrim($image, '/');

    /*
    |--------------------------------------------------------------------------
    | Already has storage/
    |--------------------------------------------------------------------------
    */
    if (str_starts_with($path, 'storage/')) {
        return asset($path);
    }

    /*
    |--------------------------------------------------------------------------
    | Local admin image
    |
    | cpxp/image.jpg
    | products/image.jpg
    |--------------------------------------------------------------------------
    */
    return asset('storage/' . $path);
}

/**
 * Resolve image path consistently.
 */
// public function resolveImageUrl($image)
// {
//     if (empty($image)) {
//         return asset('assets/images/no-image.png');
//     }

//     $image = trim($image);

//     // Full external URL
//     if (filter_var($image, FILTER_VALIDATE_URL)) {
//         return $image;
//     }

//     // Remove leading slash
//     $path = ltrim($image, '/');

//     // Already has storage/
//     if (str_starts_with($path, 'storage/')) {
//         return asset($path);
//     }

//     // Everything else is inside public storage
//     return asset('storage/' . $path);
// }

    public function getDefaultSelectionVariationAttribute()
    {
        $options = [];
        $defaltSelection = '';

        if ($this->type == 1) {
            // Fetch options and default selection variation based on the product's ID
            $options = ProductOption::where('product_id', $this->id)->orderBy('id')->get();
            $defaltSelection = ProductVariation::where('product_id', $this->id)->where('is_default', 1)->first();

            // Check if variation ID is provided in the request ($_GET)
            if (!empty($_GET['variation_id'])) {
                $defaltSelection = ProductVariation::find($_GET['variation_id']);
            }
        }

        return $defaltSelection;
    }
    
    
    public function category(){
        return $this->belongsTo(Category::class);
    }
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function options(){
        return $this->hasMany(ProductOption::class)->orderby('id');
    }
    public function variations(){
        return $this->hasMany(ProductVariation::class);
    }
    public function variationoptions(){
        return $this->hasMany(ProductVariationOption::class);
    }

    public function reviews() {
        $reviewes = ProductRating::where('product_id', $this->id)->get(); 
        return $reviewes;
    }
    public function reviews_avg() {
        $reviews = $this->reviews(); 
        $averageRating = $reviews->avg('rating');
        $roundedAverageRating = round($averageRating, 1); // Round to the nearest integer
        
        return $roundedAverageRating;
    }
    
    public function defaultVariation()
{
    return $this->hasOne(ProductVariation::class)
        ->where('is_default', 1);
}
}
