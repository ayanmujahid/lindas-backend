<div class="ajax-search-grid">

    @forelse($products as $product)

        <a href="{{ route('product', $product->product_slug) }}"
           class="ajax-search-item">

            <div class="ajax-search-image">

                @if($product->image_url)
                    <img
                        src="{{ $product->image_url }}"
                        alt="{{ $product->product_name }}"
                    >
                @else
                    <div class="ajax-search-no-image">
                        <i class="fa-regular fa-image"></i>
                    </div>
                @endif

            </div>

            <div class="ajax-search-info">

                <div class="ajax-search-name">
                    {{ $product->product_name }}
                </div>

                @if($product->sku)
                    <div class="ajax-search-sku">
                        SKU: {{ $product->sku }}
                    </div>
                @endif

                <div class="ajax-search-price">

                    @if($product->discount > 0)

                        <span class="ajax-search-old-price">
                            ${{ number_format($product->price, 2) }}
                        </span>

                        <span>
                            ${{ number_format($product->discount, 2) }}
                        </span>

                    @else

                        <span>
                            ${{ number_format($product->price, 2) }}
                        </span>

                    @endif

                </div>

            </div>

        </a>

    @empty

        <div class="ajax-search-empty">
            No products found.
        </div>

    @endforelse

</div>

@if($products->count() > 0)

    <a
        href="{{ url('/shop') }}?search={{ urlencode(request('q')) }}"
        class="ajax-search-view-all"
    >
        VIEW ALL RESULTS
    </a>

@endif