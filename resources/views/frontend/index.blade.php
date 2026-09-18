@extends ('layouts.main')
@section('content')
    <section class="relative min-h-[65vh] lg:min-h-[85vh] overflow-hidden">

        <div class="hero-slide absolute inset-0 transition-opacity duration-700">
            <img src="{{url('assets/images/banner-1.jpeg')}}" class="w-full h-full object-fill">
            <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/30 to-transparent"></div>
        </div>

        <div class="hero-slide absolute inset-0 transition-opacity duration-700">
            <img src="{{url('assets/images/banner-2.png')}}" class="w-full h-full object-fill">
            <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/30 to-transparent"></div>
        </div>

        <div class="hero-slide absolute inset-0 transition-opacity duration-700">
            <img src="{{url('assets/images/banner-3.jpeg')}}" class="w-full h-full object-fill">
            <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/30 to-transparent"></div>
        </div>

        <div class="absolute bottom-16 left-1/2 -translate-x-1/2 flex gap-3 z-20 mt-5">

            <a href="https://loveoffashion.net/product-categories/all-sales"
                class="bg-[#D4AF37] text-black uppercase text-sm
              w-[160px] h-[51px] flex items-center justify-center
              sm:w-auto sm:h-auto sm:px-6 sm:py-3">
                Shop Now
            </a>

            <!-- <a href="#"
                class="border border-white text-white uppercase text-sm
              w-[160px] h-[51px] flex items-center justify-center
              sm:w-auto sm:h-auto sm:px-6 sm:py-3">
                View Sale
            </a> -->

        </div>
        <div class="hero-dots absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-3 z-20">

            <button class="hero-dot h-2.5 w-8 rounded-full bg-[#D4AF37]"></button>
            <button class="hero-dot h-2.5 w-2.5 rounded-full bg-white/40"></button>
            <button class="hero-dot h-2.5 w-2.5 rounded-full bg-white/40"></button>

        </div>

    </section>

<section class="py-20">
    <div class="container mx-auto px-4">

        <h2 class="text-center text-4xl font-bold mb-12">
            Shop by Collection
        </h2>

        <!-- Updated Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Luxury Accessories -->
            <a href="https://loveoffashion.net/product-categories/bags"
               class="group relative overflow-hidden aspect-[2/3]">

                <img src="{{url('assets/images/luxury.jpeg')}}"
                     class="h-full w-full object-cover border-4 border-[#D4AF37] transition-transform duration-500 group-hover:scale-110">

                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                <div class="absolute inset-0 bg-yellow-500/0 transition duration-500 group-hover:bg-yellow-500/10"></div>

                <div class="absolute bottom-0 p-5 text-white">
                    <h3 class="text-xl font-semibold">Luxury Bags</h3>
                    <span class="text-xs uppercase tracking-wider text-yellow-300 inline-block mt-2 transition-transform duration-300 group-hover:translate-x-2">
                        Shop Now →
                    </span>
                </div>
            </a>

            <!-- Beauty Suppliers -->
            <a href="https://loveoffashion.net/product-categories/accessories"
               class="group relative overflow-hidden aspect-[2/3]">

                <img src="{{url('assets/images/accessories-image.jpeg')}}"
                     class="h-full w-full object-cover border-4 border-[#D4AF37] transition-transform duration-500 group-hover:scale-110">

                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                <div class="absolute inset-0 bg-yellow-500/0 transition duration-500 group-hover:bg-yellow-500/10"></div>

                <div class="absolute bottom-0 p-5 text-white">
                    <h3 class="text-xl font-semibold">Accessories</h3>
                    <span class="text-xs uppercase tracking-wider text-yellow-300 inline-block mt-2 transition-transform duration-300 group-hover:translate-x-2">
                        Shop Now →
                    </span>
                </div>
            </a>

            <!-- Home Decor -->
            <a href="https://loveoffashion.net/product-categories/shoes"
               class="group relative overflow-hidden aspect-[2/3]">

                <img src="{{url('assets/images/shoes.jpg')}}"
                     class="h-full w-full object-cover border-4 border-[#D4AF37] transition-transform duration-500 group-hover:scale-110">

                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                <div class="absolute inset-0 bg-yellow-500/0 transition duration-500 group-hover:bg-yellow-500/10"></div>

                <div class="absolute bottom-0 p-5 text-white">
                    <h3 class="text-xl font-semibold">Shoes</h3>
                    <span class="text-xs uppercase tracking-wider text-yellow-300 inline-block mt-2 transition-transform duration-300 group-hover:translate-x-2">
                        Shop Now →
                    </span>
                </div>
            </a>

            <!-- Sweet Easy -->
            <a href="https://loveoffashion.net/product-categories/clothing"
               class="group relative overflow-hidden aspect-[2/3]">

                <img src="{{url('assets/images/clothing.jpeg')}}"
                     class="h-full w-full object-cover border-4 border-[#D4AF37] transition-transform duration-500 group-hover:scale-110">

                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                <div class="absolute inset-0 bg-yellow-500/0 transition duration-500 group-hover:bg-yellow-500/10"></div>

                <div class="absolute bottom-0 p-5 text-white">
                    <h3 class="text-xl font-semibold">Clothing</h3>
                    <span class="text-xs uppercase tracking-wider text-yellow-300 inline-block mt-2 transition-transform duration-300 group-hover:translate-x-2">
                        Shop Now →
                    </span>
                </div>
            </a>

        </div>

    </div>
</section>

    

    <section class="py-28 lg:py-40"
        style="background:linear-gradient(90deg, rgba(212,174,84,1) 0%, rgba(248,224,166,1) 47%, rgba(212,174,84,1) 100%) !important;">

        <div class="container mx-auto px-4 text-center">

            <h2 class="text-3xl lg:text-4xl font-bold tracking-[0.3em] uppercase text-black mb-4">
                ON GOING SALE
            </h2>

            <h2 class="text-4xl lg:text-6xl font-bold text-white mb-6">
                FLAT 50% OFF
            </h2>

            <a href="https://loveoffashion.net/product-categories/Sales"
                class="inline-block bg-black text-white px-10 py-4 text-sm font-semibold tracking-wider uppercase rounded-md transition-all duration-300 hover:bg-white hover:text-black">
                Visit Shop Now
            </a>

        </div>

    </section>
    
    
    
    <section class="py-20">
    <div class="container mx-auto px-4">

        <h2 class="text-center text-4xl font-bold mb-12">
            Shop by Collection
        </h2>

        <!-- Updated Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Women -->
            <a href="https://loveoffashion.net/product-categories/kids"
               class="group relative overflow-hidden aspect-[2/3]">

                <img src="{{url('assets/images/kids.jpeg')}}"
                     class="h-full w-full object-cover border-4 border-[#D4AF37] transition-transform duration-500 group-hover:scale-110">

                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                <div class="absolute inset-0 bg-yellow-500/0 transition duration-500 group-hover:bg-yellow-500/10"></div>

                <div class="absolute bottom-0 p-5 text-white">
                    <h3 class="text-xl font-semibold">Kids</h3>
                    <span class="text-xs uppercase tracking-wider text-yellow-300 inline-block mt-2 transition-transform duration-300 group-hover:translate-x-2">
                        Shop Now →
                    </span>
                </div>
            </a>

            <!-- Men -->
            <a href="https://loveoffashion.net/product-categories/home-decor"
               class="group relative overflow-hidden aspect-[2/3]">

                <img src="{{url('assets/images/home-decor.jpeg')}}"
                     class="h-full w-full object-cover border-4 border-[#D4AF37] transition-transform duration-500 group-hover:scale-110">

                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                <div class="absolute inset-0 bg-yellow-500/0 transition duration-500 group-hover:bg-yellow-500/10"></div>

                <div class="absolute bottom-0 p-5 text-white">
                    <h3 class="text-xl font-semibold">Home Decors</h3>
                    <span class="text-xs uppercase tracking-wider text-yellow-300 inline-block mt-2 transition-transform duration-300 group-hover:translate-x-2">
                        Shop Now →
                    </span>
                </div>
            </a>

            <!-- Girls -->
            <a href="https://loveoffashion.net/product-categories/bedding"
               class="group relative overflow-hidden aspect-[2/3]">

                <img src="{{url('assets/images/beddings.jpeg')}}"
                     class="h-full w-full object-cover border-4 border-[#D4AF37] transition-transform duration-500 group-hover:scale-110">

                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                <div class="absolute inset-0 bg-yellow-500/0 transition duration-500 group-hover:bg-yellow-500/10"></div>

                <div class="absolute bottom-0 p-5 text-white">
                    <h3 class="text-xl font-semibold">Beddings</h3>
                    <span class="text-xs uppercase tracking-wider text-yellow-300 inline-block mt-2 transition-transform duration-300 group-hover:translate-x-2">
                        Shop Now →
                    </span>
                </div>
            </a>

            <!-- Boys -->
            <a href="https://loveoffashion.net/product-categories/design-collection"
               class="group relative overflow-hidden aspect-[2/3]">

                <img src="{{url('assets/images/sales.jpeg')}}"
                     class="h-full w-full object-cover border-4 border-[#D4AF37] transition-transform duration-500 group-hover:scale-110">

                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                <div class="absolute inset-0 bg-yellow-500/0 transition duration-500 group-hover:bg-yellow-500/10"></div>

                <div class="absolute bottom-0 p-5 text-white">
                    <h3 class="text-xl font-semibold">Collection</h3>
                    <span class="text-xs uppercase tracking-wider text-yellow-300 inline-block mt-2 transition-transform duration-300 group-hover:translate-x-2">
                        Shop Now →
                    </span>
                </div>
            </a>

        </div>

    </div>
</section>
    
    
    
    

    

    <section class="py-24 bg-black text-center text-white relative">

        <div class="max-w-xl mx-auto px-4"> <!-- ⭐ IMPORTANT FIX -->

            <!-- TOP LINE -->
            <div class="w-100 h-[1px] bg-[#daba67] mx-auto mb-8 opacity-70"></div>

            <!-- HEADING -->
            <h2 class="text-[28px] md:text-[34px] font-semibold text-[#C6A85B] mb-4 tracking-wide">
                Stay in Style
            </h2>

            <!-- SUBTEXT -->
            <p class="text-[#daba67] text-[15px] leading-relaxed mx-auto mb-10">
                Subscribe to receive exclusive offers, new arrivals, and style inspiration.
            </p>
<form action="{{ route('newsletterSubmit') }}" method="POST">
    @csrf

    <input
        type="email"
        name="email"
        value="{{ old('email') }}"
        placeholder="Your email address"
        required
        class="w-full bg-black border border-[#2a2a2a]
               focus:border-[#C6A85B]
               text-white placeholder-[#6b7280]
               px-5 py-2.5 rounded-md
               outline-none transition mb-4"
    >

    <button
        type="submit"
        class="w-full py-2.5 rounded-md
               bg-[#daba67] text-black
               font-semibold uppercase tracking-wider
               hover:bg-[#d4b46a] transition"
    >
        SUBSCRIBE
    </button>

    <div class="w-full h-[1px] bg-[#C6A85B] mx-auto mt-10 opacity-70"></div>
</form>


        </div>

    </section>

    <section class="py-20 lg:py-28 bg-white">
    <div class="container mx-auto px-4">
 
        <!-- HEADING -->
        <div class="text-center mb-14">
            <p class="text-xs tracking-[0.3em] uppercase text-yellow-600 mb-3">
                We're Here For You
            </p>
            <h2 class="text-4xl lg:text-6xl font-light italic">
                Get in touch
            </h2>
        </div>
 
        <!-- CONTENT GRID -->
        <div class="contact-grid grid lg:grid-cols-5 gap-10 lg:gap-14 max-w-5xl mx-auto">
 
            <!-- CONTACT FORM -->
            <form action="{{route('contactUsSubmit')}}" method="POST" class="lg:col-span-3 space-y-6">
                @csrf
 
                <div class="grid sm:grid-cols-2 gap-6">
                    <input type="text" name="first_name" placeholder="First Name"
                        class="w-full px-1 py-3 border-b border-gray-300 bg-transparent text-sm focus:outline-none focus:border-yellow-600">
                    <input type="text" name="last_name" placeholder="Last Name"
                        class="w-full px-1 py-3 border-b border-gray-300 bg-transparent text-sm focus:outline-none focus:border-yellow-600">
                    <input type="email" name="email" placeholder="Email"
                        class="w-full px-1 py-3 border-b border-gray-300 bg-transparent text-sm focus:outline-none focus:border-yellow-600">
                </div>
 
                <div class="grid sm:grid-cols-2 gap-6">
                    <input type="tel" name="phone" placeholder="Phone"
                        class="w-full px-1 py-3 border-b border-gray-300 bg-transparent text-sm focus:outline-none focus:border-yellow-600">
                    <!--<input type="text" name="company" placeholder="Company"-->
                    <!--    class="w-full px-1 py-3 border-b border-gray-300 bg-transparent text-sm focus:outline-none focus:border-yellow-600">-->
                </div>
 
                <textarea name="message" rows="4" placeholder="Message"
                    class="w-full px-1 py-3 border-b border-gray-300 bg-transparent text-sm focus:outline-none focus:border-yellow-600 resize-none"></textarea>
 
                <div class="pt-4 flex justify-center">
                    <button type="submit"
                        class="bg-black text-white w-full sm:w-[300px] py-3 uppercase tracking-wider transition-all duration-300 hover:bg-yellow-600">
                        Send Message
                    </button>
                </div>
 
            </form>
 
            <!-- CONTACT INFO CARD -->
            <!-- CONTACT INFO CARD -->
<div class="lg:col-span-2 flex items-center">
    <div class="contact-info-card bg-black p-8 lg:p-10 text-center text-white w-full">
        
        <!-- Star Icon -->
        <svg xmlns="http://www.w3.org/2000/svg"
            class="h-8 w-8 mx-auto mb-5 text-gray-400"
            fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 .587l3.668 7.568L24 9.75l-6 5.847L19.335 24 12 20.126 4.665 24 6 15.597 0 9.75l8.332-1.595z" />
        </svg>

        <!-- Phone -->
        <a href="tel:+13479440356"
            class="block text-2xl lg:text-3xl font-bold mb-6"
            style="color:#D4AF37 !important;">
            +1 (347) 944-0356
        </a>

        <div class="space-y-3">

            <!-- EMAIL -->
            <div class="flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-4 w-4 shrink-0 text-yellow-400/60"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-width="2"
                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>

                <a href="mailto:loveoffashionnny@gmail.com"
                    style="color:#D4AF37 !important;">
                    Loveoffashionnny@gmail.com
                </a>
            </div>

            <!-- HOURS -->
            <div class="flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-4 w-4 shrink-0 text-yellow-400/60"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-width="2"
                        d="M3 5a2 2 0 012-2h3l2 5-2 2a16 16 0 006 6l2-2 5 2v3a2 2 0 01-2 2C10 21 3 14 3 5z" />
                </svg>

                <span class="text-sm text-yellow-200">
                    Mon – Sat, 10am – 6pm
                </span>
            </div>

        </div>
    </div>
</div>
 
        </div>
    </div>
</section>

@endsection

@push('css')
<style>
     /*@media (max-width: 1023px) {*/
     /*       .contact-info-card {*/
     /*           margin-left: calc(-50vw + 50%);*/
     /*           margin-right: calc(-50vw + 50%);*/
     /*           width: 100vw;*/
     /*       }*/
     /*   }*/
        
        /* Mobile: make contact card completely edge-to-edge */
@media (max-width: 1023px) {

    .contact-grid {
        width: 100vw !important;
        max-width: none !important;
        margin-left: calc(50% - 50vw) !important;
        margin-right: calc(50% - 50vw) !important;
    }

    .contact-info-card {
        width: 100% !important;
        margin: 0 !important;
    }

}
</style>
@endpush