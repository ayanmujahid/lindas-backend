<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariation extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_id', 'is_default', 'in_stock', 'price',
        'quantity_discounts_tier_id',
        'part_number',
        'description',
        'other_description',
        'images',
        'shape',
    ];
    public function product(){
        return $this->belongsTo(Product::class);
    }
    public function variation_values(){
        return $this->hasMany(ProductVariationOption::class);
    }
    public function sippingclass(){
        return $this->hasOne(ShippingClass::class);
    }
    
}
