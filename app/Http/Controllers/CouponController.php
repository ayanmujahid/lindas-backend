<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Gate;
use App\Http\Resources\CouponResource;
use App\Repositories\{ListRepository};

class CouponController extends Controller
{
    protected $listRep;
    public function __construct(ListRepository $listRep)
    {
        $this->listRep = $listRep;
        $this->listRep->bindModel(Coupon::class);
    }

    public function apply(Request $request)
    {
        $cart = $request->session()->get('cart');
        $coupon = Coupon::where(['coupon_code'=> $request->coupon_code, 'status' => 1])->first();
        if($coupon && $cart){
            session()->put('coupon', $coupon);
            $message = $coupon->type == 'percentage' ? 'You get discount'. $coupon->discount.'%.' : 'You get discount'. $coupon->discount.'$.'; 
            return redirect()->back()->with('success', $message);
        }
        return redirect()->back()->with('error', 'Invalid Coupon Code.');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         // Gate::authorize('viewAny',Menu::class);
         $query = $this->listRep->listFilteredQuery(['coupon_code', 'discount', 'status',])
         ->select('coupons.*');
 
         if(isset($_GET['perpage'])&&intval($_GET['perpage'])>0){
             $query=$query->paginate($_GET['perpage']);
         }else{
             $query=$query->get();
         }
         return CouponResource::collection($query);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->coupon_code);
        $coupon = Coupon::create([
            'coupon_code' => $request->coupon_code,
            'discount' => $request->discount,
            'status' => $request->status
        ]);
        // $coupon = Coupon::create($request->only('coupon_code', 'discount', 'status'));
        return new CouponResource($coupon);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Coupon  $coupon
     * @return \Illuminate\Http\Response
     */
    public function show(Coupon $coupon)
    {
        return new CouponResource($coupon);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Coupon  $coupon
     * @return \Illuminate\Http\Response
     */
    public function edit(Coupon $coupon)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Coupon  $coupon
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Coupon $coupon)
    {
        $coupon->update($request->only('coupon_code', 'discount', 'status'));
        return new CouponResource($coupon);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Coupon  $coupon
     * @return \Illuminate\Http\Response
     */
    public function destroy(Coupon $coupon)
    {
        $setting = Setting::first();
        $value = json_decode($setting->value);
        if($value){
            if($value->selected_coupon){
                if($value->selected_coupon == $coupon->id){
                    return response()->json(['error' => 'First unselect this coupon in subscription popup.']);
                }
            }
        }

        $coupon->delete();
        return response()->json(null, 204);
    }
}
