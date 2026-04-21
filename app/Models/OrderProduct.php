<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'price',
        'quantity',
        'total',
        'image',
        'is_variant',
        'variant',
        'shipping_name',
        'shipping_price',
        'product_name',
        'product_detail',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

}
