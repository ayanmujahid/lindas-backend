
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>
	<script src='https://ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js'></script>
	<script src='https://sachinchoolur.github.io/lightslider/dist/js/lightslider.js'></script>



<script>
document.addEventListener("DOMContentLoaded", () => {

    const menu = document.getElementById("mobileMenu");
    const overlay = document.getElementById("overlay");
    const openBtn = document.getElementById("openMobileMenu");
    const closeBtn = document.getElementById("closeMenu");

    if (!menu || !overlay || !openBtn || !closeBtn) return;

    function openMenu() {
        menu.classList.remove("-translate-x-full");
        overlay.classList.remove("hidden");
        document.body.style.overflow = "hidden";
    }

    function closeMenu() {
        menu.classList.add("-translate-x-full");
        overlay.classList.add("hidden");
        document.body.style.overflow = "";
    }

    openBtn.addEventListener("click", openMenu);
    closeBtn.addEventListener("click", closeMenu);
    overlay.addEventListener("click", closeMenu);

});
</script>



<!--<script src="https://cdn.tailwindcss.com"></script>-->

<!-- jQuery (Required for FancyBox and Slick Slider) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>

<!-- FancyBox (For Lightbox Functionality) -->
<script src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>

<!-- AOS (Animate on Scroll) -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<!-- Font Awesome -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>


<!-- Custom JS (Place at the end to ensure it loads last) -->
<script src="{{url('assets/js/custom.js')}}"></script>

<script>
  const slider = document.getElementById("categorySlider");

  function slideLeft() {
    slider.scrollBy({ left: -300, behavior: 'smooth' });
  }

  function slideRight() {
    slider.scrollBy({ left: 300, behavior: 'smooth' });
  }
</script>

<script>
var swiper = new Swiper(".testimonial-slider", {
  slidesPerView: 1.2,
  spaceBetween: 30,
  loop: true,
  navigation: {
    nextEl: ".testimonial-next",
    prevEl: ".testimonial-prev",
  },
  breakpoints: {
    992: {
      slidesPerView: 1.5
    }
  }
});
</script>


<script>
  const openBtn = document.getElementById("openSearch");
  const closeBtn = document.getElementById("closeSearch");
  const modal = document.getElementById("searchModalCustom");

  openBtn.addEventListener("click", () => {
    modal.classList.add("active");
  });

  closeBtn.addEventListener("click", () => {
    modal.classList.remove("active");
  });

  // Close when clicking outside
  modal.addEventListener("click", (e) => {
    if (e.target === modal) {
      modal.classList.remove("active");
    }
  });
</script>