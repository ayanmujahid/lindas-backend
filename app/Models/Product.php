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
    public function getImageUrlAttribute(){
        if($this->image){
            return asset($this->image->url);
        }else{
            return '';
        }
    }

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
}
