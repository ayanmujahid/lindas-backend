<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductOptionValue extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_id', 'product_option_id', 'value',
        'is_image',
        'file_url',
        'file_url_2',
        'content'
    ];
    public function product(){
        return $this->belongsTo(Product::class);
    }
    public function product_option(){
        return $this->belongsTo(ProductOption::class);
    }
}
