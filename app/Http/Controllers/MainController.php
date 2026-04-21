<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductOption;
use App\Models\ProductVariation;
use App\Models\ProductVariationOption;
use DB;
use Illuminate\Support\Str;
use Session;
use Stripe;
use Auth;
use Hash;
use App\Models\User;

use App\Models\order;
use App\Models\orderProduct;
use App\Models\ProductRating;

class MainController extends Controller
{
    public function home() {
        $setting = Setting::first();
        $settingvalue = json_decode($setting->value);
        $products = Product::where('is_active', 1)->take(8)->get();
        $featureds = Product::where('is_active', 1)->where('is_featured', 1)->take(8)->get();
        return view('frontend.index', compact('settingvalue', 'products', 'featureds'));
    }

    public function shop() {
        $products = Product::where('is_active', 1)->get();
        $categories = Category::where('is_active', 1)->get();

        $filter_options = [];
        $options = ProductOption::with('option_values')->get();
        if ($options) {
            foreach ($options as $option) {
                $label = $option->label;
                $values = $option->option_values->pluck('value')->toArray();
        
                // Add label to filter_options array
                if (!isset($filter_options[$label])) {
                    $filter_options[$label] = [];
                }
        
                // Add each value to the values array if it doesn't exist yet
                foreach ($values as $value) {
                    if (!in_array($value, $filter_options[$label])) {
                        $filter_options[$label][] = $value;
                    }
                }
            }
        }

        // dd($filter_options);
        return view('frontend.shop', compact('products', 'categories', 'filter_options'));
    }

    public function trending()
    {
        $products = Product::where('is_active', 1)->where('is_featured', 1)->take(8)->get();
        return view('frontend.trending', compact('products'));
    }
    
    public function product($slug) 
    {
        $product = Product::where('is_active', 1)->where('product_slug', $slug)->first();
        $reviews = ProductRating::where('status', 1)->where('product_id', $product->id)->take(5)->get();
        $isUserOrderedProduct = '';
        // if(!empty(Auth()->user())){
        //     $productID = $product->id;
        //     $isUserOrderedProduct = Order::where('user_id', Auth()->user()->id)
        //     ->whereHas('orderProducts', function ($query) use ($productID) {
        //         $query->where('product_id', $productID);
        //     })
        //     ->with('orderProducts')
        //     ->get();
        // }
        $review_status = false;
        if(Auth::check()){
            $user = Auth::user();
            $review_response = $user->enable_review($slug);
            $review_status = $review_response['status'];
        }

        $recommended_products = [];
        if(isset($product->other_selections)){
            $otherSelections = json_decode($product->other_selections, true); // Convert JSON string to array
            $recommended_products = Product::whereIn('id', $otherSelections)->get();
        }

        $options = [];
        $defaltSelection = [];
        if($product->type == 1){
            $options = ProductOption::where('product_id', $product->id)->orderBy('id')->get();
            $defaltSelection = ProductVariation::where('product_id', $product->id)->where('is_default',1)->first();
            if(!empty($_GET['variation_id'])){
                $defaltSelection = ProductVariation::find($_GET['variation_id']);
            }
        }

        return view('frontend.product', compact('product', 'recommended_products', 'options', 'defaltSelection', 'isUserOrderedProduct', 'reviews', 'review_status'));
    }
    public function normalProductVariantCheck(Product $product){
        $vals = [];
        $query = ProductVariationOption::where('product_id', $product->id);
        foreach($_GET['option'] as $opt){
            $vals[] = $opt;
        }
        $query = $query->whereIn('product_option_value_id',$vals);
        $data = $query->groupBy('product_variation_id')->select('product_variation_id', DB::raw('COUNT(product_variation_options.id) as tt_count'))
        ->having('tt_count','=',count($_GET['option']))->first();
        if($data){
            return redirect()->route('product',[$product->product_slug, 'variation_id'=> $data->product_variation_id,'#selectionContext0']);
        }
        return redirect()->back();
    }

    public function cartAddNormal(Request $request){
        $cart = [];
        $random = Str::random(40);
        if($request->session()->has('cart')){
            $cart = $request->session()->get('cart');
        }
       
        $cartId = $random;
        $customProduct = Product::find($request->product_id);

        $price = $customProduct->price;
        $image = $customProduct->image_url;
        if(isset($request->variation_id)){
            $variation_product = ProductVariation::find($request->variation_id);
            $img_urls = json_decode($variation_product->images);
            $price = $variation_product->price;
            $image = $img_urls[0];
        }
        $cart['products'][$cartId] = [
            'qty' => $request->qty,
            'product_id' => $request->product_id,
            'variation_id' => (isset($request->variation_id)?$request->variation_id:0),
            'is_variant' => (isset($request->variation_id)?true:false),
            'product' => $customProduct,
            'image' => $image,
            'price' => $price,
        ];
        $request->session()->put('cart', $cart);
        $request->session()->flash('cart_msg', 'Product has been Added to Cart');
        // return redirect()->back();
        return redirect()->route('cart.index');
    }

    public function cart() {
        $cart = [];
        if(Session::has('cart')){
            $cart = Session::get('cart');
        }
        dd($cart);
        return view('frontend.cart', compact('cart'));
    }

    public function cartUpdateQty(Request $request, $key) 
    {
        // Retrieve the current cart items from the session
        $cart = $request->session()->get('cart', []);
        // Check if the item exists in the cart
        if (isset($cart['products'][$key])) {
           
            // Update the quantity for the specified item
            $cart['products'][$key]['qty'] = $request->qty_value;
            // dd($request->qty_value);
            // Update the cart data in the session
            $request->session()->put('cart', $cart);

            // Redirect back to the cart page with a success message
            return redirect()->route('cart.index')->with('success', 'Cart updated successfully.');
        }
    }

    public function filter_shop(Request $request)
    {
        $products = [];
        $sizes = $request->sizeValues ? json_decode($request->sizeValues) : [];
        $colors = $request->colorValues ? json_decode($request->colorValues) : [];
        $categories = $request->categoryValues ? json_decode($request->categoryValues) : [];

        
        if (!empty($categories)) {
            $productsQuery = Product::whereHas('categories', function ($query) use ($categories) {
                $query->whereIn('categories.slug', $categories); 
            });
        } else {
            // If $categories array is empty, retrieve products with 'is_active' = 1
            $productsQuery = Product::where('is_active', 1);
        }
       
        $filter_product = [];
        if (!empty($sizes) || !empty($colors)) 
        {
            $products =  $productsQuery->where('type', 1)->get();
            if(!empty($sizes)){
                foreach ($products as $product) {
                    $options = ProductOption::where('product_id', $product->id)
                        ->whereIn('label', ['size', 'sizes', 'Size', 'Sizes'])
                        ->whereHas('option_values', function ($query) use ($sizes) {
                            $query->whereIn('value', $sizes);
                        })
                        ->exists();

                    if ($options) {
                        $filter_product[] = $product;
                    }
                }
            }

            if(!empty($colors)){
                foreach ($products as $product) {
                    $options = ProductOption::where('product_id', $product->id)
                        ->whereIn('label', ['color', 'colors', 'Color', 'Colors'])
                        ->whereHas('option_values', function ($query) use ($colors) {
                            $query->whereIn('value', $colors);
                        })
                        ->exists();

                    if ($options) {
                        $filter_product[] = $product;
                    }
                }
            }
            $filter_product = array_unique($filter_product);
        }
        else
        {
            $filter_product = $productsQuery->get();
        }

        
        $products = $filter_product;
        
        return response()->json(['status' => true, 'data' => $products]);
    }

    public function filter_shop2(Request $request)
    {
        $products = [];
        $dataValues = $request->dataValues ? json_decode($request->dataValues) : [];
        $categories = $request->categoryValues ? json_decode($request->categoryValues) : [];
        
        if (!empty($categories)) {
            $productsQuery = Product::whereHas('categories', function ($query) use ($categories) {
                $query->whereIn('categories.slug', $categories); 
            });
        } else {
            // If $categories array is empty, retrieve products with 'is_active' = 1
            $productsQuery = Product::where('is_active', 1);
        }
       
        $filter_product = [];
        if (!empty($dataValues)) {
            $products =  $productsQuery->where('type', 1)->get();
            foreach ($dataValues as $value) {
                $label = $value->label;
                $val = $value->value;
                foreach ($products as $product) {
                    $options = ProductOption::where('product_id', $product->id)
                        ->where('label', $label)
                        ->whereHas('option_values', function ($query) use ($val) {
                            $query->where('value', $val);
                        })
                        ->exists();
        
                    if ($options) {
                        $filter_product[] = $product;
                    }
                }
            }
            $filter_product = array_unique($filter_product);
        }
        else
        {
            $filter_product = $productsQuery->get();
        }
        $products = $filter_product;
        
        return response()->json(['status' => true, 'data' => $products]);
    }

    public function cartdeleteproduct(Request $request, $cart_key)
    {
        $cart = $request->session()->get('cart', []);
        if (isset($cart['products'][$cart_key])) {
            unset($cart['products'][$cart_key]);
            $request->session()->put('cart', $cart);
            return response()->json(['status' => true]);
        }
    }

    public function checkout(Request $request) 
    {
        $cart = $request->session()->get('cart', []);
       
        if($request->shippingValue){
            if($request->shippingValue == 'free'){
                $cart['shipping'] = 0;
            } 
            else{
                $cart['shipping'] = $request->shippingValue;
            }
            $request->session()->put('cart', $cart);
        } 
        else{
            if(isset($cart) && isset($cart['shipping']) && isset($cart['products'])){

            } 
            else
            {
                return redirect()->route('cart.index');
            }
        }
        
        
        return view('frontend.checkout', compact('cart'));
    }

    public function order(Request $request)
    {
        $this->validate($request,[
            'shipping_first_name'=>'string|required|max:50',
            'shipping_last_name'=>'string|required|max:50',
            'shipping_email'=>'string|required|max:100',
            'shipping_phone'=>'required|max:20',
            'shipping_country'=>'string|required|max:50',
            'shipping_city'=>'string|required|max:50',
            'shipping_state'=>'string|required|max:50',
            'shipping_postal'=>'string|required|max:50',
            'shipping_address'=>'string|required|max:50',
            'resident_type' => 'string|required|max:50',
        ]);

        $cart = $request->session()->get('cart');
        $cart_total_price = 0;
        $quantity = 0;
        if(isset($cart) && isset($cart['products']))
        {
            foreach($cart['products'] as $each_cart)
            {
                $cart_total_price = $cart_total_price + ($each_cart['price'] * $each_cart['qty']);
                $quantity = $quantity + $each_cart['qty'];
            }
        } 
        else{
            return redirect()->back();
        }

        $shipping = $cart['shipping'];
        $total_price = $shipping + $cart_total_price;

        $order = new Order();

        do {
            $orderNumber = random_int(1000000, 9999999);;
        } while (Order::where('order_number', $orderNumber)->exists());
        $order->order_number = $orderNumber;
        $order->sub_total = $cart_total_price;
        $order->total_amount = $total_price;
        $order->quantity = $quantity;
        $order->payment_method = 'stripe';
        $order->payment_status = 'unpaid';

        $order->first_name = $request->shipping_first_name;
        $order->last_name = $request->shipping_last_name;
        $order->email = $request->shipping_email;
        $order->company = $request->shipping_company;
        $order->country = $request->shipping_country;
        $order->address1 = $request->shipping_address;
        $order->address2 = $request->shipping_address1;
        $order->city = $request->shipping_city;
        $order->state = $request->shipping_state;
        $order->post_code = $request->shipping_postal;
        $order->post_code2 = $request->shipping_postal2;
        $order->phone = $request->shipping_phone;
        $order->ext = $request->shipping_ext;

        $order->shipping = $request->shipping_price;

        $order->resident_type = $request->resident_type;

        $order->user_id = auth()->user()->id;

        if($order->save())
        {
            foreach($cart['products'] as $each_cart)
            {
                $cart_total_price = $cart_total_price + ($each_cart['price'] * $each_cart['qty']);
                $quantity = $quantity + $each_cart['qty'];

                $variational_data = [];
                if($each_cart && isset($each_cart['is_variant'])){
                    if($each_cart['is_variant'] == true)
                    {
                        $variationValueRows = $each_cart['product']->variationoptions()->where('product_variation_id', $each_cart['variation_id'])->get();
                        $variation = $each_cart['product']->variations()->where('id', $each_cart['variation_id'])->first();
                        if($variationValueRows){
                            foreach($variationValueRows as $variationValueRow){
                                $variational_data += [$variationValueRow->optionvalue->product_option->label => $variationValueRow->optionvalue->value];
                            }
                        }
                        if($variation && $variation->part_number){
                            $variational_data += ['Part #' => $variation->part_number];
                        }

                        if($variation && $variation->shape){
                            $variational_data += ['Shape' => $variation->shape];
                        }
                    }
                }
                
                $save_product_detail = null;
                $save_product_name = null;
                if($each_cart['product']){
                    $save_product_name = $each_cart['product']->product_name;
                    $save_product_detail = json_encode($each_cart['product']);
                }

                OrderProduct::create([
                    'order_id' => $order->id,
                    'product_id' => $each_cart['product']['id'],
                    'price' => $each_cart['price'],
                    'quantity' => $each_cart['qty'],
                    'total' => ($each_cart['price'] * $each_cart['qty']),
                    'image' => $each_cart['image'] ?? 0,
                    'is_variant' => $each_cart['is_variant'] ?? 0,
                    'variant' => !empty($variational_data) ? json_encode($variational_data) : null,
                    'product_name' => $save_product_name,
                    'product_detail' => $save_product_detail
                ]);
            }
            // dd('done');
            return redirect()->route('payment-link-ui', ['order_number' => $order->order_number]);
        }
    }

    public function payment_now_ui($order_number) 
    {
        $order = Order::where('order_number', $order_number)->where('payment_status', 'unpaid')->first();
        if($order){
            $get_product_detail = OrderProduct::where('order_id', $order->id)->get();
            $create_array = [];
            foreach($get_product_detail as $key => $product_detail){
                $create_array[$key] = [
                    'price_data' => [
                        'currency' => 'USD',
                        'product_data' => [
                            'name' => $product_detail->product_name,
                            'images' => [$product_detail->image],
                        ],
                        'unit_amount' => round($product_detail->price * 100),
                    ],
                    'quantity' => $product_detail->quantity,
                ];
            }
            
            Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
            $session = Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [
                    [
                        'price_data' => [
                            'currency' => 'USD',
                            'product_data' => [
                                'name' => 'order price', 
                            ],
                            'unit_amount' => $order->total_amount * 100,
                        ],
                        'quantity' => 1,
                    ],
                ],
                'mode' => 'payment',
                'success_url' => route('payment.thankyou', ['order_number' => $order->order_number]),
                'cancel_url' => route('pay.index_error', ['order_number' => $order->order_number])
            ]);
            $order->payment_transaction_id = $session->id;
            $order->save();
            return redirect()->away($session->url);
        } 
        else
        {
            return redirect('/');
        }
    }

    public function thankyou($order_number) 
    {
        $order = Order::where('order_number', $order_number)->first();
        if($order){
            if($order->payment_transaction_id)
            {
                // $stripe = new Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
                $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

                $checkout = $stripe->checkout->sessions->retrieve($order->payment_transaction_id, []);
                if(isset($checkout->payment_status)){
                    if($checkout->payment_status=='paid'){
                        $order->payment_status = 'paid';
                        $order->save();

                        Session::flash('success', 'Payment successful!');
                        Session::forget('cart');
                        
                        try {
                            $user = User::find($order->user_id);
                            // Mail::to('orders@signkings.com')->send(new MarkupMail($user->id, $order->order_number));
                            // Mail::to($user->email)->send(new OrderSubmit($user->id, $order->order_number));
                        } catch (\Exception $e) {
                            
                        }
                        return view('frontend.payment.thankyou');
                        return redirect('/')->with('payment_success', 'Payment successful!');
                    }
                    else{
                        return view('payment')->with('total', $order->total_amount)->with('order_number', $order->order_number);
                    }
                }
            }
            else
            {
                return redirect('/');
            }
        } 
        else{
            return redirect('/');
        }
    }

    public function index_error($order_number) 
    {
        $order = Order::where('order_number', $order_number)->where('payment_status', 'unpaid')->first();
        if($order)
        {
            return view('payment')->with('total', $order->total_amount)->with('order_number', $order->order_number)->with('pay_error', 'Payment Failed');
        } 
        else
        {
            return redirect('/');
        }
    }
    
    // Profiles functions Start //
    public function profile()
    {
        $user = auth()->user();
        return view('frontend.profile')->with('user',$user);
    }
    public function profileUpdate(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:3|max:48',
            'phone' => 'required|string|min:3|max:48',
        ]);

        // Get only the specified fields from the request
        $userData = $request->only('name', 'phone');

        // Find the user by ID
        $user = Auth::user(); // This is where get Auth user;

        $user->update($userData);

        return redirect()->back()->with('success_profileinfo', 'User information updated successfully');
    }
    public function changepassword(Request $request)
    {
         // Validate the request data
        $request->validate([
            'old_password' => 'required|string',
            'new_password' => 'required|string|min:8|different:old_password|confirmed',
        ]);

        // Get the authenticated user
        $user = Auth::user();

        // Check if the old password matches the user's current password
        if (!Hash::check($request->input('old_password'), $user->password)) {
            return redirect()->back()->with('error', 'Old password is incorrect');
        }

        // Update the user's password
        $user->update([
            'password' => Hash::make($request->input('new_password')),
        ]);

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Password updated successfully');
    }
     // Profiles functions End //



     //Search
    public function search(Request $request)
    {
        $products = Product::where('is_active', 1)
        ->where('product_name', 'like', '%' . $request->search . '%')
        ->get();
        return view('frontend.search', compact('products'));
    }
    
}
