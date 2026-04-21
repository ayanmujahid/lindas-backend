<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariationOption extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_id', 'product_variation_id', 'product_option_value_id'
    ];
    public function product(){
        return $this->belongsTo(Product::class);
    }
    public function variation(){
        return $this->belongsTo(ProductVariation::class);
    }
    public function optionvalue(){
        return $this->belongsTo(ProductOptionValue::class, 'product_option_value_id');
    }
}
