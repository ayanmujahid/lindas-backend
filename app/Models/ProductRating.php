<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductRating extends Model
{
    use HasFactory;
    protected $appends = ['product_detail'];

    protected $fillable = [
        'product_id', 'user_id', 'user_name', 'orderproduct_id', 'comment_heading', 'comment_text', 'rating', 'status', 'is_custom',
    ];

    public function getProductDetailAttribute(){
        return OrderProduct::find($this->orderproduct_id);
    }
}
