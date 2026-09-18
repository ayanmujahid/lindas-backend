function toggleMenu() {
  const menu = document.getElementById("mobileMenu");
  menu.classList.toggle("hidden");

  if (!menu.classList.contains("hidden")) {
    document.body.style.overflow = "hidden";
  } else {
    document.body.style.overflow = "";
  }
}

// Optional: close menu on link click
function linkClick() {
  document.getElementById("mobileMenu").classList.add("hidden");
  document.body.style.overflow = "";
}

function toggleSubmenu(name) {
  const submenu = document.getElementById("submenu-" + name);
  submenu.classList.toggle("hidden");
}


document.addEventListener("DOMContentLoaded", function () {

  let slides = document.querySelectorAll(".hero-slide");
  let dotsContainer = document.querySelector(".hero-dots");

  let current = 0;

  function showSlide(index) {

    slides.forEach((slide, i) => {
      slide.style.opacity = i === index ? "1" : "0";
      slide.style.zIndex = i === index ? "10" : "0";
    });

    document.querySelectorAll(".hero-dot").forEach((dot, i) => {
      dot.classList.toggle("bg-[#D4AF37]", i === index);
      dot.classList.toggle("bg-white/40", i !== index);
    });

  }

  function nextSlide() {
    current = (current + 1) % slides.length;
    showSlide(current);
  }

  setInterval(nextSlide, 5000);

  showSlide(0);

});