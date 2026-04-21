@extends ('layouts.main')
@section('content')
    
<section class="banner">
	<div class="container-fluid">
		<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
		  <div class="carousel-indicators">
		    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
		    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
		    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
		  </div>
		  <div class="carousel-inner">
		    <div class="carousel-item active">
				<div class="banner-content" data-aos="fade-up" data-aos-duration="1000">
					<h5 >Embrace the Exquisite</h5>
						<h1>Purple<br>collection</h1>
						<p>Discover the joy of dressing up, no matter your age. Embrace the trends, celebrate your individuality, and share your love of fashion with a clothing shop online!</p>
						<a class="hover-bg" href="{{route('shop')}}">Scroll Our Collection</a>
				</div>
		    </div>
		    <div class="carousel-item">
		     	<div class="banner-content">
					<h5>Embrace the Exquisite</h5>
					<h1>Purple<br>collection</h1>
					<p>Discover the joy of dressing up, no matter your age. Embrace the trends, celebrate your individuality, and share your love of fashion with a clothing shop online!</p>
					<a class="hover-bg" href="{{route('shop')}}">Scroll Our Collection</a>
				</div>
		    </div>
		    <div class="carousel-item">
		     	<div class="banner-content">
					<h5>Embrace the Exquisite</h5>
					<h1>Purple<br>collection</h1>
					<p>Discover the joy of dressing up, no matter your age. Embrace the trends, celebrate your individuality, and share your love of fashion with a clothing shop online!</p>
					<a class="hover-bg" href="{{route('shop')}}">Scroll Our Collection</a>
				</div>
		    </div>
		  </div>
		  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
		    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
		    <span class="visually-hidden">Previous</span>
		  </button>
		  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
		    <span class="carousel-control-next-icon" aria-hidden="true"></span>
		    <span class="visually-hidden">Next</span>
		  </button>
		</div>
	</div>
	<div class="products">
		@if(isset($settingvalue) && $settingvalue->slider_items)
			@php 
				$slider_items =	json_decode($settingvalue->slider_items);
			@endphp
			@foreach($slider_items as $slider_item)
				<a href="{{ url($slider_item->link) }}">
					<div class="products-inner">
						<button data-aos="fade-left" data-aos-duration="1500">
							<img src="{{ $slider_item->homeimageurl }}">
						</button>
					</div>
				</a>
			@endforeach
		@endif
	</div>
</section>



<section class="cta-products">
	<div class="container-fluid">
		<div class="cta-products-inner">
			@if(isset($settingvalue) && $settingvalue->horizontal_items)
				@php 
					$horizontal_items =	json_decode($settingvalue->horizontal_items);
				@endphp
				@foreach($horizontal_items as $horizontal_item)
				<a href="{{ url($horizontal_item->link) }}" class="cta-products-card-link">
					<div class="cta-products-card" data-aos="fade-up" data-aos-duration="1000">
						<img src="{{ $horizontal_item->homeimageurl }}">
						<h5>{{ $horizontal_item->text }}</h5>
					</div>
				</a>
				@endforeach
			@endif
		</div>
	</div>
</section>



<section class="girl" id="girlSection">
	<div class="container">
		<div class="girl-inner">
			<h4 data-aos="fade-down" data-aos-duration="1500">Must- Haves For 2024</h4>
			<h3 data-aos="zoom-in" data-aos-duration="1000">Flex Your Style By Weaving Confidence In Every Outfit You Wear</h3>
			<a class="hover-bg-tr" data-aos="fade-up" data-aos-duration="1500" href="{{route('shop')}}">Find Your Fit</a>
		</div>
	</div>
</section>



<section class="categories">
	<div class="container-fluid">
		<div class="row">
			@if(isset($settingvalue) && $settingvalue->mid_items)
				@php 
					$mid_items = json_decode($settingvalue->mid_items);
				@endphp
				@foreach($mid_items as $mid_item)
					<div class="col-md-4">
						<a href="{{url($mid_item->link)}}" >
							<div class="categories-card" data-aos="fade-left" data-aos-duration="1200">
								<img src="{{ $mid_item->homeimageurl }}">
								<h5>{{ $mid_item->text }}</h5>
							</div>
						</a>
					</div>
				@endforeach
			@endif
		</div>
	</div>
</section>


<section class="girl two"id="girlSection" >
	<div class="container">
		<div class="girl-inner">
			<h3 data-aos="fade-down" data-aos-duration="1500">Slide In Your New Look And Steal The Spotlight</h3>
			<a class="hover-bg-tr" data-aos="fade-up" data-aos-duration="1500" href="{{route('shop')}}">Grab The Latest</a>
		</div>
	</div>
</section>



<!-- <section class="trending-shoes">
	<div class="container">
		<div class="bdr">
			<div class="trending-shoes-title">
				<h3 data-aos="fade-down" data-aos-duration="500">TRENDING SHOES</h3>
			</div>

			<div class="trending-shoes-inner">
				<div class="row">
					<div class="col-md-3">
						<div class="trending-shoes-card">
							<img data-aos="fade-up" data-aos-duration="700" src="{{url('assets/images/trending-1.png')}}">
							<a class="add-cart" href="cart.php"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</a>
						</div>
						<a class="box" data-aos="fade-right" data-aos-duration="300" href="cart.php">SHOP ALL SHOES</a>
						
					</div>

					<div class="col-md-3">
						<div class="trending-shoes-card">
							<img data-aos="fade-down" data-aos-duration="700" src="{{url('assets/images/trending-2.png')}}">
							<a class="add-cart" href="cart.php"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</a>
						</div>
						<a class="box" data-aos="fade-right" data-aos-duration="300" href="cart.php">SHOP HEELS</a>
					</div>

					<div class="col-md-3">
						<div class="trending-shoes-card">
							<img data-aos="fade-up" data-aos-duration="700" src="{{url('assets/images/trending-3.png')}}">
							<a class="add-cart" href="cart.php"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</a>
						</div>
						<a class="box" data-aos="fade-right" data-aos-duration="300" href="cart.php">SHOP SLIDES</a>
					</div>

					<div class="col-md-3">
						<div class="trending-shoes-card">
							<img data-aos="fade-down" data-aos-duration="700" src="{{url('assets/images/trending-4.png')}}">
							<a class="add-cart" href="cart.php"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</a>
						</div>
						<a class="box" data-aos="fade-right" data-aos-duration="300" href="cart.php">SHOP BOOTS</a>
					</div>
				</div>
			</div>
			<div class="divider"></div>
		</div>
	</div>
</section> -->
@if(isset($featureds) && count($featureds) > 0)
<section class="trending-shoes">
	<div class="container">
		<div class="bdr">
			<div class="trending-shoes-title">
				<h3 data-aos="fade-down" data-aos-duration="500">TRENDING PRODUCTS</h3>
			</div>
			<div class="trending-shoes-inner">
				<div class="row justify-content-center">
					@foreach($featureds as $feature)
						@php 
							if(isset($feature->default_selection_variation) && $feature->default_selection_variation && !empty($feature->default_selection_variation)) 
							{
								$img_urls = $feature->default_selection_variation->images;
								$img_urls = json_decode($img_urls)[0];
							} 
							else {
								$img_urls = $feature->image_url;
							}
						@endphp
						<div class="col-md-3">
							<div class="trending-shoes-card">
							<a href="{{ route('product', ['slug' => $feature->product_slug]) }}"><img data-aos="fade-up" data-aos-duration="700" src="{{$img_urls}}"></a>
								<!-- <a class="add-cart" href="cart.php"><i class="fa-solid fa-cart-shopping"></i>Add to Cart</a> -->
							</div>
							<a class="box" data-aos="fade-right" data-aos-duration="300" href="{{ route('product', ['slug' => $feature->product_slug]) }}">{{strtoupper($feature->product_name)}}</a>
						</div>
					@endforeach
				</div>
			</div>
			<div class="divider"></div>
		</div>
	</div>
</section>
@endif


<section class="girl three" id="girlSection">
	<div class="container">
		<div class="girl-inner">
			<h3 data-aos="fade-right" data-aos-duration="1200">50-60%<br> OFF SALE</h3>
			<a class="hover-bg-tr" data-aos="fade-right" data-aos-duration="1000" href="{{route('shop')}}">SHOP NOW</a>
		</div>
	</div>
</section>

<section class="trending-shoes shop-latest">
	<div class="container">
		<div class="bdr">
			<div class="trending-shoes-title">
				<h3 data-aos="fade-down" data-aos-duration="500">shop the latest</h3>
			</div>

			<div class="trending-shoes-inner">
				<div class="row justify-content-evenly">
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
							<div class="col-md-3">
								<div class="trending-shoes-card">
									<a href="{{ route('product', ['slug' => $product->product_slug]) }}">
									<div class="trending-img">
									    <img data-aos="fade-up" data-aos-duration="700" src="{{ $img_urls }}">
									</div>
									<div class="trending-content">
										<h5 data-aos="fade-right" data-aos-duration="300">{{ $product->product_name }}</h5>
								        <h6>USD ${{ $product->price }}</h6>
							        </div>
									</a>
								</div>
							</div>
						@endforeach
					@endif
				</div>
				<div class="view-more">
					<a class="hover-bg-tr" data-aos="zoom-in" data-aos-duration="1500" href="{{ route('shop') }}">View more</a>
				</div>
			</div>
			<div class="divider"></div>
		</div>

	</div>
</section>
@endsection



                                                           