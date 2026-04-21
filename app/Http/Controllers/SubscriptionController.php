<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\Setting;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Contracts\Session\Session;
use App\Http\Resources\SubscriptionResource;
use App\Repositories\{ListRepository};
use App\Mail\SubscriptionSubmit;
use Illuminate\Support\Facades\Mail;

class SubscriptionController extends Controller
{
    protected $listRep;
    public function __construct(ListRepository $listRep)
    {
        $this->listRep = $listRep;
        $this->listRep->bindModel(Subscription::class);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $query = $this->listRep->listFilteredQuery(['name', 'email', 'coupon_code', 'coupon_discount', 'avail'])
         ->select('subscriptions.*');
 
         if(isset($_GET['perpage'])&&intval($_GET['perpage'])>0){
             $query=$query->paginate($_GET['perpage']);
         }else{
             $query=$query->get();
         }
         return SubscriptionResource::collection($query);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $exits = Subscription::where('email', $request->pop_email)->first();
        
        $setting = Setting::first();
        $settingvalue = json_decode($setting->value);
        if($settingvalue && $settingvalue->selected_coupon){
            $coupons = Coupon::find($settingvalue->selected_coupon);
        }
        if(!$exits){
            if(isset($coupons) && $coupons->id){
                Subscription::create([
                    'name' => $request->pop_name,
                    'email' => $request->pop_email,
                    'coupon_code' => $coupons->coupon_code,
                    'coupon_discount' => $coupons->discount,
                ]);
                $response = [
                    'status' => true,
                    'message' => "You get {$coupons->discount} discount of your first order" 
                ];
            } 
            else{
                Subscription::create([
                    'name' => $request->pop_name,
                    'email' => $request->pop_email,
                ]);
                $response = [
                    'status' => true,
                    'message' => 'Successfully Submit' 
                ];
            }

            session()->put('subscription-popup', 'popup');

            Mail::to('info@signkings.com')->send(new SubscriptionSubmit($request->pop_name, $request->pop_email));
        } 
        else if($exits->avail == 1)
        {
            $response = [
                'status' => false,
                'message' => 'You already get this discount' 
            ];
        }
        else{
            $response = [
                'status' => false,
                'message' => 'already subscribe this' 
            ];
        }
        
        return response()->json($response);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Subscription  $subscription
     * @return \Illuminate\Http\Response
     */
    public function show(Subscription $subscription)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Subscription  $subscription
     * @return \Illuminate\Http\Response
     */
    public function edit(Subscription $subscription)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Subscription  $subscription
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Subscription $subscription)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Subscription  $subscription
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Subscription::find($id)->delete();
        return response()->json(null, 204);
    }

    public function delete()
    {
        session()->put('subscription-popup', 'popup');
        return response()->json(true);
    }
}
