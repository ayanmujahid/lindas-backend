<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuantityDiscountsTier extends Model
{
    use HasFactory;
    protected $fillable = [
        'tier_name', 'tier_data',
    ];
}
