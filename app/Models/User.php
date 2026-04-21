<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// use Laravel\Sanctum\HasApiTokens;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{

    use HasApiTokens, HasFactory, Notifiable;

    protected $with = ['permissions'];
    protected $appends = ['image_url'];

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'api_token',
        'is_email_verified',
        'name',
        'first_name',
        'username',
        'phone',
        'email',
        'password',
        'role_id',
        'last_active',
        'last_name',
        'meeting_url',
        'legal_business_name',
        'dba_name',
        'address',
        'address_optional',
        'country',
        'state',
        'city',
        'zip',
        'how_do_here_about_us',
        'ref_by_sale_rep',
        'business_license_no',
        'otp_vape_license_no',
        'federal_ein_no',
        'driving_license_no',
        'bank_name'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function permissions()
    {
        return $this->hasManyThrough(RolePermission::class, Role::class,'id','role_id','role_id');
    }
    public function image(){
        return $this->morphOne(File::class,'fileable');
    }
    public function getImageUrlAttribute(){
        if($this->image){
            return asset($this->image->url);
        }else{
            return url('assets/images/default.png');
        }
        // return 'https://randomuser.me/api/portraits/men/85.jpg';
    }
    public function role(){
        return $this->hasOne(Role::class,'id','role_id');
    }

    public function getHistoryAttribute()
    {
        return Order::where('user_id', $this->id)->where('payment_status', 'paid')->orderBy('id', 'desc')->get();
    }

    public function enable_review($slug, $is_custom = 0)
    {
        if(auth()->check()){
            $user = auth()->user();
            $orderHistory = $user->History;
            if($is_custom == 0){
                $product = Product::where('product_slug', $slug)->first();
            } 

            foreach($orderHistory as $history){
                foreach ($history->Products as $key => $historyproduct) {
                    if($product->id == $historyproduct->product_id)
                    {
                        $response = [
                            'status' => true,
                            'data' => $historyproduct
                        ];
                        return $response;
                    }
                }
            }
            $response = [
                'status' => false,
            ];
            return $response;
        }
        else{
            $response = [
                'status' => false,
            ];
            return $response;
        }
    }


    
}
