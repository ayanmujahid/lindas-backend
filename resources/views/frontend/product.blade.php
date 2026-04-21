@extends ('layouts.main')
@section('content')

<section class="cart-banner shop-banner product-banner">
    <div class="container">
        <div class="cart-banner-text" data-aos="fade-up" data-aos-duration="1000">
            <h4>Pick Perfection</h4>
            <h1>And Be Bold! </h1>
        </div>
    </div>
</section>
@php
    if(isset($defaltSelection) && $defaltSelection && !empty($defaltSelection)) {
        $img_urls = json_decode($defaltSelection->images);
		$unit_price = $defaltSelection->price;
    } 
	else {
		$img_urls = array($product->image_url);
		$unit_price = $product->price;
    }
@endphp
<style>
    .size-table-row {
    font-size: 20px;
    border: 1px solid #80808099;
    transition: all 0.9s;
    display:inline-block;
    margin: 10px;
    width:auto;
    padding: 0px 10px;
    
}
.size-table-row.active {
    background: #2d318d;
    color: white;
    position: relative;
}
.size-table-row.active button{
    color:white;
}
table {
    border-collapse: collapse;
}

td[colspan="2"] {
    /* grid-column: span 2; */
}

td {
    /* border: 1px solid black;  Add border lines */
    padding: 5px
}
tr.size-table-row:hover {
    background:#2d318d;
}
tr.size-table-row:hover button{
    color:white;
}
.descriptionn {
    font-size: 18px;
}
.descriptionn  table{
 width:100%;
}
.descriptionn  table tr td{
    padding: 15px !important;
}
.descriptionn h2 {
    color: #00000078;
    font-family: 'Montserrat';
    font-weight: 400;
    font-size: clamp(12px, 4vw, 17px);
}

</style>
<section class="single-product">                       
<div class="container">
    <div class="row no-gutters">
        <div class="col-md-12">  <span class="font-weight-bold">{{$product->product_name}}</span></div>
        <div class="col-md-6">
            <div class="card">
                <div class="main">
                  <div class="slider slider-for">
					@foreach($img_urls as $img_url)
						<div><img src="{{$img_url}}" /></div>
					@endforeach
                  </div>
                  <div class="slider slider-nav">
				  	@foreach($img_urls as $img_url)
						<div><img src="{{$img_url}}" /></div>
					@endforeach
                  </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 px-5">
            <div class="price-star d-flex justify-content-between">
                <div class="flexxx">
                    <h4 class="font-weight-bold total-price">${{$unit_price}}</h4>
                    <!-- <h5>$199.99</h5>
                    <span class="on-sale">ON SALE</span> -->
                </div>
                <div class="d-flex flex-row align-items-center">
                    @php
                        $averageRating = $product->reviews_avg(); // Get the rounded average rating
                        $fullStars = floor($averageRating); // Number of full stars
                        $halfStar = ($averageRating - $fullStars >= 0.25 && $averageRating - $fullStars <= 0.75) ? 1 : 0; // Check if there should be a half star
                        $emptyStars = 5 - $fullStars - $halfStar; // Remaining stars are empty
                    @endphp
                    <div class="p-ratings">
                        @for ($i = 0; $i < $fullStars; $i++)
                            <i class="fa-solid fa-star"></i>
                        @endfor

                        @if ($halfStar)
                            <i class="fa-solid fa-star-half-stroke"></i>
                        @endif

                        @for ($i = 0; $i < $emptyStars; $i++)
                            <i class="fa-regular fa-star"></i> <!-- Assuming you use a different class for empty stars -->
                        @endfor
                    </div>
                    <span class="ml-1">{{ number_format($averageRating, 1) }} / 5.0 <b>({{ count($reviews) }})</b></span>
                </div>
            </div>
            <div class="all-sizes">
                <div class="flex-sizes">
                    @if($defaltSelection)
                        @php
                        $currentActives = [];
                        @endphp
                        @foreach($options as $optionk=>$option)
                        @php
                        $addtionalHtml = '';
                        $additionalPrice = '';
                        @endphp
                        <div class="list-item" id="selectionContext{{$loop->index}}">
                            <div class="list-heading">
                                <!-- <h5><span>Step {{($loop->iteration+1)}}</span><strong class="orangeClr">Select
                                        {{ucwords($option->label)}}</strong></h5> -->
                            </div>
                            <div class="list-content">
                                <div class="material-price-table">
                                    <table id="sizeTable" style="font-size:20px">
                                        <thead>
                                            <tr>
                                                <th>{{ucwords($option->label)}} : </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($option->option_values as $val)
                                            @if(!$loop->parent->last)
                                            @php
                                            if($defaltSelection->variation_values()->where('product_option_value_id',
                                            $val->id)->count()>0){
                                            $currentActives[] = $val->id;
                                            }
                                            @endphp
                                            @else
                                            @php
                                            $valueAddedPrice =
                                            $product->variationoptions()->whereIn('product_option_value_id',
                                            [...$currentActives, $val->id])
                                            ->groupBy('product_variation_id')->select('product_variation_id',
                                            \Illuminate\Support\Facades\DB::raw('COUNT(product_variation_options.id) as
                                            tt_count'))
                                            ->having('tt_count','=',count([...$currentActives, $val->id]))->first();
                                            if($valueAddedPrice){
                                            $variation =
                                            \App\Models\ProductVariation::find($valueAddedPrice->product_variation_id);
                                            @endphp
                                            <?php $additionalPrice = '<span class="price">+$'.number_format(($variation->price-$product->price), 2).'</span>'; ?>
                                            @php
                                            }
                                            @endphp
                                            @endif
    
                                            <tr class="size-table-row {{$defaltSelection->variation_values()->where('product_option_value_id', $val->id)->count()>0?'active':''}}">
                                                <td onclick="selectVariants(this)" data-name="option[{{$option->id}}]"
                                                    data-val="{{$val->id}}" class="option-renderer">
                                                    <div class="d-flex align-item-center">
                                                        <div class="form-input-label">
                                                        <button  <?=$defaltSelection->variation_values()->where('product_option_value_id',
                                                            $val->id)->count()>0?'checked':'' ?>><?php print $val->value; ?></button>
                                                            <!-- <input class="form-check-label"
                                                                <?=$defaltSelection->variation_values()->where('product_option_value_id',
                                                            $val->id)->count()>0?'checked':'' ?> type="checkbox" /> -->
                                                            
                                                            @if($val->is_image==1)
                                                                <!-- <img src="{{$val->file_url}}" /> -->
                                                                <!-- @if($val->file_url_2&&$defaltSelection->variation_values()->where('product_option_value_id',
                                                                $val->id)->count()>0)
                                                                    <?php 
                                                                        $addtionalHtml = '<div class="detail-container-2"><div class="show-popover show-popover-2">
                                                                                <img src="'.$val->file_url_2.'" />
                                                                            </div></div>'
                                                                    ?>
                                                                @endif -->
                                                            @else
                                                            @if($val->file_url_2)
                                                                <!-- <img src="{{$val->file_url_2}}" /> -->
                                                            @endif
                                                            {{--
                                                            <!-- @if($defaltSelection->variation_values()->where('product_option_value_id',
                                                            $val->id)->count()>0)
                                                                <div class="detail-container">
                                                                    <div class="show-popover">
                                                                        <h4 class="material-heading">
                                                                            <?php //print $val->value; ?>
                                                                        </h4>
                                                                        <video width="320" height="240" controls>
                                                                            <source src="{{$val->file_url}}" type="video/mp4">
                                                                            Your browser does not support the video tag.
                                                                        </video>
                                                                        @if($val->content)
                                                                        <div class="material-content">
                                                                            <?php //print $val->content; ?>
                                                                        </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            @endif -->
                                                            --}}
                                                            @endif
                                                            <?php //print $val->value; ?>
                                                        </div>
                                                        <?php //print $additionalPrice; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <?php print $addtionalHtml; ?>
                                </div>
                            </div>
                        </div>
                        <form method="GET" action="{{route('products.normal.variantcheck', $product)}}" id="variant-check">
                            @foreach($options as $option)
                            <div class="d-none">
                                <label class="select-labels">Select {{$option->label}}</label>
                                <select onchange="getVariants()" name="option[{{$option->id}}]"
                                    id="optionSelect{{$option->id}}">
                                    <option value="">Select {{$option->label}}</option>
                                    @foreach($option->option_values as $val)
                                    <option {{$defaltSelection->variation_values()->where('product_option_value_id',
                                        $val->id)->count()>0?'selected':''}} value="{{$val->id}}">{{$val->value}}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endforeach
                        </form>
                        @endforeach
                    @endif
                    <!-- @if(isset($options))
                        @foreach($options as $key => $option)
                            <h4>{{$option->label}}:</h4>
                            @if(isset($option->option_values))
                                <ul class="classic-list">
                                    @foreach($option->option_values as $option_value)
                                        <li><button>{{$option_value->value}}</button></li>
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach
                    @endif -->
                    <!-- <div class="flex-sizes">
                    <h4>Size: <button>View Size Guide</button></h4>
                    <ul>
                        <li><button>S</button></li>
                        <li><button>M</button></li>
                        <li><button>L</button></li>
                        <li><button>XL</button></li>
                        <li><button>2XL</button></li>
                        <li><button>3XL</button></li>
                        <li><button>4XL</button></li>
                    </ul>
                    </div> -->
                </div>
    
                <div class="quantity">
                    <h4>Quantity:</h4>
                    <div class="quantity-lower">
                    <div class="quantity-meter">
                        <button class="decrement">-</button>
                        <span>1</span>
                        <button class="increment">+</button>
                    </div>
                    
                    @if(isset($defaltSelection->in_stock) && $defaltSelection->in_stock == 1)            
                        @auth
                            <form method="POST" action="{{route('cart.add')}}">
                                @csrf
                                <input type="hidden" name="product_id" value="{{$product->id}}" />
                                @if(isset($defaltSelection->id))<input type="hidden" name="variation_id" value="{{$defaltSelection->id}}" />@endif
                                <input type="hidden" name="qty" id="form-qty" value="1" />
                                <!-- <button class="personalize second-personalize">Add to Cart</button> -->
                                <button><span>ADD TO CART</span><span>·</span><span class="total-price">${{$unit_price}}</span></button>
                            </form>
                        @else
                            <button class="btn" data-bs-toggle="modal" href="#exampleModalToggle" role="button"><span>ADD TO CART</span><span>·</span><span class="total-price">${{$unit_price}}</span></button>
                        @endauth
                        
                    @else
                        <button class="btn"><span>OUT OF STOCK</span></button>
                    @endif
                    </div>
                    
                </div>
                {{-- <div class="descriptionn">
                    <span></span>
                    {!! $product->description !!}
                </div> --}}
            </div>
        </div>
       
        
    </div>
    <div class="row">
        <div class="descriptionn">
            {!! $product->description !!}
        </div>
    </div>
</div>
</section>			
    @if(isset($recommended_products) && count($recommended_products) > 0)
        <section class="recommended">
            <div class="container">
                <div class="recommended-main">
                    <div class="shop-right">
                        <div class="shop-all-products productss">
                            <h3>recommended for you</h3>
                            <div class="row">
                                @foreach($recommended_products as $recomended_product)
                                    @php 
                                        if(isset($recomended_product->default_selection_variation) && $recomended_product->default_selection_variation && !empty($recomended_product->default_selection_variation)) 
                                        {
                                            $img_urls = $recomended_product->default_selection_variation->images;
                                            $img_urls = json_decode($img_urls)[0];
                                        } 
                                        else {
                                            $img_urls = $recomended_product->image_url;
                                        }
                                    @endphp
                                    <div class="col-lg-3" data-aos="zoom-in" data-aos-duration="700">
                                        <div class="shop-product-item">
                                        <a href="{{ route('product', ['slug' => $recomended_product->product_slug]) }}"> 
                                            <div class="item-img">
                                            <img src="{{$img_urls}}">
                                            </div>
                                            <div class="item-content">
                                                <h5 data-aos="fade-right" data-aos-duration="300">{{ $recomended_product->product_name }}</h5>
                                                <h6>USD ${{ $recomended_product->price }}</h6>
                                            </div>
                                        </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif


  

    <section class="product-review">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="product-title">
                        <h1>Customer Reviews  </h1>
                    </div>
                </div>
                @if(count($reviews) > 0)
                    <div class="col-lg-9">
                        @foreach ($reviews as $review)
                            <div class="all-reviews">
                                <div class="review-item">
                                    <div class="user-info">
                                        <div class="user-img">
                                            <img src="{{url('/assets/images/man.png')}}">
                                        </div>
                                        <h5>{{$review->user_name}}</h5>
                                        <p>@if($review->product_detail){{ $review->product_detail->created_at->format('M d, Y') }}@endif</p>

                                    </div>
                                    <div class="user-review">
                                        <div class="review-header">
                                            <ul class="review-sticker">
                                                @if($review->rating == 1)
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fa-regular fa-star"></i></li>
                                                    <li><i class="fa-regular fa-star"></i></li>
                                                    <li><i class="fa-regular fa-star"></i></li>
                                                    <li><i class="fa-regular fa-star"></i></li>
                                                @elseif($review->rating == 2)
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fa-regular fa-star"></i></li>
                                                    <li><i class="fa-regular fa-star"></i></li>
                                                    <li><i class="fa-regular fa-star"></i></li>
                                                @elseif($review->rating == 3)
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fa-regular fa-star"></i></li>
                                                    <li><i class="fa-regular fa-star"></i></li>
                                                @elseif($review->rating == 4)
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fa-regular fa-star"></i></li>
                                                @elseif($review->rating == 5)
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                @endif
                                            </ul>
                                        </div>
                                        <div class="review-body">
                                            <h6 class="title">{{$review->comment_heading}}</h6>
                                            <p class="review-para">{{$review->comment_text}}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>   
                @else
                    <div class="col-lg-9">
                        <div class="alert alert-primary fs-5" role="alert">
                            This product has no reviews yet.
                        </div>
                    </div>
                @endif
                @if($review_status)
                    <div class="col-lg-3">
                        <div class="rating-section">
                            <div class="rating-div">
                                <div class="rating-img">
                                {{-- <img src="https://signkings.com/assets/images/rate-2.png"> --}}
                                <img src="{{url('/assets/images/rate-2.png')}}">
                                </div>
                                <div class="rating-body">
                                    <h5>Have you bought this item?</h5>
                                    <a href="{{route('review', ['slug' => $product->product_slug])}}">WRITE A REVIEW</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                @if(count($reviews) > 5)
                <div class="col-lg-9">
                    <div class="see-button">
                        <a href="{{route('allreviews', ['slug' => $product->product_slug])}}" class="btn greener">See all Reviews</a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
  

 


@endsection
@push('js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
	function getVariants() {
        $('#variant-check')[0].submit()
    }
	function selectVariants(obj) {
        let inpName = $(obj).data('name')
        let val = $(obj).data('val')
        $('[name="' + inpName + '"]').val(val)
        getVariants();
    }

	$(document).ready(function() {
        updateTotalPrice(); // Update total price initially

        $('.increment, .decrement').click(function() {
            var quantity = parseInt($(this).siblings('span').text());
            if ($(this).hasClass('increment')) {
                quantity++;
            } else {
                quantity = Math.max(1, quantity - 1);
            }
            $(this).siblings('span').text(quantity);
			$('#form-qty').val(quantity);
            updateTotalPrice();
        });

        function updateTotalPrice() {
            var unitPrice = {{$unit_price}};
            var quantity = parseInt($('.quantity-meter span').text());
            var totalPrice = unitPrice * quantity;
            $('.total-price').text(totalPrice.toFixed(2));
        }
    });
</script>
@endpush