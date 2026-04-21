<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $appends = ['created_at_formatted', 'pdf_url', 'user'];
    // protected $with = ['statuses'];
    protected $fillable = [
        'order_number', 'currency', 'user_id', 'sub_total', 'coupon_code', 'coupon_discount', 'shipping', 'total_amount', 'quantity', 'payment_method', 'payment_status',
        'status', 'first_name', 'last_name', 'email', 'company', 'phone', 'country', 'city', 'state', 'post_code', 'address1', 'address2', 'resident_type', 'post_code2', 
        'ext', 'order_status', 'tracking_id', 'payment_transaction_id',

         /*
         'subtotal', 'total', 'currency', 
       
            0 = Pending
            1 = Seen
            2 = In Progress
            3 = Approved
            4 = Delivered
            5 = Paid
            6 = Payment Failed
        
        'order_status',
        'tracking_id',
        'payment_transaction_id',
        'payment_status',
        */
    ];
    public function getCreatedAtFormattedAttribute(){
        return date('l, F d, Y \a\t h:i a', strtotime($this->created_at));
    }
    public function getPdfUrlAttribute(){
        //return route('order.pdf.download', $this->id);
    }
    // public function statuses(){
    //     return $this->hasMany(OrderStatus::class)->orderBy('id','desc');
    // }
    // public function getProductsAttribute(){
    //     return OrderProduct::where('order_id',  $this->id)->get();
    // }

    public function getProductsAttribute()
    {
        // return $this->orderProducts()->with('product')->get();
        $orderprod = $this->orderProducts()->get();
        $prducts = [];
        
        foreach($orderprod as $key => $prod){
            $prducts = Product::where('id', $prod->product_id)->first();
            $orderprod[$key]['product'] = $prducts;
        }
        return $orderprod;
    }
    
    
    public function orderProducts()
    {
        return $this->hasMany(OrderProduct::class, 'order_id');
    }

    public function getUserAttribute()
    {
        return User::find($this->user_id);
    }
}
