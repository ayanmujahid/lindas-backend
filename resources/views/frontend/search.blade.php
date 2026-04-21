@extends ('layouts.main')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
input[type="checkbox"] {
  display: none; /* Hide the default radio button */
}

input[type="checkbox"] + label:before {
  content: ''; /* Empty content */
  display: inline-block;
  width: 1.5em;
  height: 1.5em;
  /* border-radius: 50%; */
  border: 1px solid #999;
  text-align: center;
  line-height: 1em;
  margin-right: 0.5em;
}

input[type="checkbox"] + label {
	display:flex
}

input[type="checkbox"]:checked + label:before {
    content: "\f00c"; 
	font-family: 'Font Awesome 6 Free';
    font-size: 1em;
    padding: 3px;
    background: #2d318d;
    color: white;
	font-weight: bold;
}

input.color + label:before {
	border-radius: 50%;
}



</style>
<section class="cart-banner shop-banner">
	<div class="container">
		<div class="cart-banner-text" data-aos="fade-up" data-aos-duration="1000">
			<h4>Flaunt In Style</h4>
			<h1>With Fashioned Picks</h1>
		</div>
	</div>
</section>

<section class="shop-banner">
	<div class="container-fluid">
		<div class="row">


			<div class="col-md-12">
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
</section>

@endsection

@push('js')

<script>

	$(document).ready(function() {
		
		// When any checkbox with class "size" is clicked
		$('input[type="checkbox"]').click(function() 
		{
			var data_values = [];
			$('input[type="checkbox"].customvalue').each(function() {
				if ($(this).is(':checked')) {
					var myDataLabel = this.getAttribute('data-mylabel');
					var myDataValue = this.getAttribute('data-myvalue');

					var existingData = data_values.find(item => item.label === myDataLabel);
					if (existingData) {
						existingData.value.push(myDataValue);
					} else {
						data_values.push({ label: myDataLabel, value: [myDataValue] });
					}
				}
			});
			// console.log(data_values);
			
			var sizeValues = []; 
			var colorValues = []; 
			var categoryValues = [];

			
			$('input[type="checkbox"].size').each(function() {
				if ($(this).is(':checked')) {
					sizeValues.push($(this).val());
				}
			});

			
			$('input[type="checkbox"].color').each(function() {
				if ($(this).is(':checked')) {
					colorValues.push($(this).val());
				}
			});

			$('input[type="checkbox"].category').each(function() {
				if ($(this).is(':checked')) {
					categoryValues.push($(this).val());
				}
			});
			
			var formData = {
				'dataValues': JSON.stringify(data_values),
				'categoryValues': JSON.stringify(categoryValues)
			};
			
			var html_data = [];
            $.ajax({
                url: '{{ route("filter.shop") }}', 
                type: 'POST',
				headers: {'X-CSRF-TOKEN': $('meta[name="csrf_token"]').attr('content')},
                data: formData,
				beforeSend: function() {
					// $('#loading-div').show();
				},
                success: function(response) {
					if(response.status){
						html_data = [];
						response.data.forEach(element => {
							var img_urls; 
							if (element.default_selection_variation && element.default_selection_variation !== '') {
								
								var defaultSelection = JSON.parse(element.default_selection_variation.images);
								if (defaultSelection && defaultSelection !== '') {
									img_urls = defaultSelection[0];
								} else {
									img_urls = element.image_url;
								}
								var href = '{{ route("product", ["slug" => ":slug"]) }}';
                				href = href.replace(':slug', element.product_slug);
							} else {
								img_urls = element.image_url;
								var href = '{{ route("product", ["slug" => ":slug"]) }}';
                				href = href.replace(':slug', element.product_slug);
							}

							html_data += 	`<div class="col-lg-3" data-aos="zoom-in" data-aos-duration="700">
												<div class="shop-product-item">
												<a href="${href}"> 
													<div class="item-img">
													<img src="${img_urls}">
													</div>
													<div class="item-content">
														<h5 data-aos="fade-right" data-aos-duration="300">${element.product_name}</h5>
														<h6>USD ${element.price}</h6>
													</div>
												</a>
												</div>
											</div>`
										});
						$('#filtered-products').html(html_data);
					}
                },
            });
		});
	});


	$(document).ready(function() {
        var urlParams = new URLSearchParams(window.location.search);
        var catValue = urlParams.get('cat');
        console.log(catValue);

		
        $('.category').each(function() {
            if ($(this).val() === catValue) {
				$(this).click();
            }
        });
    });
</script>


@endpush