
     $('.slider-for').slick({
   slidesToShow: 1,
   slidesToScroll: 1,
   arrows: false,
   fade: true,
   asNavFor: '.slider-nav'
 });
 $('.slider-nav').slick({
   slidesToShow: 4,
   slidesToScroll: 1,
   asNavFor: '.slider-for',
   dots: true,
   focusOnSelect: true
 });

 $('a[data-slide]').click(function(e) {
   e.preventDefault();
   var slideno = $(this).data('slide');
   $('.slider-nav').slick('slickGoTo', slideno - 1);
 });


document.addEventListener("DOMContentLoaded", function() {
    const deleteButton = document.querySelector('.delete-product');
    const rowRel = document.querySelector('.dell');

    deleteButton.addEventListener('click', function() {
        rowRel.classList.add('d-none'); // Add the 'd-none' class to hide the row
    });
});


document.addEventListener("DOMContentLoaded", function() {
  const buttons = document.querySelectorAll('.shipping-left ul label button');

  buttons.forEach(function(button) {
    button.addEventListener('click', function() {
      // Remove background color and hide icon from all buttons
      buttons.forEach(function(btn) {
        btn.style.backgroundColor = 'transparent';
        btn.querySelector('i').style.display = 'none';
        btn.style.border = '1px solid #000'; // Reset border to solid black
      });

      // Add background color and show icon for the clicked button
      this.style.backgroundColor = '#FF000C';
      this.querySelector('i').style.display = 'inline-block';
      this.style.border = '2px solid transparent'; // Set border to transparent
    });
  });

  // Set initial state
  buttons.forEach(function(btn) {
    btn.style.backgroundColor = 'transparent';
    btn.querySelector('i').style.display = 'none';
    btn.style.border = '1px solid #000'; // Set initial border to solid black
  });
});



document.addEventListener('DOMContentLoaded', function () {
    const decrementButton = document.querySelector('.quantity-counter .decrement');
    const incrementButton = document.querySelector('.quantity-counter .increment');
    const quantityLabel = document.querySelector('.quantity-counter label');

    let quantity = 1;

    // Function to increment the quantity
    function incrementQuantity() {
        quantity++;
        updateQuantityLabel();
    }

    // Function to decrement the quantity
    function decrementQuantity() {
        if (quantity > 1) {
            quantity--;
            updateQuantityLabel();
        }
    }

    // Function to update the quantity label
    function updateQuantityLabel() {
        quantityLabel.textContent = quantity;
    }

    // Add event listener to decrement button
    decrementButton.addEventListener('click', decrementQuantity);

    // Add event listener to increment button
    incrementButton.addEventListener('click', incrementQuantity);
});





document.addEventListener('DOMContentLoaded', function () {
    const decrementButton = document.querySelector('.quantity-meter .decrement');
    const incrementButton = document.querySelector('.quantity-meter .increment');
    const quantityDisplay = document.querySelector('.quantity-meter span');

    let quantity = 0;

    // Function to increment the quantity
    function incrementQuantity() {
        quantity++;
        updateQuantityDisplay();
    }

    // Function to decrement the quantity
    function decrementQuantity() {
        if (quantity > 0) {
            quantity--;
            updateQuantityDisplay();
        }
    }

    // Function to update the quantity display
    function updateQuantityDisplay() {
        quantityDisplay.textContent = quantity;
    }

    // Add event listener to decrement button
    decrementButton.addEventListener('click', decrementQuantity);

    // Add event listener to increment button
    incrementButton.addEventListener('click', incrementQuantity);
});





$('#lightSlider').slick	({
        gallery: true,
        item: 1,
        arrows: true,
        loop: true,
        slideMargin: 0,
        thumbItem: 6
    });



// document.addEventListener('DOMContentLoaded', function () {
//     const divs = document.querySelectorAll('.select-button');

//     divs.forEach(div => {
//         const buttons = div.querySelectorAll('ul li');
        
//         buttons.forEach(button => {
//             button.addEventListener('click', function() {
//                 this.style.opacity = '1';
//                 const icon = this.querySelector('i');
//                 if (icon) {
//                     icon.style.opacity = '1';
//                 }
                
             
//                 buttons.forEach(btn => {
//                     if (btn !== this) {
//                         btn.style.opacity = '0.1';
//                         const otherIcon = btn.querySelector('i');
//                         if (otherIcon) {
//                             otherIcon.style.opacity = '0.1';
//                         }
//                     }
//                 });
//             });
//         });
//     });
// });


document.addEventListener('DOMContentLoaded', function () {
  const divs = document.querySelectorAll('.select-button');

  divs.forEach(div => {
      const buttons = div.querySelectorAll('ul li');
      
      buttons.forEach(button => {
          button.addEventListener('click', function() {
              // Toggle opacity of icon
              const icon = this.querySelector('i');
              if (icon) {
                  if (icon.style.opacity === '1') {
                      icon.style.opacity = '0'; // Deselect icon
                  } else {
                      icon.style.opacity = '1'; // Select icon
                  }
              }
          });
      });
  });
});





AOS.init();



$('add-class').slick({
  dots: false,
  arrows: false,
  infinite: true,
  speed: 300,
  slidesToShow: 4,
  slidesToScroll: 1,
  responsive: [
    {
      breakpoint: 1024,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,
        infinite: true,
        dots: true
      }
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1
      }
    }
    // You can unslick at a given breakpoint now by adding:
    // settings: "unslick"
    // instead of a settings object
  ]
});











// Gallery
// 

$(document).ready(function(){

    $(".filter-button").click(function(){
        var value = $(this).attr('data-filter');
        
        if(value == "all")
        {
            //$('.filter').removeClass('hidden');
            $('.filter').show('1000');
        }
        else
        {
//            $('.filter[filter-item="'+value+'"]').removeClass('hidden');
//            $(".filter").not('.filter[filter-item="'+value+'"]').addClass('hidden');
            $(".filter").not('.'+value).hide('3000');
            $('.filter').filter('.'+value).show('3000');
            
        }
    });
    
    if ($(".filter-button").removeClass("active")) {
$(this).removeClass("active");
}
$(this).addClass("active");

});








// Menu Js
(function($) {
$.fn.menumaker = function(options) {  
 var cssmenu = $(this), settings = $.extend({
   format: "dropdown",
   sticky: false
 }, options);
 return this.each(function() {
   $(this).find(".button").on('click', function(){
     $(this).toggleClass('menu-opened');
     var mainmenu = $(this).next('ul');
     if (mainmenu.hasClass('open')) { 
       mainmenu.slideToggle().removeClass('open');
     }
     else {
       mainmenu.slideToggle().addClass('open');
       if (settings.format === "dropdown") {
         mainmenu.find('ul').show();
       }
     }
   });
   cssmenu.find('li ul').parent().addClass('has-sub');
multiTg = function() {
     cssmenu.find(".has-sub").prepend('<span class="submenu-button"></span>');
     cssmenu.find('.submenu-button').on('click', function() {
       $(this).toggleClass('submenu-opened');
       if ($(this).siblings('ul').hasClass('open')) {
         $(this).siblings('ul').removeClass('open').slideToggle();
       }
       else {
         $(this).siblings('ul').addClass('open').slideToggle();
       }
     });
   };
   if (settings.format === 'multitoggle') multiTg();
   else cssmenu.addClass('dropdown');
   if (settings.sticky === true) cssmenu.css('position', 'fixed');
resizeFix = function() {
  var mediasize = 1000;
     if ($( window ).width() > mediasize) {
       cssmenu.find('ul').show();
     }
     if ($(window).width() <= mediasize) {
       cssmenu.find('ul').hide().removeClass('open');
     }
   };
   resizeFix();
   return $(window).on('resize', resizeFix);
 });
  };
})(jQuery);

(function($){
$(document).ready(function(){
$("#cssmenu").menumaker({
   format: "multitoggle"
});
});
})(jQuery);





function highlightColumn(column) {
  const cols = document.getElementsByClassName('flags-card');
  for (let i = 0; i < cols.length; i++) {
    if (cols[i] !== column) {
      cols[i].classList.add('highlight');
    }
  }
}

function resetColumns() {
  const cols = document.getElementsByClassName('flags-card');
  for (let i = 0; i < cols.length; i++) {
    cols[i].classList.remove('highlight');
  }
}






// Get the close button
const closeButton = document.querySelector('.close');

// Get the header element
const header = document.querySelector('header');

// Get the icons
const barsIcon = document.querySelector('.fa-solid.fa-bars');
const xmarkIcon = document.querySelector('.fa-regular.fa-circle-xmark');

// Set initial state to show the xmark icon and hide the bars icon
xmarkIcon.style.display = 'inline';
// barsIcon.style.display = 'none';

// Add event listener to the close button
// closeButton.addEventListener('click', function() {
//     // Check if the header is currently hidden
//     if (header.style.left === '-100%') {
//         // If hidden, slide it back in
//         header.style.left = '0';
//         // Smoothly move the button to the right (80px)
//         closeButton.style.transition = 'left 0.5s';
//         closeButton.style.left = '80px';
//         // Hide bars icon and show xmark icon
//         barsIcon.style.display = 'none';
//         xmarkIcon.style.display = 'inline';
//     } else {
//         // If not hidden, slide it out
//         header.style.left = '-100%';
//         // Smoothly move the button to the left (10px)
//         closeButton.style.transition = 'left 0.5s';
//         closeButton.style.left = '10px';
//         // Hide xmark icon and show bars icon
//         xmarkIcon.style.display = 'none';
//         barsIcon.style.display = 'inline';
//     }
// });



