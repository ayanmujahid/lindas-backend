@extends ('layouts.main')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
	integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
	crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
	input[type="radio"] {
		display: none;
		/* Hide the default radio button */
	}

	input[type="radio"]+label:before {
		content: '';
		/* Empty content */
		display: inline-block;
		width: 1.5em;
		height: 1.5em;
		border-radius: 50%;
		border: 1px solid #999;
		text-align: center;
		line-height: 1em;
		margin-right: 0.5em;
	}

	input[type="radio"]:checked+label:before {
		content: "\f00c";
		font-family: 'Font Awesome 6 Free';
		font-size: 1em;
		padding: 3px;
		background: rgb(255, 0, 12);
		color: white;
		font-weight: bold;
	}
</style>
<section class="cart-banner">
	<div class="container">
		<div class="cart-banner-text" data-aos="fade-up" data-aos-duration="1000">
			<h1>Click To Collect</h1>
		</div>
	</div>
</section>


<section class="my-cart">
	<div class="container">
		<div class="my-car-title">
			<h5>My Cart</h5>
			<a href="{{route('shop')}}">Continue Shopping<img src="{{url('assets/images/back-arrow.png')}}"></a>
		</div>
		<div class="row bdrr">
			<div class="col-md-4 col">
				<h5>PRODUCT</h5>
			</div>
			<div class="col-md-3 col">
				<h5>PRICE</h5>
			</div>
			<div class="col-md-3 col">
				<h5>QTY</h5>
			</div>
			<div class="col-md-2 col">
				<h5>TOTAL</h5>
			</div>
		</div>
		@php
		$total = 0;
		@endphp
		@if(isset($cart) && isset($cart['products']))
			@foreach($cart['products'] as $key => $data)
				@php
					$productTotal = ($data['price'] * $data['qty'] );
					$total = $total + $productTotal;
				@endphp
				<div class="row dell rel" id="cart-row-{{$key}}">
					<div class="col-md-4">
						<div class="product-sec">
							<div>
								<img src="{{ $data['image'] }}" style="width:150px">
							</div>
							<div>
								<h5>{{$data['product']->product_name}}</h5>
								<p>
									@if(isset($data['is_variant']))
								<div class="inner-row">
									@php
									$variationValueRows = $data['product']->variationoptions()->where('product_variation_id',
									$data['variation_id'])->get();
									$variation = $data['product']->variations()->where('id', $data['variation_id'])->first();
									@endphp
									@foreach($variationValueRows as $variationValueRow)
									<p>{{$variationValueRow->optionvalue->product_option->label}} <span>:
											<?php print $variationValueRow->optionvalue->value; ?>
										</span></p>
									@endforeach
								</div>
								@endif
								</p>
							</div>
						</div>
					</div>
					<div class="col-md-3">
						<div class="price-sec">
							<h4>${{$data['price']}}.</h4>
						</div>
					</div>
					<div class="col-md-3">
						<div class="qty-sec">
							<div class="quantity-counter">
								<button class="decrement">-</button>
								<label>{{$data['qty']}}</label>
								<button class="increment">+</button>
							</div>
							<form action="{{ route('cart.update.qty', ['key' => $key]) }}" method="post">
								@csrf
								<input type="hidden" name="qty_value" value="{{$data['qty']}}">
								<button class="fs-6" type="submit">Update</button>
							</form>
						</div>

					</div>
					<div class="col-md-2">
						<div class="total-sec">
							<h5 class="unit-total-after-qty">${{$productTotal}}</h5>
						</div>
					</div>

					<button class="delete-product" onclick="deleteProduct('{{$key}}')"><img
							src="{{url('assets/images/delete-product.png')}}"> </button>
				</div>
			@endforeach
		@endif
		@php
		$totalaftershippingcost = $total;
		@endphp

		<form action="{{ route('checkout.index') }}" method="post">
			@csrf
			<div class="shipping">
				<div class="row">
					<div class="col-md-7">
						<div class="shipping-left">
							<h5>Choose shipping mode:</h5>
							<ul>
								<li>
									<div>
										<input type="radio" id="radio1" name="shippingValue" checked
											onclick="updateShippping('free')" required value="free">
										<label for="radio1" class="fs-6">Store pickup - <b>FREE</b></label>
									</div>

									<div>
										<input type="radio" id="radio2" name="shippingValue"
											onclick="updateShippping('10')" required value="10">
										<label for="radio2" class="fs-6">Delivery at home ( Under 2 - 4 day )
											<b>+$10.00</b></label>
									</div>
								</li>
							</ul>
						</div>
					</div>
					<div class="col-md-5">
						<div class="shipping-right">
							<div class="row">
								<div class="col-md-6">
									<ul>
										<li>SUBTOTAL TTC</li>
										<li>SHIPPING</li>
										<li class="total">TOTAL</li>
									</ul>
								</div>
								<div class="col-md-6">
									<ul>
										<li class="clr">${{$total}}</li>
										<li class="clr shipping-price">FREE</li>
										<li class="total-price">${{ $totalaftershippingcost }}</li>
									</ul>
								</div>
								<button>
									<span>Checkout</span>
									<span class="total-price">${{ $totalaftershippingcost }}</span>
								</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</form>
	</div>
</section>

@endsection

@push('js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
	$(document).ready(function () {
		$('.increment, .decrement').click(function () {
			var quantityElement = $(this).siblings('label');
			console.log(quantityElement)
			var quantity = parseInt(quantityElement.text());
			if ($(this).hasClass('increment')) {
				console.log(quantity)
				quantity++;
			} else {
				console.log(quantity)
				// Ensure quantity doesn't go below 1
				quantity = Math.max(1, quantity - 1);
			}
			quantityElement.text(quantity); // Update the displayed quantity

			// Update the hidden input field with the new quantity value
			$(this).closest('.qty-sec').find('input[name="qty_value"]').val(quantity);
		});
	});


	function deleteProduct(cart_key) {
		var cartRow = document.getElementById('cart-row-' + cart_key);
		$.ajax({
			url: '{{ route("cart.delete", ["cart_key" => ":cart_key"]) }}'.replace(':cart_key', cart_key),
			type: 'get',
			success: function (response) {
				console.log(response)
				if (response.status) {
					if (cartRow) {
						cartRow.remove();
					}
				}
			},
		});
	}

	function updateShippping(shippingValue) {
		var totalvalue = {{ $total }}

		if (shippingValue == 'free') {
		$('.total-price').html('$' + totalvalue);
		$('.shipping-price').html('FREE');
		}
		else {
			var newTotal = totalvalue + parseFloat(shippingValue);
			$('.total-price').html('$' + newTotal);

			$('.shipping-price').html('$' + parseFloat(shippingValue));
		}
	};

</script>
@endpush