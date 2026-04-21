<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Requests\OrderRequest;
use Illuminate\Support\Facades\Gate;
use App\Repositories\ListRepository;
use App\Http\Resources\OrderResource;
use App\Models\User;
class OrderController extends Controller
{
    protected $listRep;
    public function __construct(ListRepository $listRep)
    {
        $this->listRep = $listRep;
        $this->listRep->bindModel(Order::class);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $query = $this->listRep->listFilteredQuery([
             'tracking_id'
        ])
        ->select('orders.*', 'tracking_id');
        
        if(isset($_GET['order_status'])){
            $query = $query->where('order_status', $_GET['order_status']);
        }
        if(isset($_GET['payment_status'])){
            $query = $query->where('payment_status', $_GET['payment_status']);
        }
        if(isset($_GET['from_date'])&&$_GET['from_date']!=''){
            $query = $query->whereDate('orders.created_at','>=',date('Y-m-d',strtotime($_GET['from_date'])));
        }
        if(isset($_GET['to_date'])&&$_GET['to_date']!=''){
            $query = $query->whereDate('orders.created_at','<=',date('Y-m-d',strtotime($_GET['to_date'])));
        }
        if(isset($_GET['perpage'])&&intval($_GET['perpage'])>0){
            $query=$query->paginate($_GET['perpage']);
        }else{
            $query=$query->get();
        }
        return OrderResource::collection($query);
    }
    public function show(Order $order)
    {
        // if($order->is_seen==0){
        //     $order->update([
        //         'is_seen' => 1
        //     ]);
        //     $order->statuses()->create([
        //         'order_status' => 1,
        //         'user_id' => auth()->user()->id,
        //     ]);
        // }
        // $order->refresh();
        // $order->load('country','product');
        // foreach($order->statuses as &$status){
        //     $user = User::find($status->user_id);
        //     $status->user = $user;
        // }
        $order['products'] = $order->Products;
        return new OrderResource($order);
    }
    public function update(Request $request, Order $order)
    {
        // dd($request->status);
        $order->update($request->only('status'));
        // $order->statuses()->create([
        //     'order_status' => $request->order_status,
        //     'user_id' => auth()->user()->id,
        // ]);
        return new OrderResource($order);
        return response()->json(null, 200);
    }
    public function destroy(Order $order)
    {
        $order->statuses()->delete();
        $order->delete();
        return response()->json(null, 204);
    }
}
