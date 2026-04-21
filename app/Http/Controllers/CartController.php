<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
use Illuminate\Support\Facades\Gate;
use App\Repositories\{ListRepository, FileRepository};
use App\Http\Resources\ProductResource;
use App\Models\ProductOption;
use App\Models\ProductOptionValue;
use App\Models\ProductVariation;
use App\Models\ProductVariationOption;
use App\Models\ShippingClass;
use App\Models\Category;
use Illuminate\Support\Str;
use Log;
use Session;

class CartController extends Controller
{
    protected $listRep;
    protected $file;
    public function __construct(ListRepository $listRep, FileRepository $file)
    {
        $this->listRep = $listRep;
        $this->file = $file;
        $this->listRep->bindModel(Product::class);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */




     public function cartAPI(Request $request)
     {
         try {
             \Log::info('Cart API Payload:', $request->all());
     
             $request->validate([
                 'product_id' => 'required|exists:products,id',
                 'qty' => 'required|integer|min:1',
                 'variation_id' => 'nullable|exists:product_variations,id',
             ]);
     
             $cart = $request->session()->get('cart', []);
             $customProduct = Product::find($request->product_id);
     
             $price = $customProduct->price;
             $image = $customProduct->image_url;
     
             if ($request->variation_id) {
                 $variation_product = ProductVariation::find($request->variation_id);
                 $img_urls = json_decode($variation_product->images);
                 $price = $variation_product->price;
                 $image = $img_urls[0];
             }
     
             $exists = false;
             foreach ($cart['products'] ?? [] as $id => $item) {
                 if ($item['product_id'] === $request->product_id && $item['variation_id'] === ($request->variation_id ?? 0)) {
                     $cart['products'][$id]['qty'] += $request->qty;
                     $exists = true;
                     break;
                 }
             }
     
             if (!$exists) {
                 $cartId = Str::random(40);
                 $cart['products'][$cartId] = [
                     'qty' => $request->qty,
                     'product_id' => $request->product_id,
                     'variation_id' => $request->variation_id ?? 0,
                     'is_variant' => isset($request->variation_id),
                     'product' => [
                         'id' => $customProduct->id,
                         'name' => $customProduct->product_name,
                     ],
                     'image' => $image,
                     'price' => $price,
                 ];
             }
     
             \Log::info('Cart Data After Update:', $cart); // Log session data after update
             $request->session()->put('cart', $cart);
     
             return response()->json([
                 'cart' => $cart,
                 'message' => 'Product has been added to the cart.',
             ]);
         } catch (\Illuminate\Validation\ValidationException $e) {
             return response()->json(['errors' => $e->errors()], 422);
         } catch (\Exception $e) {
             \Log::error('Cart API Error: ' . $e->getMessage());
             return response()->json([
                 'message' => 'An error occurred while adding the product to the cart.',
             ], 500);
         }
     }
     

     public function show_cart(Request $request)
     {
        try {
            // Retrieve the cart data from the session
            $cart = $request->session()->get('cart', []);
    
            // Log the cart data for debugging purposes
            \Log::info('Cart Data:', $cart);
    
            return response()->json([
                'cart' => $cart,
                'message' => 'Cart data retrieved successfully.',
            ]);
        } catch (\Exception $e) {
            \Log::error('Show Cart API Error: ' . $e->getMessage());
            return response()->json([
                'message' => 'An error occurred while retrieving the cart data.',
            ], 500);
        }
    }

     
}
