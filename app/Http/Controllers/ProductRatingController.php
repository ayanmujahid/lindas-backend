<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use App\Models\ProductRating;
use App\Models\Product;
use App\Http\Resources\RatingResource;
use App\Repositories\{ListRepository};
use Illuminate\Support\Facades\Validator;

class ProductRatingController extends Controller
{
    protected $listRep;
    public function __construct(ListRepository $listRep)
    {
        $this->listRep = $listRep;
        $this->listRep->bindModel(ProductRating::class);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function product_review($slug) 
    {
        if(!Auth::user()){
            return redirect()->back();
        }

        $user = Auth::user();
        $review_status = $user->enable_review($slug, 0);
        if($review_status['status'] == true)
        {
            // return view('review.review')->with('order_product', $review_status['data'])->with('is_custom', 0);
            return view('review.review')->with('order_product', $review_status['data']);
        }
        return redirect()->back();
    }

    public function store_review(Request $request)
    {
        $user = Auth::user();
        if(!$user)
        {
            return redirect()->back();
        }

        $validator = Validator::make($request->all(), [
            'product_id' => 'required',
            'orderproduct_id' => 'required',
            'heading' => 'required|max:100',
            'text' => 'required|min:1|max:1000',
            'rating' => 'required|numeric|min:1|max:5', // Assuming rating should be between 1 and 5
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        // dd($request);
        
        $product =ProductRating::create([
            'user_id' => $user->id,
            'orderproduct_id' => $request->orderproduct_id,
            'product_id' => $request->product_id,
            'comment_heading' => $request->heading,
            'comment_text' => $request->text,
            'rating' => $request->rating,
            'user_name' => $user->name,
        ]);
        
        return redirect()->back()->with('success_message', 'Review submitted successfully.');
    }

    // for normal product
    public function allproduct_review($slug) 
    {
        //for product review
        $review_status = false;
        if(Auth::check()){
            $user = Auth::user();
            $is_custom_pro = 0;
            $review_response = $user->enable_review($slug, $is_custom_pro);
            $review_status = $review_response['status'];
        }
        $product = Product::where('product_slug', $slug)->first();
        return view('review.all_reviews')->with('product', $product)->with('review_status', $review_status );
    }

    public function index()
    {
        $query = $this->listRep->listFilteredQuery(['id', 'user_name', 'comment_heading', 'comment_text', 'rating'])
        ->select('product_ratings.*');

        if(isset($_GET['perpage'])&&intval($_GET['perpage'])>0){
            $query=$query->paginate($_GET['perpage']);
        }else{
            $query=$query->get();
        }
        return RatingResource::collection($query);
    }

    public function destroy($id)
    {
        ProductRating::find($id)->delete();
        return response()->json(null, 204);
    }

    public function deleteall(Request $request)
    {
        $idsArray = $request->all();
        $reviews = ProductRating::whereIn('id', $idsArray)->delete();
        return response()->json(['status'=>true, 'reviews'=>$reviews]);
    }
}
