@extends('layouts.main')

@section('content')

<section class="testimonial-banner">
    <h2>Testimonials</h2>
    <p>Home / Testimonials</p>
</section>

@if($reviews->count())

<section class="testimonial-image-slider">

    <div class="testimonial-slider-track" id="testimonialSlider">

        @foreach($reviews as $review)

            <div class="testimonial-slide">

                @if($review->image)
                    <img
                        src="{{ asset('storage/' . $review->image) }}"
                        alt="{{ $review->name }}"
                    >
                @endif

            </div>

        @endforeach

    </div>

    @if($reviews->count() > 1)

        <button
            type="button"
            class="testimonial-slider-btn testimonial-prev"
            id="testimonialPrev"
            aria-label="Previous testimonial"
        >
            ‹
        </button>

        <button
            type="button"
            class="testimonial-slider-btn testimonial-next"
            id="testimonialNext"
            aria-label="Next testimonial"
        >
            ›
        </button>

    @endif

</section>

@else

<div class="no-testimonials">
    No testimonials available at the moment.
</div>

@endif


<style>

/* ============================
   TESTIMONIAL BANNER
============================ */

.testimonial-banner {
    text-align: center;
    padding: 40px 20px;
    background: #000;
    color: #fff;
    border-bottom: 1px solid rgba(212, 175, 55, 0.3);
}

.testimonial-banner h2 {
    font-size: 28px;
    font-weight: 700;
    letter-spacing: 3px;
    color: #d4af37;
    margin: 0;
}

.testimonial-banner p {
    font-size: 14px;
    color: #999;
    margin: 8px 0 0;
}


/* ============================
   FULL WIDTH IMAGE SLIDER
============================ */

.testimonial-image-slider {
    position: relative;
    width: 100%;
    overflow: hidden;
    background: #000;
    margin: 0;
    padding: 0;
}

.testimonial-slider-track {
    display: flex;
    width: 100%;
    transition: transform 0.6s ease-in-out;
}

.testimonial-slide {
    min-width: 100%;
    width: 100%;
    flex: 0 0 100%;
    margin: 0;
    padding: 0;
    line-height: 0;
}

.testimonial-slide img {
    display: block;
    width: 100%;
    height: auto;
    max-width: 100%;
    object-fit: cover;
}


/* ============================
   SLIDER BUTTONS
============================ */

.testimonial-slider-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);

    width: 50px;
    height: 50px;

    border: none;
    border-radius: 50%;

    background: rgba(0, 0, 0, 0.55);
    color: #fff;

    font-size: 34px;
    line-height: 1;

    cursor: pointer;
    z-index: 10;

    display: flex;
    align-items: center;
    justify-content: center;

    transition: all 0.3s ease;
}

.testimonial-slider-btn:hover {
    background: #d4af37;
    color: #000;
}

.testimonial-prev {
    left: 25px;
}

.testimonial-next {
    right: 25px;
}


/* ============================
   EMPTY STATE
============================ */

.no-testimonials {
    width: 100%;
    padding: 80px 20px;
    text-align: center;
    background: #000;
    color: #999;
}


/* ============================
   TABLET
============================ */

@media (max-width: 768px) {

    .testimonial-banner {
        padding: 30px 15px;
    }

    .testimonial-banner h2 {
        font-size: 24px;
    }

    .testimonial-slider-btn {
        width: 42px;
        height: 42px;
        font-size: 28px;
    }

    .testimonial-prev {
        left: 12px;
    }

    .testimonial-next {
        right: 12px;
    }

}


/* ============================
   MOBILE
============================ */

@media (max-width: 480px) {

    .testimonial-banner {
        padding: 25px 15px;
    }

    .testimonial-banner h2 {
        font-size: 21px;
        letter-spacing: 2px;
    }

    .testimonial-banner p {
        font-size: 12px;
    }

    .testimonial-slider-btn {
        width: 36px;
        height: 36px;
        font-size: 24px;
    }

    .testimonial-prev {
        left: 8px;
    }

    .testimonial-next {
        right: 8px;
    }

}

</style>

@endsection


@push('js')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const slider = document.getElementById('testimonialSlider');

    if (!slider) {
        return;
    }

    const slides = slider.children;
    const totalSlides = slides.length;

    if (totalSlides <= 1) {
        return;
    }

    const nextButton = document.getElementById('testimonialNext');
    const prevButton = document.getElementById('testimonialPrev');

    let currentIndex = 0;
    let autoSlide;


    function updateSlider() {

        slider.style.transform =
            `translateX(-${currentIndex * 100}%)`;

    }


    function nextSlide() {

        currentIndex =
            (currentIndex + 1) % totalSlides;

        updateSlider();

    }


    function previousSlide() {

        currentIndex =
            (currentIndex - 1 + totalSlides) % totalSlides;

        updateSlider();

    }


    nextButton.addEventListener('click', function () {

        nextSlide();

        restartAutoSlide();

    });


    prevButton.addEventListener('click', function () {

        previousSlide();

        restartAutoSlide();

    });


    /* ============================
       TOUCH / SWIPE
    ============================ */

    let startX = 0;

    slider.addEventListener('touchstart', function (e) {

        startX = e.touches[0].clientX;

    }, {
        passive: true
    });


    slider.addEventListener('touchend', function (e) {

        const endX = e.changedTouches[0].clientX;

        const difference = startX - endX;

        if (Math.abs(difference) > 50) {

            if (difference > 0) {
                nextSlide();
            } else {
                previousSlide();
            }

            restartAutoSlide();

        }

    }, {
        passive: true
    });


    /* ============================
       AUTO SLIDE
    ============================ */

    function startAutoSlide() {

        autoSlide = setInterval(function () {

            nextSlide();

        }, 5000);

    }


    function restartAutoSlide() {

        clearInterval(autoSlide);

        startAutoSlide();

    }


    startAutoSlide();

});

</script>

@endpush