@extends('layouts.main')
@section('content')
<section class="product-review">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="product-title">
                    <h1>{{$product->name}}</h1>
                </div>
            </div>
            @if(count($product->reviews()) > 0)
                <div class="col-lg-9">
                    <div class="all-reviews">
                        @foreach($product->reviews() as $review)
                            <div class="review-item">
                                <div class="user-info">
                                    <div class="user-img">
                                        <img src="{{ url('assets/images/man.png')}}" />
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
                                        @if($review->product_detail)
                                            @php
                                                $variants = json_decode($review->product_detail->variant)
                                            @endphp
                                            @if($variants)
                                                @foreach($variants as $key => $variant)
                                                    {{$key}} : {{$variant}} |
                                                @endforeach
                                            @endif
                                        @endif
                                    </div>
                                    <div class="review-body">
                                        <h6 class="title">{{$review->comment_heading}}</h6>
                                        <p class="review-para">{{$review->comment_text}}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <!-- <div class="see-button">
                            <button>See all Reviews</button>
                        </div> -->
                    </div>
                </div>   
            @else
                <div class="col-lg-9">
                    <div class="alert alert-primary" role="alert">
                        This product has no reviews yet.
                    </div>
                </div>
            @endif
            @if($review_status)
                <div class="col-lg-3">
                    <div class="rating-section">
                        <div class="rating-div">
                            <div class="rating-img">
                            <img src="{{ url('assets/images/rate-2.png')}}" />
                            </div>
                            <div class="rating-body">
                                <h5>Have you bought this item?</h5>
                                <a href="{{ route('customproduct.review', ['slug' => $product->slug]) }}">WRITE A REVIEW</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection