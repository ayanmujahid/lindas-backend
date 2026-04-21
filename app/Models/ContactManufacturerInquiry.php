<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactManufacturerInquiry extends Model
{
    use HasFactory;
    // protected $appends = ['created_at_formatted'];
    protected $fillable = [
        'first_name','last_name', 'phone', 'email', 'message', 'product_name', 'product_qty', 'user_id'
    ];
    public function getCreatedAtFormattedAttribute(){
        return date('l, F d, Y \a\t h:i a', strtotime($this->created_at));
    }
}
