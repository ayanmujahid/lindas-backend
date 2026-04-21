<?php

namespace App\Http\Controllers;

use App\Models\QuantityDiscountsTier;
use Illuminate\Http\Request;
use App\Http\Requests\QuantityDiscountsTierRequest;
use Illuminate\Support\Facades\Gate;
use App\Repositories\{ListRepository, FileRepository};
use App\Http\Resources\QuantityDiscountsTierResource;

class QuantityDiscountsTierController extends Controller
{
    protected $listRep;
    public function __construct(ListRepository $listRep)
    {
        $this->listRep = $listRep;
        $this->listRep->bindModel(QuantityDiscountsTier::class);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $query = $this->listRep->listFilteredQuery(['tier_name'])
        ->select('quantity_discounts_tiers.*');
        if(isset($_GET['perpage'])&&intval($_GET['perpage'])>0){
            $query=$query->paginate($_GET['perpage']);
        }else{
            $query=$query->get();
        }
        return QuantityDiscountsTierResource::collection($query);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(QuantityDiscountsTierRequest $request)
    {
        $quantityDiscountsTier = QuantityDiscountsTier::create($request->only('tier_name','tier_data'));
        $quantityDiscountsTier->save();
        return new QuantityDiscountsTierResource($quantityDiscountsTier);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\QuantityDiscountsTier  $quantityDiscountsTier
     * @return \Illuminate\Http\Response
     */
    public function show(QuantityDiscountsTier $quantityDiscountsTier)
    {
        return new QuantityDiscountsTierResource($quantityDiscountsTier);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\QuantityDiscountsTier  $quantityDiscountsTier
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, QuantityDiscountsTier $quantityDiscountsTier)
    {
        $quantityDiscountsTier->update($request->only('tier_name','tier_data'));
        return new QuantityDiscountsTierResource($quantityDiscountsTier);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\QuantityDiscountsTier  $quantityDiscountsTier
     * @return \Illuminate\Http\Response
     */
    public function destroy(QuantityDiscountsTier $quantityDiscountsTier)
    {
        $quantityDiscountsTier->delete();
        return response()->json(null, 204);
    }
}
