@extends('layouts.main')

@section('content')

    <!-- Banner -->
    <section class="collection-banner text-center py-10 bg-gray-100">
        <h2 class="text-2xl font-bold">PRODUCT DETAILS</h2>
        <p class="text-gray-500">Home / Product Details</p>
    </section>
    
   

   @php

    /*
    |--------------------------------------------------------------------------
    | SELECTED VARIATION
    |--------------------------------------------------------------------------
    */
    $selectedVariation = $defaltSelection instanceof \App\Models\ProductVariation
        ? $defaltSelection
        : null;


    /*
    |--------------------------------------------------------------------------
    | PRICE
    |--------------------------------------------------------------------------
    */
    $unit_price = $selectedVariation
        ? (float) $selectedVariation->price
        : (float) $product->price;


    /*
    |--------------------------------------------------------------------------
    | PRODUCT IMAGES
    |--------------------------------------------------------------------------
    |
    | IMPORTANT:
    | We intentionally DO NOT use:
    |
    | $selectedVariation->image_urls
    |
    | because that accessor was causing the YUPO product page
    | to fail.
    |
    */
    $img_urls = [];

    if ($selectedVariation && !empty($selectedVariation->images)) {

        $rawImages = $selectedVariation->images;

        if (is_array($rawImages)) {

            $decodedImages = $rawImages;

        } else {

            $decodedImages = json_decode(
                $rawImages,
                true
            );
        }

        if (is_array($decodedImages)) {

            foreach ($decodedImages as $image) {

                if (
                    is_string($image) &&
                    trim($image) !== ''
                ) {

                    $image = trim($image);

                    /*
                    |--------------------------------------------------------------------------
                    | External YUPO/CDN URL
                    |--------------------------------------------------------------------------
                    */
                    if (
                        str_starts_with($image, 'http://') ||
                        str_starts_with($image, 'https://')
                    ) {

                        $host = parse_url(
                            $image,
                            PHP_URL_HOST
                        );

                        $appHost = parse_url(
                            config('app.url'),
                            PHP_URL_HOST
                        );

                        /*
                        | Local LoveOfFashion URL
                        */
                        if (
                            $host &&
                            $appHost &&
                            strcasecmp($host, $appHost) === 0
                        ) {

                            $path = ltrim(
                                parse_url(
                                    $image,
                                    PHP_URL_PATH
                                ) ?? '',
                                '/'
                            );

                            if (
                                !str_starts_with(
                                    $path,
                                    'storage/'
                                )
                            ) {
                                $path = 'storage/' . $path;
                            }

                            $img_urls[] = asset($path);

                        } else {

                            /*
                            | YUPO / external image
                            | Keep original URL
                            */
                            $img_urls[] = $image;
                        }

                    } else {

                        /*
                        |--------------------------------------------------------------------------
                        | Local image
                        |--------------------------------------------------------------------------
                        */

                        $path = ltrim(
                            $image,
                            '/'
                        );

                        if (
                            !str_starts_with(
                                $path,
                                'storage/'
                            )
                        ) {
                            $path = 'storage/' . $path;
                        }

                        $img_urls[] = asset($path);
                    }
                }
            }
        }
    }


    /*
    |--------------------------------------------------------------------------
    | PRODUCT IMAGE FALLBACK
    |--------------------------------------------------------------------------
    */
    if (empty($img_urls)) {

        $productImage = $product->image_url;

        if (!empty($productImage)) {
            $img_urls[] = $productImage;
        }
    }


    /*
    |--------------------------------------------------------------------------
    | FINAL FALLBACK
    |--------------------------------------------------------------------------
    */
    if (empty($img_urls)) {

        $img_urls[] = asset(
            'assets/images/no-image.png'
        );
    }

@endphp

    <!-- Product Section -->
    <section class="max-w-7xl mx-auto px-4 py-12 lg:flex gap-12">

        <!-- =========================================================
             LEFT: IMAGE GALLERY
        ========================================================== -->
        <div class="lg:w-1/2">

            <!-- Main Image -->
            <div class="relative overflow-hidden rounded-xl border group">
                <img
    id="mainImage"
    src="{{ $img_urls[0] }}"
    alt="{{ $product->product_name }}"
    class="w-full h-[500px] object-cover transition duration-500 group-hover:scale-105"
    onerror="this.onerror=null;this.src='{{ asset('assets/images/no-image.png') }}';"
>
            </div>

            <!-- Thumbnails -->
            <div
                id="thumbnailContainer"
                class="flex gap-3 mt-4 overflow-x-auto"
            >

                @foreach ($img_urls as $img)

    <img
        src="{{ $img }}"
        alt="{{ $product->product_name }}"
        onclick="changeImage(this)"
        class="thumbnail w-20 h-24 object-cover cursor-pointer border-2 border-transparent hover:border-[#D4AF37] rounded-lg"
        onerror="this.onerror=null;this.src='{{ asset('assets/images/no-image.png') }}';"
    >

@endforeach

            </div>

        </div>


        <!-- =========================================================
             RIGHT: PRODUCT INFO
        ========================================================== -->
        <div class="lg:w-1/2 mt-10 lg:mt-0">

            <h1 class="text-3xl font-bold mb-2">
                {{ $product->product_name }}
            </h1>


            <!-- PRICE -->
            <p class="text-2xl font-semibold mb-4">

                @if($product->discount > 0)

                    <span
                        class="discount-price"
                        style="text-decoration: line-through;"
                    >
                        ${{ number_format($product->price, 2) }}
                    </span>

                    <span class="total-price">
                        ${{ number_format($product->discount, 2) }}
                    </span>

                @else

                    <span class="total-price">
                        ${{ number_format($unit_price, 2) }}
                    </span>

                @endif

            </p>


            <!-- RATING -->
            <div class="flex items-center gap-2 mb-6 text-yellow-500">

                @php
                    $avg = $product->reviews_avg();
                @endphp

                @for ($i = 0; $i < floor($avg); $i++)
                    ★
                @endfor

                <span class="text-gray-500 text-sm">
                    ({{ count($reviews) }} reviews)
                </span>

            </div>


            <!-- =====================================================
                 VARIANTS
            ====================================================== -->

            @if ($defaltSelection)

                @foreach ($options as $option)

                    <div class="variant-row">

                        <label class="variant-label">
                            {{ $option->label }}
                        </label>

                        <select
                            class="variant-select"
                            onchange="selectVariants(this)"
                            data-option-label="{{ $option->label }}"
                        >

                            <option value="">
                                Choose an option
                            </option>

                            @foreach ($option->option_values as $val)

                                <option value="{{ $val->id }}">
                                    {{ $val->value }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                @endforeach

            @endif


            <!-- =====================================================
                 CART
            ====================================================== -->

            <div class="cart-row">

                <!-- Quantity -->
                <div class="quantity-box">

                    <button
                        type="button"
                        class="qty-btn decrement"
                    >
                        -
                    </button>

                    <span class="quantity-value">
                        1
                    </span>

                    <button
                        type="button"
                        class="qty-btn increment"
                    >
                        +
                    </button>

                </div>


                <!-- Add To Cart -->
                @if ($selectedVariation && $selectedVariation->in_stock == 1)

                    <form
                        method="POST"
                        action="{{ route('cart.add') }}"
                        class="cart-form"
                        id="cartForm"
                    >

                        @csrf

                        <input
                            type="hidden"
                            name="product_id"
                            value="{{ $product->id }}"
                        >

                        <input
                            type="hidden"
                            name="variation_id"
                            id="variation-id"
                            value="{{ $selectedVariation->id }}"
                        >

                        <input
                            type="hidden"
                            name="qty"
                            id="form-qty"
                            value="1"
                        >

                        <button
                            type="submit"
                            class="cart-btn"
                            id="addToCartBtn"
                        >
                            ADD TO CART
                        </button>

                    </form>

                @else

                    <button
                        type="button"
                        class="cart-btn out-stock"
                        disabled
                    >
                        OUT OF STOCK
                    </button>

                @endif

            </div>


            <!-- Description -->
            <div class="mt-8 text-gray-700">
                {!! $product->description !!}
            </div>

        </div>

    </section>


    <!-- =============================================================
         RECOMMENDED PRODUCTS
    ============================================================= -->

    @if (isset($recommended_products) && count($recommended_products) > 0)

        <section class="py-16 bg-gray-50">

            <div class="max-w-7xl mx-auto px-4">

                <h2 class="text-3xl font-bold text-center mb-10">
                    Recommended
                </h2>


                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

                    @foreach ($recommended_products as $item)

                        @php

                            /*
                            |--------------------------------------------------------------------------
                            | Recommended Product Image
                            |--------------------------------------------------------------------------
                            */

                            $recommendedVariation =
                                $item->default_selection_variation ?? null;

                            if (
                                $recommendedVariation &&
                                !empty($recommendedVariation->images)
                            ) {

                                $recommendedImages =
                                    is_array($recommendedVariation->images)
                                        ? $recommendedVariation->images
                                        : json_decode(
                                            $recommendedVariation->images,
                                            true
                                        );

                                $recommendedImages =
                                    is_array($recommendedImages)
                                        ? $recommendedImages
                                        : [];

                                $img = !empty($recommendedImages[0])
                                    ? $item->resolveImageUrl(
                                        $recommendedImages[0]
                                    )
                                    : $item->image_url;

                            } else {

                                $img = $item->image_url;

                            }

                            if (empty($img)) {
                                $img = asset(
                                    'assets/images/no-image.png'
                                );
                            }

                        @endphp


                        <a
                            href="{{ route('product', $item->product_slug) }}"
                            class="block"
                        >

                            <img
                                src="{{ $img }}"
                                alt="{{ $item->product_name }}"
                                class="w-full h-60 object-cover rounded"
                                loading="lazy"
                                onerror="this.onerror=null;this.src='{{ asset('assets/images/no-image.png') }}';"
                            >

                            <h4 class="mt-2 text-sm font-semibold">
                                {{ $item->product_name }}
                            </h4>

                            <p class="text-gray-500 text-sm">
                                ${{ number_format($item->price, 2) }}
                            </p>

                        </a>

                    @endforeach

                </div>

            </div>

        </section>

    @endif


    <!-- =============================================================
         REVIEWS
    ============================================================= -->

    <section class="py-16">

        <div class="max-w-5xl mx-auto px-4">

            <h2 class="text-3xl font-bold mb-8">
                Customer Reviews
            </h2>


            @if (count($reviews) > 0)

                @foreach ($reviews as $review)

                    <div class="border-b py-4">

                        <h5 class="font-semibold">
                            {{ $review->user_name }}
                        </h5>

                        <div class="text-yellow-500">

                            @for ($i = 0; $i < $review->rating; $i++)
                                ★
                            @endfor

                        </div>

                        <p class="text-gray-600 mt-2">
                            {{ $review->comment_text }}
                        </p>

                    </div>

                @endforeach

            @else

                <p>
                    No reviews yet.
                </p>

            @endif

        </div>

    </section>

@endsection


<!-- ================================================================
     CSS
================================================================ -->

@push('css')

<style>

    /* =========================================================
       VARIANTS
    ========================================================== */

    .variant-row {
        display: flex;
        align-items: center;
        gap: 30px;
        padding: 16px 0;
        border-bottom: 1px solid #ddd;
    }

    .variant-label {
        width: 120px;
        flex-shrink: 0;
        font-size: 16px;
        font-weight: 500;
    }

    .variant-select {
        flex: 1;
        height: 42px;
        padding: 0 15px;
        border: 1px solid #ccc;
        font-size: 15px;
        background: #fff;
        outline: none;
    }

    .variant-select:focus {
        border-color: #D4AE54;
    }


    /* =========================================================
       CART
    ========================================================== */

    .cart-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 20px;
    }

    .quantity-box {
        display: flex;
        align-items: center;
        border: 1px solid #ddd;
        height: 42px;
    }

    .qty-btn {
        width: 40px;
        height: 40px;
        border: none;
        background: white;
        cursor: pointer;
        font-size: 18px;
    }

    .qty-btn:hover {
        background: #f5f5f5;
    }

    .quantity-value {
        width: 40px;
        text-align: center;
        font-size: 16px;
    }

    .cart-form {
        margin: 0;
    }

    .cart-btn {
        height: 42px;
        padding: 0 28px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        font-size: 16px;
        color: #000;

        background: linear-gradient(
            90deg,
            rgba(212,174,84,1) 0%,
            rgba(248,224,166,1) 47%,
            rgba(212,174,84,1) 100%
        );
    }

    .cart-btn:hover {
        opacity: .9;
    }

    .out-stock {
        background: #ccc;
        cursor: not-allowed;
    }


    /* =========================================================
       PRICE
    ========================================================== */

    .discount-price {
        color: #777;
        margin-right: 8px;
    }

    .total-price {
        color: #D4AE54;
        margin-left: 5px;
    }


    /* =========================================================
       THUMBNAILS
    ========================================================== */

    .thumbnail {
        transition: all .2s ease;
    }

    .thumbnail:hover {
        border-color: #D4AF37 !important;
    }

    .active-thumb {
        border-color: #D4AF37 !important;
    }


    /* =========================================================
       MOBILE
    ========================================================== */

    @media (max-width: 640px) {

        .variant-row {
            display: block;
        }

        .variant-label {
            display: block;
            width: auto;
            margin-bottom: 8px;
        }

        .variant-select {
            width: 100%;
        }

        .cart-row {
            width: 100%;
        }

        .cart-btn {
            padding: 0 18px;
            font-size: 14px;
        }

    }

</style>

@endpush


<!-- ================================================================
     JAVASCRIPT
================================================================ -->

@push('js')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

    /*
    |--------------------------------------------------------------------------
    | Product Variations
    |--------------------------------------------------------------------------
    */

const variations = @json($variationsForJs);
    /*
    |--------------------------------------------------------------------------
    | Initial Values
    |--------------------------------------------------------------------------
    */

    let unitPrice = parseFloat(@json($unit_price)) || 0;

    let selectedOptions = {};

    console.log('All variations:', variations);


    /*
    |--------------------------------------------------------------------------
    | Variant Selection
    |--------------------------------------------------------------------------
    */

    function selectVariants(el) {

        const optionValueId = el.value;
        const groupKey = el.dataset.optionLabel;

        /*
        |--------------------------------------------------------------------------
        | Remove Selection
        |--------------------------------------------------------------------------
        */

        if (!optionValueId) {

            delete selectedOptions[groupKey];

            resetVariationState();

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Save Selected Option
        |--------------------------------------------------------------------------
        */

        selectedOptions[groupKey] = String(optionValueId);

        const selectedIds = Object.values(selectedOptions)
            .map(String);


        console.log(
            'Selected options:',
            selectedIds
        );


        /*
        |--------------------------------------------------------------------------
        | Find Exact Variation
        |--------------------------------------------------------------------------
        */

        const matched = variations.find(function (variation) {

            if (
                !variation.variation_values ||
                !Array.isArray(variation.variation_values)
            ) {
                return false;
            }

            const variationOptionIds =
                variation.variation_values.map(function (item) {

                    return String(
                        item.product_option_value_id
                    );

                });


            /*
            |--------------------------------------------------------------------------
            | EXACT MATCH
            |--------------------------------------------------------------------------
            */

            return (
                selectedIds.length === variationOptionIds.length &&
                selectedIds.every(function (id) {
                    return variationOptionIds.includes(id);
                })
            );

        });


        console.log(
            'Matched variation:',
            matched
        );


        /*
        |--------------------------------------------------------------------------
        | No Match Yet
        |--------------------------------------------------------------------------
        */

        if (!matched) {

            $('#variation-id').val('');

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Update Price
        |--------------------------------------------------------------------------
        */

        unitPrice = parseFloat(matched.price) || 0;

        updatePrice();


        /*
        |--------------------------------------------------------------------------
        | Update Variation ID
        |--------------------------------------------------------------------------
        */

        $('#variation-id').val(matched.id);


        /*
        |--------------------------------------------------------------------------
        | Update Images
        |--------------------------------------------------------------------------
        */

        updateVariationImages(matched);


        /*
        |--------------------------------------------------------------------------
        | Stock
        |--------------------------------------------------------------------------
        */

        updateStock(matched);

    }


    /*
    |--------------------------------------------------------------------------
    | Update Price
    |--------------------------------------------------------------------------
    */

    function updatePrice() {

        const qty =
            parseInt(
                $('.quantity-value').text()
            ) || 1;

        const total =
            unitPrice * qty;

        $('.total-price').text(
            '$' + total.toFixed(2)
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Update Variation Images
    |--------------------------------------------------------------------------
    */

    function updateVariationImages(variation) {

        let images = variation.images;

        if (!images) {
            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Decode JSON if necessary
        |--------------------------------------------------------------------------
        */

        if (typeof images === 'string') {

            try {

                images = JSON.parse(images);

            } catch (error) {

                console.error(
                    'Invalid variation images JSON:',
                    error
                );

                return;
            }
        }


        if (
            !Array.isArray(images) ||
            images.length === 0
        ) {
            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Important:
        | Backend already sends the raw image values.
        | Convert them using the same PHP resolver before
        | sending to JavaScript.
        |--------------------------------------------------------------------------
        */

        const resolvedImages =
            images
                .filter(image => image)
                .map(image => resolveImageUrl(image));


        if (resolvedImages.length === 0) {
            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Main Image
        |--------------------------------------------------------------------------
        */

        const mainImage =
            document.getElementById('mainImage');

        mainImage.src = resolvedImages[0];


        /*
        |--------------------------------------------------------------------------
        | Thumbnails
        |--------------------------------------------------------------------------
        */

        const thumbnailContainer =
            document.getElementById(
                'thumbnailContainer'
            );

        thumbnailContainer.innerHTML = '';


        resolvedImages.forEach(function (image, index) {

            const img =
                document.createElement('img');

            img.src = image;

            img.alt =
                @json($product->product_name);

            img.className =
                'thumbnail w-20 h-24 object-cover cursor-pointer border-2 rounded-lg';

            if (index === 0) {
                img.classList.add(
                    'active-thumb'
                );
            }

            img.onclick = function () {
                changeImage(this);
            };

            img.onerror = function () {

                this.onerror = null;

                this.src =
                    @json(asset('assets/images/no-image.png'));

            };

            thumbnailContainer.appendChild(img);

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Image URL Resolver
    |--------------------------------------------------------------------------
    |
    | This mirrors the Laravel resolver:
    |
    | /products/x.jpg
    |       -> /storage/products/x.jpg
    |
    | /cpxp/x.jpg
    |       -> /storage/cpxp/x.jpg
    |
    | https://loveoffashion.net/cpxp/x.jpg
    |       -> https://loveoffashion.net/storage/cpxp/x.jpg
    |
    | YUPOO / external URL
    |       -> unchanged
    |--------------------------------------------------------------------------
    */

    function resolveImageUrl(image) {

        if (!image) {
            return @json(asset('assets/images/no-image.png'));
        }

        image = String(image).trim();


        /*
        |--------------------------------------------------------------------------
        | Absolute URL
        |--------------------------------------------------------------------------
        */

        if (
            image.startsWith('http://') ||
            image.startsWith('https://')
        ) {

            try {

                const url =
                    new URL(image);

                const currentHost =
                    window.location.hostname;


                /*
                |--------------------------------------------------------------------------
                | Our own domain
                |--------------------------------------------------------------------------
                */

                if (
                    url.hostname.toLowerCase() ===
                    currentHost.toLowerCase()
                ) {

                    let path =
                        url.pathname.replace(
                            /^\/+/,
                            ''
                        );


                    if (
                        path.startsWith('storage/')
                    ) {
                        return '/' + path;
                    }

                    return '/storage/' + path;
                }


                /*
                |--------------------------------------------------------------------------
                | External URL
                |--------------------------------------------------------------------------
                */

                return image;

            } catch (error) {

                return image;

            }
        }


        /*
        |--------------------------------------------------------------------------
        | Relative URL
        |--------------------------------------------------------------------------
        */

        image =
            image.replace(/^\/+/, '');


        if (
            image.startsWith('storage/')
        ) {
            return '/' + image;
        }


        return '/storage/' + image;

    }


    /*
    |--------------------------------------------------------------------------
    | Update Stock
    |--------------------------------------------------------------------------
    */

    function updateStock(variation) {

        const button =
            document.getElementById(
                'addToCartBtn'
            );

        if (!button) {
            return;
        }


        if (
            parseInt(variation.in_stock) === 1
        ) {

            button.disabled = false;

            button.textContent =
                'ADD TO CART';

            button.classList.remove(
                'out-stock'
            );

        } else {

            button.disabled = true;

            button.textContent =
                'OUT OF STOCK';

            button.classList.add(
                'out-stock'
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Reset Variation
    |--------------------------------------------------------------------------
    */

    function resetVariationState() {

        $('#variation-id').val('');

    }


    /*
    |--------------------------------------------------------------------------
    | Quantity + Button
    |--------------------------------------------------------------------------
    */

    $('.increment').on('click', function () {

        let qty =
            parseInt(
                $('.quantity-value').text()
            ) || 1;

        qty++;

        $('.quantity-value').text(qty);

        $('#form-qty').val(qty);

        updatePrice();

    });


    $('.decrement').on('click', function () {

        let qty =
            parseInt(
                $('.quantity-value').text()
            ) || 1;

        qty =
            Math.max(1, qty - 1);

        $('.quantity-value').text(qty);

        $('#form-qty').val(qty);

        updatePrice();

    });


    /*
    |--------------------------------------------------------------------------
    | Change Main Image
    |--------------------------------------------------------------------------
    */

    function changeImage(element) {

        const mainImage =
            document.getElementById(
                'mainImage'
            );

        mainImage.src =
            element.src;


        document
            .querySelectorAll('.thumbnail')
            .forEach(function (img) {

                img.classList.remove(
                    'active-thumb'
                );

            });


        element.classList.add(
            'active-thumb'
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Prevent Invalid Variation Add To Cart
    |--------------------------------------------------------------------------
    */

    $('#cartForm').on('submit', function (e) {

        const variationId =
            $('#variation-id').val();


        /*
        |--------------------------------------------------------------------------
        | Only require variation when product actually has variants
        |--------------------------------------------------------------------------
        */

        const hasVariations =
            variations.length > 0;


        if (
            hasVariations &&
            !variationId
        ) {

            e.preventDefault();

            alert(
                'Please select all product options before adding to cart.'
            );

            return false;
        }

    });

</script>

@endpush