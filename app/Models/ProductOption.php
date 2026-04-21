<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductOption extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_id', 'label'
    ];
    public function product(){
        return $this->belongsTo(Product::class);
    }
    public function option_values(){
        return $this->hasMany(ProductOptionValue::class)->orderby('id');
    }
}
