<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\CustomProduct;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Resources\InquiryResource;
use App\Repositories\{ListRepository, FileRepository};

class SettingController extends Controller
{
    protected $listRep;
    protected $file;
    public function __construct(ListRepository $listRep, FileRepository $file)
    {
        $this->listRep = $listRep;
        $this->file = $file;
        $this->listRep->bindModel(Setting::class);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $setting = Setting::first();
        $value = json_decode($setting->value);
        return response()->json(['status'=>true, 'setting'=>$value]);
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
        if($request->homeimage){
            $path = $request->homeimage->store(
                'banner'
            );
            
            $request->merge(['home_imageurl' => asset($path)]);
        }

        $settingvalues = json_encode($request->input());
        $setting = Setting::first();
        $setting->value = $settingvalues;
        $setting->update();

        return response()->json(['status'=>true, 'setting'=>$request]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Setting  $setting
     * @return \Illuminate\Http\Response
     */
    public function show(Setting $setting)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Setting  $setting
     * @return \Illuminate\Http\Response
     */
    public function edit(Setting $setting)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Setting  $setting
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Setting $setting)
    {
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Setting  $setting
     * @return \Illuminate\Http\Response
     */
    public function destroy(Setting $setting)
    {
        //
    }

    public function getSettingClassCoupons() 
    {
        return Coupon::where('status', 1)->get();
    }

    public function dashboard_calculations() 
    {
        // This is for graph month
        // Fetch orders created in the last 30 days
        $orders = Order::where('updated_at', '>=', now()->subDays(30))->get();

        // Group orders by date and calculate total day sale for each day
        $totalDaySale = $orders->groupBy(function($order) {
                            return $order->updated_at->toDateString(); // Group by date
                        })->map(function($dayOrders) {
                            return $dayOrders->sum('total_amount'); // Calculate sum of total_sale for each day
                        });

        // If you need exactly 30 days of data, you might want to ensure
        // you have 30 days covered in case some days have no orders
        $endDate = now()->endOfDay();
        $startDate = $endDate->copy()->subDays(29); // Covering exactly 30 days

        $formattedData = [];
        $currentDate = $startDate;

        while ($currentDate <= $endDate) {
            $dateString = $currentDate->toDateString();
            $formattedData[$dateString] = $totalDaySale[$dateString] ?? 0; // If no orders, consider the sale as 0
            $currentDate->addDay(3);
        }
        //Graph end

        // Fetch orders created in the last 12 months
        $ordersCountPerMonth = array_fill(1, 12, 0);

        // Fetch orders created in the last 12 months
        $yearorders = Order::where('updated_at', '>=', now()->subMonths(12))->get();

        // Group orders by month and calculate count for each month
        $ordersByMonth = $yearorders->groupBy(function($yearorder) {
            return $yearorder->updated_at->format('n'); // Group by month number
        });

        // Loop through each month
        foreach (range(1, 12) as $month) {
            // If orders exist for the current month, update the count
            if (isset($ordersByMonth[$month])) {
                $ordersCountPerMonth[$month] = $ordersByMonth[$month]->count();
            }
        }
        // End year graph

        $get_orders = Order::get();
        $totalSales = $get_orders->where('payment_status', 'paid')->sum('total_amount');
        // return $totalSales;

        $totalOrders = $get_orders->count();
        // return $totalOrders;

        $totalPaidOrders = $get_orders->where('payment_status', 'paid')->count();
        // return $totalPaidOrders;

        $totalDeliverdOrders = $get_orders->where('status', 'complete')->count();
        // return $totalDeliverdOrders;

        $totalProduct = Product::count();


        $totalUser = User::count();

        $data = [
            'graph'         => array_values($formattedData),
            'totalSales'    => number_format($totalSales, 2, '.', ','),
            'totalOrders'   => $totalOrders,
            'totalPaidOrders' => $totalPaidOrders,
            'totalDeliverdOrders' => $totalDeliverdOrders,
            'totalProduct'  => $totalProduct,
            'totalUser' => $totalUser,
            'yearGraph'     => $ordersCountPerMonth
        ];
        return response()->json($data);
    }
    public function uploadHomeImage(Request $request){
        
        $file = $request->file('file');
     
        $path = $request->file->store(
            'banner'
        );
        return response()->json([
            'url' => asset($path),
            'name' => $file->getClientOriginalName(),
        ]);
    }
}
