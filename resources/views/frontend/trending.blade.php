@extends ('layouts.main')

@section('content')
<section class="shop-banner">
	<div class="container-fluid">
		<div class="row">
            <div class="col-md-9">
                <div class="shop-right">
                    <div class="shop-all-products">
                        <div class="row" id="filtered-products">
                            @if(isset($products))
                                @foreach($products as $product)
                                    @php 
                                        if(isset($product->default_selection_variation) && $product->default_selection_variation && !empty($product->default_selection_variation)) 
                                        {
                                            $img_urls = $product->default_selection_variation->images;
                                            $img_urls = json_decode($img_urls)[0];
                                        } 
                                        else {
                                            $img_urls = $product->image_url;
                                        }
                                    @endphp
                                    <div class="col-lg-3" data-aos="zoom-in" data-aos-duration="700">
                                        <div class="shop-product-item">
                                        <a href="{{ route('product', ['slug' => $product->product_slug]) }}"> 
                                            <div class="item-img">
                                            <img src="{{$img_urls}}">
                                            </div>
                                            <div class="item-content">
                                                <h5 data-aos="fade-right" data-aos-duration="300">{{ $product->product_name }}</h5>
                                                <h6>USD ${{ $product->price }}</h6>
                                            </div>
                                        </a>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection