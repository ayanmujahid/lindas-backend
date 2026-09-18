@extends('layouts.main')
@section('content')

<section class="collection-banner text-center py-10 bg-black text-white">
    <h2 class="text-3xl font-bold tracking-widest">YOUR SHOPPING CART</h2>
    <p class="text-sm text-gray-300 mt-2">Home / Cart</p>
</section>

<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">

        <div class="grid lg:grid-cols-3 gap-10">

            <!-- LEFT: PRODUCTS -->
            <div class="lg:col-span-2 space-y-6">

                <h2 class="text-2xl font-semibold mb-4">Products</h2>

                @php $total = 0; @endphp

                @if(isset($cart) && isset($cart['products']))
                    @foreach($cart['products'] as $key => $data)

                        @php
                            $productTotal = ($data['price'] * $data['qty']);
                            $total += $productTotal;
                        @endphp

                        <div id="cart-row-{{$key}}"
                             class="bg-white rounded-xl shadow-md p-4 flex flex-col md:flex-row gap-5 relative">

                            <!-- IMAGE -->
                            <div class="w-full md:w-32">
                                <img src="{{ !empty($data['image']) 
    ? str_replace('https://loveoffashion.net/', 'https://loveoffashion.net/storage/', $data['image']) 
    : asset('assets/images/no-image.png') }}"
     class="w-full h-32 object-cover rounded-lg border">
                            </div>

                            <!-- DETAILS -->
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-gray-800">
                                    {{ $data['product']->product_name }}
                                </h3>

                                @if(isset($data['is_variant']))
                                    <div class="text-sm text-gray-500 mt-1">
                                        @php
                                            $variationValueRows = $data['product']
                                                ->variationoptions()
                                                ->where('product_variation_id', $data['variation_id'])
                                                ->get();
                                        @endphp

                                        @foreach($variationValueRows as $variationValueRow)
                                            <span class="block">
                                                {{ $variationValueRow->optionvalue->product_option->label }} :
                                                {{ $variationValueRow->optionvalue->value }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <!-- PRICE -->
                                <div class="mt-3 text-yellow-600 font-bold text-lg">
                                    ${{ $data['price'] }}
                                </div>

                                <!-- QTY -->
                                <div class="flex items-center gap-3 mt-4">

                                    <button class="decrement px-3 py-1 border rounded bg-gray-100">-</button>

                                    <label class="px-3">{{ $data['qty'] }}</label>

                                    <button class="increment px-3 py-1 border rounded bg-gray-100">+</button>

                                    <form action="{{ route('cart.update.qty', ['key' => $key]) }}"
                                          method="post" class="flex items-center gap-2">
                                        @csrf
                                        <input type="hidden" name="qty_value" value="{{ $data['qty'] }}">
                                        <button class="text-sm bg-black text-white px-3 py-1 rounded">
                                            Update
                                        </button>
                                    </form>
                                </div>

                            </div>

                            <!-- TOTAL + DELETE -->
                            <div class="text-right">
                                <div class="text-lg font-bold text-gray-800">
                                    ${{ $productTotal }}
                                </div>

                                <button onclick="deleteProduct('{{$key}}')"
                                        class="absolute top-3 right-3 text-black-500 hover:text-red-700 text-xl">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>

                        </div>

                    @endforeach
                @endif

            </div>

            <!-- RIGHT: SUMMARY -->
            @php $totalaftershippingcost = $total; @endphp

            <form action="{{ route('checkout.index') }}" method="post"
                  class="lg:col-span-1">
                @csrf

                <div class="bg-white shadow-xl rounded-xl p-6 sticky top-10">

                    <h2 class="text-xl font-semibold mb-4">Order Summary</h2>

                    <!-- SHIPPING -->
                    <div class="mb-5">
                        <p class="font-medium mb-2">Shipping</p>

                        <label class="flex items-center gap-2 mb-2">
                            <input type="radio" name="shippingValue"
                                   value="free" checked
                                   onclick="updateShippping('free')">
                            United States (FREE)
                        </label>

                        <label class="flex items-center gap-2">
                            <input type="radio" name="shippingValue"
                                   value="35"
                                   onclick="updateShippping('35')">
                            International (+$35)
                        </label>
                    </div>

                    <!-- TOTALS -->
                    <div class="space-y-2 border-t pt-4">

                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span>${{ $total }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span>Shipping</span>
                            <span class="shipping-price">FREE</span>
                        </div>

                        <div class="flex justify-between font-bold text-lg border-t pt-2">
                            <span>Total</span>
                            <span class="total-price">${{ $totalaftershippingcost }}</span>
                        </div>

                    </div>

                    <!-- BUTTON -->
                    <button class="w-full mt-6 bg-gradient-to-r from-yellow-400 to-yellow-600 text-black py-3 rounded-lg font-semibold">
                        Checkout
                    </button>

                </div>
            </form>

        </div>
    </div>
</section>

@endsection

@push('js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    function deleteProduct(cart_key) {
        $.ajax({
            url: '{{ route("cart.delete", ["cart_key" => ":cart_key"]) }}'.replace(':cart_key', cart_key),
            type: 'get',
            success: function (response) {
                if (response.status) {
                    $('#cart-row-' + cart_key).remove();
                }
            }
        });
    }

    $(document).on('click', '.increment, .decrement', function () {
        let label = $(this).siblings('label');
        let qty = parseInt(label.text());

        if ($(this).hasClass('increment')) qty++;
        else qty = Math.max(1, qty - 1);

        label.text(qty);
        $(this).closest('.flex').find('input[name="qty_value"]').val(qty);
    });

    function updateShippping(shippingValue) {
        let total = {{ $total }};

        if (shippingValue === 'free') {
            $('.shipping-price').text('FREE');
            $('.total-price').text('$' + total);
        } else {
            let newTotal = total + parseFloat(shippingValue);
            $('.shipping-price').text('$' + shippingValue);
            $('.total-price').text('$' + newTotal);
        }
    }
</script>
@endpush