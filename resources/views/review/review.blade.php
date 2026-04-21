@extends('layouts.main')
@section('content')
    @push('css')
        <style>
            .rating {
                direction: rtl;
                unicode-bidi: bidi-override;
                color: #ddd; /* Personal choice */
                font-size: 8px;
                margin-left: -15px;
            }
            .rating input {
                display: none;
            }
            .rating label:hover,
            .rating label:hover ~ label,
            .rating input:checked + label,
            .rating input:checked + label ~ label {
                color: green; /* Personal color choice. Lifted from Bootstrap 4 */
                font-size: 8px;
            }
        </style>
    @endpush
        <section class="review">
            <div class="container">
                <div class="row">
                        @if($order_product->image)
                        <div class="col-lg-3">
                            <div class="bought-img">
                                <img src="{{$order_product->image}}" />
                            </div> 
                        </div>
                        @endif
                        <div class="col-lg-9">
                            <div class="bought-review">
                                <div class="bought-body">
                                    <form action="{{route('store.review')}}" method="post" id="reviewForm">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{$order_product->product_id}}"/>
                                        <input type="hidden" name="orderproduct_id" value="{{$order_product->id}}"/>
                                        {{-- <input type="hidden" name="is_custom" value="{{$is_custom}}"/> --}}
                                        <div class="bought-header">
                                            <p class="title"><h2>@if($order_product->is_custom == 1) {{$order_product->product->name}} @else {{$order_product->product->product_name}} @endif</h2></p>
                                            <p class="id">
                                                @if($order_product->variant)
                                                    @php
                                                        $variants = json_decode($order_product->variant);
                                                    @endphp
                                                    @if($variants)
                                                    @foreach($variants as $key => $variant)
                                                        {{strtoupper($key)}}:{{ strtoupper($variant)}}
                                                        </br>
                                                    @endforeach
                                                    @endif
                                                @endif
                                            </p>
                                            <ul class="review-sticker rating">
                                                <input id="rating-5" type="radio" name="rating" value="5"/><label for="rating-5"><i class="fas fa-3x fa-star"></i></label>
                                                <input id="rating-4" type="radio" name="rating" value="4"/><label for="rating-4"><i class="fas fa-3x fa-star"></i></label>
                                                <input id="rating-3" type="radio" name="rating" value="3"/><label for="rating-3"><i class="fas fa-3x fa-star"></i></label>
                                                <input id="rating-2" type="radio" name="rating" value="2"/><label for="rating-2"><i class="fas fa-3x fa-star"></i></label>
                                                <input id="rating-1" type="radio" name="rating" value="1"/><label for="rating-1"><i class="fas fa-3x fa-star"></i></label>
                                            </ul>
                                            <span id="error_rating" style="float:right; color:red"></span>
                                        </div>
                                        <div class="review-form-row">
                                            <label for="">Enter your headline</label>
                                            <input type="text" name="heading" required>
                                        </div>
                                        <div class="review-form-row">
                                            <label for="">Write a Review</label> 
                                            <textarea name="text" id="" cols="30" rows="5"></textarea>
                                        </div>
                                        <div class="review-form-row">
                                            <input type="submit" value="Submit">
                                        </div>
                                    </form>
                                    @if (session('success_message'))
                                        <div class="alert alert-success">
                                            {{ session('success_message') }}
                                        </div>
                                    @endif
                                    @if ($errors->any())
                                        <div class="alert alert-danger">
                                            <ul>
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                            </div>   
                        </div>
                </div>
            </div>
        </section>
    @push('js')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
            document.getElementById('reviewForm').addEventListener('submit', function(event) {
                var ratingInputs = document.getElementsByName('rating');
                var isChecked = false;

                for (var i = 0; i < ratingInputs.length; i++) {
                    if (ratingInputs[i].checked) {
                        isChecked = true;
                        break;
                    }
                }

                if (!isChecked) {
                    document.getElementById('error_rating').innerText = 'Please select at least one star rating.';
                    event.preventDefault(); // Prevent form submission
                } else {
                    document.getElementById('error_rating').innerText = ''; // Clear error message
                }
            });
        </script>
    @endpush
@endsection
