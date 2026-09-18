@extends ('layouts.main')

@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <section class="collection-banner text-center">
        <h2>{{ strtoupper($child->name) }}</h2>

        <p>
            Home /
            {{ $parent->name }} /
            {{ $child->name }}
        </p>
    </section>

    <section class="shop-products py-12 bg-gray-50">
        <div class="container mx-auto px-4 lg:px-0">
            <div class="flex flex-col lg:flex-row gap-8">

                <!-- SIDEBAR -->
                {{-- MOBILE TOGGLE BUTTON --}}
                <div class="lg:hidden w-full mb-4">
                    <button id="sidebar-toggle"
                        class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-black whitespace-nowrap w-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        Show Sidebar
                    </button>
                </div>

                {{-- OVERLAY (mobile) --}}
                <div id="sidebar-overlay"
                    class="fixed inset-0 bg-black bg-opacity-40 z-40 hidden"></div>

                {{-- SIDEBAR WRAPPER --}}
                <div class="w-full lg:w-1/4 lg:pl-5">

                    {{-- MOBILE SIDEBAR --}}
                    <div id="shop-sidebar"
                        class="
                            fixed top-0 left-0 h-full w-72 bg-white z-50 shadow-xl overflow-y-auto
                            -translate-x-full transition-transform duration-300 ease-in-out
                            lg:translate-x-0 lg:static lg:h-auto lg:w-full lg:block
                            lg:bg-transparent lg:shadow-none lg:overflow-visible
                        ">

                        {{-- Mobile Close Button --}}
                        <div class="flex justify-between items-center px-5 py-4 border-b lg:hidden">
                            <span class="text-xs font-semibold uppercase tracking-widest text-gray-500">
                                Menu
                            </span>

                            <button id="sidebar-close"
                                class="flex items-center gap-1 text-sm text-gray-700 hover:text-black">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-4 h-4"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="2">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M6 18L18 6M6 6l12 12" />

                                </svg>

                                Close
                            </button>
                        </div>

                        {{-- STICKY INNER CONTENT --}}
                        <div class="sidebar-inner">

                            <div class="px-5 pt-5 pb-8 bg-white">

                                <h3 class="text-sm font-bold uppercase tracking-widest mb-4 text-black">
                                    Product Categories
                                </h3>

                                <ul class="space-y-3">

                                    @foreach($categories as $category)

                                        <li>
                                            <a href="{{ route('product.categories', $category->slug) }}"
                                                class="text-sm text-gray-700 hover:text-black hover:font-semibold uppercase tracking-wide transition-all">

                                                {{ $category->name }}

                                            </a>
                                        </li>

                                    @endforeach

                                </ul>

                            </div>

                        </div>
                    </div>

                </div>

                <!-- PRODUCTS -->
                <div class="w-full lg:w-3/4">

                    <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 gap-6 justify-items-center">

                        @forelse($products as $product)

<!--                          @php-->
<!--    $img = $product->image_url ?: asset('assets/images/no-image.png');-->
<!--@endphp-->

<div class="product-card">
    <a href="{{ route('product', $product->product_slug) }}" class="product-link">

        <div class="product-image-box">
            <img
                src="{{ $product->image_url }}"
                alt="{{ $product->product_name }}"
                class="product-image"
                loading="lazy"
            >
        </div>

                                    <div class="product-content">

                                        <h3 class="product-title">
                                            {{ $product->product_name }}
                                        </h3>

                                        <!--<p class="product-category">-->
                                        <!--    {{ strtoupper(\Illuminate\Support\Str::singular(optional($product->category)->name ?? 'PRODUCT')) }}-->
                                        <!--</p>-->

                                        <div class="product-price">

                                            @if($product->discount > 0)

                                                <span class="old-price">
                                                    ${{ number_format($product->price, 2) }}
                                                </span>

                                                <span class="discount-price">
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

                            </div>

                        @empty

                            <p>No products found in this category.</p>

                        @endforelse

                    </div>

                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>

                </div>

            </div>
        </div>
    </section>
@endsection


@push('css')

<style>

.product-price {
    display: flex;
    align-items: center;
    gap: 10px;
}

.old-price {
    text-decoration: line-through;
    color: #888;
}

.discount-price {
    color: #d4af37;
    font-weight: bold;
}


/* Desktop Sidebar Fix */
@media (min-width: 1024px) {

    #shop-sidebar {
        position: relative !important;
        transform: translateX(0) !important;
        left: 0 !important;
        display: block !important;
        height: auto !important;
        width: 100% !important;
        overflow: visible !important;
        background: transparent !important;
        box-shadow: none !important;
        z-index: 1 !important;
    }

    .sidebar-inner {
        position: sticky;
        top: 120px;
    }

    .collection-banner {
        position: relative;
        z-index: 20;
    }

}


#sidebar-toggle {
    display: inline-flex !important;
    align-items: center;
    white-space: nowrap;
    width: auto !important;
}

#sidebar-toggle svg {
    flex-shrink: 0;
    width: 33px;
}


.product-card {
    width: 100%;
    background: #fff;
    transition: all 0.35s ease;
}

.product-link {
    display: block;
    text-decoration: none;
}

.product-image-box {
    width: 100%;
    height: 380px;
    border: 6px solid #d4af37;
    padding: 8px;
    background: #f8f5ed;
    overflow: hidden;

    display: flex;
    align-items: center;
    justify-content: center;
}

.product-image {
    width: 100%;
    height: 100%;

    object-fit: cover;

    transition: transform 0.4s ease;
}

.product-card:hover .product-image {
    transform: scale(1.05);
}

.product-content {
    padding: 18px 12px;
}

.product-title {
    font-size: 24px;
    font-weight: 500;
    color: #111;
    margin-bottom: 8px;
}

.product-category {
    color: #999;
    font-size: 14px;
    text-transform: uppercase;
    margin-bottom: 12px;
}

.product-price {
    font-size: 24px;
    font-weight: 700;
    color: #daba67;
}


/* Tablet */
@media (max-width: 1024px) {

    .product-image-box {
        height: 300px;
    }

    .product-title {
        font-size: 20px;
    }

}


/* Mobile */
@media (max-width: 768px) {

    .product-image-box {
        height: 220px;
        border-width: 4px;
        padding: 5px;
    }

    .product-title {
        font-size: 18px;
    }

    .product-price {
        font-size: 18px;
    }

}

</style>

@endpush


@push('js')

<script>

$(document).ready(function() {

    // When any checkbox is clicked
    $('input[type="checkbox"]').click(function() {

        var data_values = [];

        $('input[type="checkbox"].customvalue').each(function() {

            if ($(this).is(':checked')) {

                var myDataLabel = this.getAttribute('data-mylabel');
                var myDataValue = this.getAttribute('data-myvalue');

                var existingData = data_values.find(
                    item => item.label === myDataLabel
                );

                if (existingData) {

                    existingData.value.push(myDataValue);

                } else {

                    data_values.push({
                        label: myDataLabel,
                        value: [myDataValue]
                    });

                }

            }

        });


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


        var html_data = '';


        $.ajax({

            url: '{{ route('filter.shop') }}',

            type: 'POST',

            headers: {

                'X-CSRF-TOKEN':
                    $('meta[name="csrf_token"]').attr('content')

            },

            data: formData,


            beforeSend: function() {

                // $('#loading-div').show();

            },


            success: function(response) {

                if (response.status) {

                    html_data = '';


                    response.data.forEach(element => {

                        /*
                        |--------------------------------------------------------------------------
                        | AJAX IMAGE HANDLING
                        |--------------------------------------------------------------------------
                        | Use image_urls for Yupoo.
                        | Use image_url for normal/admin products.
                        |--------------------------------------------------------------------------
                        */

                        var img_urls = element.image_url || '';


                        if (
                            element.default_selection_variation &&
                            element.default_selection_variation !== ''
                        ) {

                            var imageUrls =
                                element.default_selection_variation.image_urls;


                            if (
                                Array.isArray(imageUrls) &&
                                imageUrls.length > 0
                            ) {

                                img_urls = imageUrls[0];

                            }

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | PRODUCT URL
                        |--------------------------------------------------------------------------
                        */

                        var href =
                            '{{ route('product', ['slug' => ':slug']) }}';

                        href = href.replace(
                            ':slug',
                            element.product_slug
                        );


                        /*
                        |--------------------------------------------------------------------------
                        | HTML
                        |--------------------------------------------------------------------------
                        */

                        html_data += `

                            <div class="col-lg-3"
                                data-aos="zoom-in"
                                data-aos-duration="700">

                                <div class="shop-product-item">

                                    <a href="${href}">

                                        <div class="item-img">

                                            <img
                                                src="${img_urls || '{{ asset('assets/images/no-image.png') }}'}"
                                                alt="${element.product_name}"
                                                onerror="this.onerror=null;this.src='{{ asset('assets/images/no-image.png') }}';"
                                            >

                                        </div>

                                        <div class="item-content">

                                            <h5
                                                data-aos="fade-right"
                                                data-aos-duration="300">

                                                ${element.product_name}

                                            </h5>

                                            <h6>
                                                USD ${element.price}
                                            </h6>

                                        </div>

                                    </a>

                                </div>

                            </div>

                        `;

                    });


                    $('#filtered-products').html(html_data);

                }

            },

        });

    });

});


$(document).ready(function() {

    var urlParams =
        new URLSearchParams(window.location.search);

    var catValue =
        urlParams.get('cat');

    console.log(catValue);


    $('.category').each(function() {

        if ($(this).val() === catValue) {

            $(this).click();

        }

    });

});

</script>


<script>

const sidebarToggle =
    document.getElementById('sidebar-toggle');

const sidebarClose =
    document.getElementById('sidebar-close');

const sidebar =
    document.getElementById('shop-sidebar');

const overlay =
    document.getElementById('sidebar-overlay');


function openSidebar() {

    sidebar.classList.remove('-translate-x-full');

    overlay.classList.remove('hidden');

    document.body.classList.add('overflow-hidden');

}


function closeSidebar() {

    sidebar.classList.add('-translate-x-full');

    overlay.classList.add('hidden');

    document.body.classList.remove('overflow-hidden');

}


sidebarToggle?.addEventListener(
    'click',
    openSidebar
);

sidebarClose?.addEventListener(
    'click',
    closeSidebar
);

overlay?.addEventListener(
    'click',
    closeSidebar
);

</script>

@endpush