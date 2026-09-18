   

    <!-- Announcement -->
    <div class="py-2 text-center text-black text-sm uppercase tracking-widest"
        style="background: linear-gradient(90deg, rgba(212,174,84,1) 0%, rgba(248,224,166,1) 47%, rgba(212,174,84,1) 100%) !important;">
        Welcome To Our Store, Happy Shopping.
    </div>

    <header class="z-50 bg-white shadow">

        <!-- Mobile Search Bar -->
        <!-- Mobile Search Bar -->
<div class="lg:hidden px-1 py-2 bg-white border-b w-full relative">

    <div class="flex items-center gap-2 w-full">

        <input
            type="text"
            id="mobileSearchInput"
            class="flex-1 px-4 py-2 border rounded-md text-sm outline-none"
            placeholder="Search products..."
            autocomplete="off"
        >

        <button
            type="button"
            id="mobileSearchButton"
            class="bg-[#daba67] text-white px-4 py-2 rounded-md text-sm"
        >
            Search
        </button>

    </div>

    <!-- MOBILE AJAX RESULTS -->
    <div id="mobileSearchResults" class="mobile-search-results"></div>

</div>
        <div class="container mx-auto px-4 py-3 relative">


            <!-- MOBILE HEADER -->
            <div class="flex items-center justify-between lg:hidden relative h-[140px]">

                <!-- Hamburger menu -->
                <button id="openMobileMenu" class="p-2 z-10">
                    <svg id="menuIcon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <!-- Logo -->
                <a href="{{ route('/') }}" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2">
                    <img src="{{ url('assets/images/logo-new.png') }}"
                        class="w-[140px] h-auto rounded-full object-cover">
                </a>

                <!-- Cart icon -->
                <div class="relative z-10">
                    <a href="{{route('cart.index')}}"><i class="fa-solid fa-cart-shopping"></i></a>
                    <span class="absolute -top-2 -right-2 bg-yellow-500 text-white text-xs rounded-full px-1">0</span>
                    
                </div>

            </div>

            <!-- Mobile Tabs -->
            <div class="lg:hidden flex text-center text-sm font-semibold uppercase relative left-1/2 right-1/2 w-screen -translate-x-1/2">
    
    <a href="https://loveoffashion.net/product-categories/Sales" class="w-1/3 py-3 bg-[#daba67] text-black">
        Sale Items
    </a>

    <a href="https://loveoffashion.net/shop" class="w-1/3 py-3 bg-black text-white">
        Shop All
    </a>

    <a href="{{route('aboutUs')}}" class="w-1/3 py-3 bg-[#daba67] text-black">
        About Us
    </a>

</div>




            <!-- DESKTOP HEADER -->
            <!-- DESKTOP HEADER -->
<div class="hidden lg:flex items-center w-full justify-between py-3" style="gap: 24px;">
    <!-- LEFT: LOGO -->
    <a href="{{ route('/') }}" class="flex-shrink-0">
        <img src="{{ url('assets/images/logo-new.png') }}"
             class="rounded-full object-cover object-center"
             style="height: 150px; width: 120px;">
    </a>

    @php
        $categoryOrder = [
            'ACCESSORIES',
            'WALLETS',
            'BAGS',
            'SHOES',
            'CLOTHING',
            'SWIMWEAR',
            'KIDS',
            'SWISSWEAR',
            'BEDDING',
            'HOME DECOR',
            'PETS',
            'MID QUALITY',
            'HIGHEST QUALITY',
            'COLLECTION',
            'SALES',
            'ALL SALES',
            'CLEARANCE',
        ];
        $categories = $categories->sortBy(function ($category) use ($categoryOrder) {
            $position = array_search(strtoupper($category->clean_name), $categoryOrder);
            return $position === false ? count($categoryOrder) : $position;
        });
    @endphp

    <!-- CENTER: CATEGORIES -->
    <nav class="flex-1" style="min-width: 0;">
        <ul style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; list-style: none; margin: 0; padding: 0; row-gap: 6px; column-gap: 20px;">
            <li>
                <a href="{{ url('/') }}"
                   class="text-xs uppercase tracking-wider hover:text-yellow-500 font-bold"
                   style="white-space: nowrap;">
                    Home
                </a>
            </li>
            @foreach ($categories as $category)
                @if(strtolower($category->clean_name) === 'home')
                    @continue
                @endif
                <li>
                    <a href="{{ url('product-categories/' . $category->slug) }}"
                       class="text-xs uppercase tracking-wider hover:text-yellow-500 font-bold"
                       style="white-space: nowrap;">
                        {{ $category->clean_name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    <!-- RIGHT: ICONS -->
    <div class="flex-shrink-0" style="display: flex; align-items: center; gap: 16px; padding-left: 16px; border-left: 1px solid #e5e7eb;">
        <button id="openSearch">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
        <button data-bs-toggle="modal" href="#exampleModalToggle">
            <i class="fa-regular fa-user"></i>
        </button>
        <button>
            <i class="fa-regular fa-heart"></i>
        </button>
        <div class="relative">
            <a href="{{ route('cart.index') }}">
                <i class="fa-solid fa-cart-shopping"></i>
            </a>
            <span class="absolute -top-2 -right-2 bg-yellow-500 text-white text-xs rounded-full px-1">
                0
            </span>
        </div>
    </div>
</div>


        <!-- MOBILE NAV -->

        <div id="overlay"
     class="fixed inset-0 bg-black/50 hidden z-40"></div>

<!-- Sidebar -->
<aside id="mobileMenu"
    class="fixed top-0 left-0 h-full w-72 bg-white shadow-lg z-50
           -translate-x-full transition-transform duration-300 overflow-y-auto">

    <!-- Top -->
    <div class="flex justify-between p-4 border-b">
        
        <button id="closeMenu" class="text-xl">✕</button>
    </div>

    <!-- Links -->
    <a href="{{ url('/') }}" class="block p-3 text-bold border-b hover:text-yellow-500" style="
    font-weight: 600;
">HOME</a>

    @foreach ($categories as $category)
        @if(strtolower($category->clean_name) === 'home')
            @continue
        @endif

        <a href="{{ url('product-categories/' . $category->slug) }}"
           class="block p-3 border-b text-bold uppercase hover:text-yellow-500" style="
    font-weight: 600;
">
            {{ $category->clean_name }}
        </a>
    @endforeach
     <a href="#exampleModalToggle" data-bs-toggle="modal" class="block p-3 border-b hover:text-yellow-500">
  <i class="fa-regular fa-user"></i> Login
</a>


</aside>

        <!-- Search Modal -->
        <!-- AJAX SEARCH -->
<!-- Search Modal -->
<div id="searchModalCustom" class="search-modal">

    <div class="search-box">

        <!-- Close Button -->
        <button id="closeSearch" class="close-btn">&times;</button>

        <!-- Search Form -->
        <div class="search-form">
            <input
                type="text"
                id="ajaxSearchInput"
                placeholder="Search products..."
                class="search-input"
                autocomplete="off"
            >

            <button
                type="button"
                id="ajaxSearchButton"
                class="search-btn"
            >
                Search
            </button>
        </div>

        <!-- AJAX RESULTS -->
        <div id="ajaxSearchResults" class="ajax-search-results"></div>

    </div>

</div>

    </header>
    {{-- <button class="close"><i class="fa-regular fa-circle-xmark" style="display: none;"></i><i class="fa-solid fa-bars"></i></button> --}}
    <!--<div id="preloader">-->
    <!--    <div class="loader-wrapper">-->

            <!-- SVG Circular Progress -->
    <!--        <svg class="progress-ring" width="120" height="120">-->
    <!--            <circle class="progress-bg" cx="60" cy="60" r="50"></circle>-->
    <!--            <circle class="progress-bar" cx="60" cy="60" r="50"></circle>-->
    <!--        </svg>-->

            <!-- Logo -->
    <!--        <img src="{{ url('assets/images/logo-new.png') }}" alt="Logo" class="loader-logo">-->

            <!-- Percentage -->
    <!--        <div class="progress-text">0%</div>-->
    <!--    </div>-->
    <!--</div>-->
    <style>
        /* =========================================================
   AJAX SEARCH RESULTS
========================================================= */

.ajax-search-results {
    width: 100%;
    background: #fff;
    border: 1px solid #e5e5e5;
    border-top: none;
    display: none;
    position: relative;
    z-index: 99999;
}

.ajax-search-results.active {
    display: block;
}


/* =========================================================
   PRODUCT GRID
========================================================= */

.ajax-search-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    width: 100%;
    box-sizing: border-box;
}


/* =========================================================
   PRODUCT ITEM
========================================================= */

.ajax-search-item {
    display: flex;
    align-items: center;
    gap: 12px;

    min-width: 0;
    width: 100%;
    box-sizing: border-box;

    min-height: 116px;
    padding: 14px;

    background: #fff;

    text-decoration: none !important;

    border-right: 1px solid #e5e5e5;
    border-bottom: 1px solid #e5e5e5;

    overflow: hidden;
}

.ajax-search-item:hover {
    background: #fafafa;
}


/* =========================================================
   IMAGE
========================================================= */

.ajax-search-image {
    width: 65px;
    height: 88px;

    min-width: 65px;
    max-width: 65px;

    flex: 0 0 65px;

    overflow: hidden;
    background: #f5f5f5;
}


.ajax-search-image img {
    width: 100%;
    height: 100%;

    display: block;

    object-fit: cover;
}



/* =========================================================
   NO IMAGE
========================================================= */

.ajax-search-no-image {
    width: 100%;
    height: 100%;

    display: flex;
    align-items: center;
    justify-content: center;

    color: #ccc;
    font-size: 22px;
}


/* =========================================================
   PRODUCT INFORMATION
========================================================= */

.ajax-search-info {
    min-width: 0;
    max-width: 100%;
    flex: 1;
    overflow: hidden;
}


/* PRODUCT NAME */

.ajax-search-name {
    color: #222;

    font-size: 14px;
    font-weight: 500;

    line-height: 1.3;

    margin-bottom: 8px;

    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* PRICE */

.ajax-search-price {
    color: #d4af37;

    font-size: 14px;
    font-weight: 600;

    white-space: nowrap;
}

.ajax-search-old-price {
    color: #999;
    text-decoration: line-through;
    font-weight: 400;
    margin-right: 4px;
}

/* =========================================================
   VIEW ALL
========================================================= */

.ajax-search-view-all {
    display: block;

    width: 100%;

    padding: 15px 20px;

    text-align: center;

    background: #fff;

    color: #333;

    font-size: 13px;
    font-weight: 600;

    text-decoration: none !important;

    border-top: 1px solid #e5e5e5;

    transition: all 0.2s ease;
}

.ajax-search-view-all:hover {
    background: #d4af37;
    color: #000;
}


/* =========================================================
   EMPTY
========================================================= */

.ajax-search-empty {
    grid-column: 1 / -1;

    padding: 25px;

    text-align: center;

    color: #777;

    font-size: 14px;
}


/* =========================================================
   LOADING
========================================================= */

.ajax-search-loading {
    padding: 20px;

    text-align: center;

    color: #777;

    font-size: 14px;
}


/* =========================================================
   TABLET
========================================================= */

@media (max-width: 900px) {

    .ajax-search-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

}

@media (max-width: 576px) {

    .ajax-search-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .ajax-search-item {
        padding: 10px;
        gap: 8px;
        min-height: 90px;
    }

    .ajax-search-image {
        width: 55px;
        height: 70px;
        min-width: 55px;
        max-width: 55px;
        flex-basis: 55px;
    }

    .ajax-search-name {
        font-size: 12px;
    }

    .ajax-search-price {
        font-size: 12px;
    }

}

@media (max-width: 767px) {
    .mobile-header {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 9999;
        transition: transform 0.3s ease;
    }

    .mobile-header.header-hidden {
        transform: translateY(-100%);
    }
}
    </style>
@push('css')

<style>
    
</style>
@endpush

   @push('js')
   
   <script>
       
   </script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | DESKTOP SEARCH
    |--------------------------------------------------------------------------
    */

    const openSearch = document.getElementById('openSearch');
    const closeSearch = document.getElementById('closeSearch');

    const searchModal = document.getElementById('searchModalCustom');

    const desktopInput = document.getElementById('ajaxSearchInput');
    const desktopButton = document.getElementById('ajaxSearchButton');
    const desktopResults = document.getElementById('ajaxSearchResults');


    /*
    |--------------------------------------------------------------------------
    | MOBILE SEARCH
    |--------------------------------------------------------------------------
    */

    const mobileInput = document.getElementById('mobileSearchInput');
    const mobileButton = document.getElementById('mobileSearchButton');
    const mobileResults = document.getElementById('mobileSearchResults');


    /*
    |--------------------------------------------------------------------------
    | SEARCH TIMERS
    |--------------------------------------------------------------------------
    */

    let desktopTimer = null;
    let mobileTimer = null;


    /*
    |--------------------------------------------------------------------------
    | AJAX SEARCH FUNCTION
    |--------------------------------------------------------------------------
    */

    function performSearch(input, results) {

        if (!input || !results) {
            return;
        }

        const search = input.value.trim();


        /*
        |--------------------------------------------------------------------------
        | Empty Search
        |--------------------------------------------------------------------------
        */

        if (search.length === 0) {

            results.innerHTML = '';

            results.classList.remove('active');

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Loading
        |--------------------------------------------------------------------------
        */

        results.innerHTML = `
            <div class="ajax-search-loading">
                Searching...
            </div>
        `;

        results.classList.add('active');


        /*
        |--------------------------------------------------------------------------
        | AJAX REQUEST
        |--------------------------------------------------------------------------
        */

        fetch(
            "{{ route('ajax.product.search') }}?q=" +
            encodeURIComponent(search),
            {
                method: 'GET',

                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            }
        )

        .then(function (response) {

            if (!response.ok) {
                throw new Error('Search request failed');
            }

            return response.json();

        })

        .then(function (data) {

            /*
            IMPORTANT:
            Blade partial already contains
            VIEW ALL RESULTS.

            So DO NOT append it here.
            */

            results.innerHTML = data.html || '';

            results.classList.add('active');

        })

        .catch(function (error) {

            console.error('Search error:', error);

            results.innerHTML = `
                <div class="ajax-search-empty">
                    Unable to search products.
                </div>
            `;

            results.classList.add('active');

        });

    }


    /*
    |--------------------------------------------------------------------------
    | DESKTOP - OPEN SEARCH MODAL
    |--------------------------------------------------------------------------
    */

    if (openSearch) {

        openSearch.addEventListener('click', function (e) {

            e.preventDefault();

            if (!searchModal) {
                return;
            }

            searchModal.classList.add('active');

            setTimeout(function () {

                if (desktopInput) {
                    desktopInput.focus();
                }

            }, 100);

        });

    }


    /*
    |--------------------------------------------------------------------------
    | DESKTOP - CLOSE SEARCH
    |--------------------------------------------------------------------------
    */

    if (closeSearch) {

        closeSearch.addEventListener('click', function (e) {

            e.preventDefault();

            if (searchModal) {
                searchModal.classList.remove('active');
            }

            if (desktopInput) {
                desktopInput.value = '';
            }

            if (desktopResults) {

                desktopResults.innerHTML = '';

                desktopResults.classList.remove('active');

            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | DESKTOP - TYPE SEARCH
    |--------------------------------------------------------------------------
    */

    if (desktopInput) {

        desktopInput.addEventListener('input', function () {

            clearTimeout(desktopTimer);

            desktopTimer = setTimeout(function () {

                performSearch(
                    desktopInput,
                    desktopResults
                );

            }, 300);

        });


        /*
        |--------------------------------------------------------------------------
        | DESKTOP - ENTER
        |--------------------------------------------------------------------------
        */

        desktopInput.addEventListener('keydown', function (e) {

            if (e.key === 'Enter') {

                e.preventDefault();

                clearTimeout(desktopTimer);

                performSearch(
                    desktopInput,
                    desktopResults
                );

            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | DESKTOP - SEARCH BUTTON
    |--------------------------------------------------------------------------
    */

    if (desktopButton) {

        desktopButton.addEventListener('click', function () {

            performSearch(
                desktopInput,
                desktopResults
            );

        });

    }


    /*
    |--------------------------------------------------------------------------
    | DESKTOP - CLICK OUTSIDE MODAL
    |--------------------------------------------------------------------------
    */

    if (searchModal) {

        searchModal.addEventListener('click', function (e) {

            if (e.target === searchModal) {

                searchModal.classList.remove('active');

                if (desktopInput) {
                    desktopInput.value = '';
                }

                if (desktopResults) {

                    desktopResults.innerHTML = '';

                    desktopResults.classList.remove('active');

                }

            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | MOBILE - LIVE SEARCH
    |--------------------------------------------------------------------------
    */

    if (mobileInput) {

        mobileInput.addEventListener('input', function () {

            clearTimeout(mobileTimer);

            mobileTimer = setTimeout(function () {

                performSearch(
                    mobileInput,
                    mobileResults
                );

            }, 300);

        });


        /*
        |--------------------------------------------------------------------------
        | MOBILE - ENTER
        |--------------------------------------------------------------------------
        */

        mobileInput.addEventListener('keydown', function (e) {

            if (e.key === 'Enter') {

                e.preventDefault();

                clearTimeout(mobileTimer);

                performSearch(
                    mobileInput,
                    mobileResults
                );

            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | MOBILE - SEARCH BUTTON
    |--------------------------------------------------------------------------
    */

    if (mobileButton) {

        mobileButton.addEventListener('click', function () {

            performSearch(
                mobileInput,
                mobileResults
            );

        });

    }

});
</script>



@endpush