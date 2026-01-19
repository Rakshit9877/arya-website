var swiper = new Swiper("#rating", {
  loop: true,
  slidesPerView: 1,
  spaceBetween: 0,
  autoplay: {
    delay: 2500,
    disableOnInteraction: false,
  },
  breakpoints: {
    640: {
      slidesPerView: 2,
      spaceBetween: 0,
    },
    1024: {
      slidesPerView: 2.8,
      spaceBetween: 0,
    },
  },
})


var swiper = new Swiper("#bb_slide", {
    loop: true,
    slidesPerView: 1,
    spaceBetween: 10,
    autoplay: {
      delay: 2500,
      disableOnInteraction: false,
    },
    pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
    breakpoints: {
      640: {
        slidesPerView: 2,
        spaceBetween: 20,
      },
      1024: {
        slidesPerView: 3,
        spaceBetween: 20,
      },
    },
  })


;var swiper = new Swiper("#ratingCard", {
  // loop: true,
  slidesPerView: 1,
  spaceBetween: 0,
  // autoplay: {
  //   delay: 2500,
  //   disableOnInteraction: false,
  // },
  pagination: {
    el: ".swiper-pagination",
    clickable: true
  },
  breakpoints: {
    640: {
      slidesPerView: 2,
      spaceBetween: 0,
    },
    1024: {
      slidesPerView: 2.2,
      spaceBetween: 0,
    },
  },
});


var swiper = new Swiper("#thumb_slide", {
  loop: false,
  spaceBetween: 10,
  slidesPerView: 4,
  navigation: {
    nextEl: ".ph-caret-right",
    prevEl: ".ph-caret-left",
  },
  freeMode: true,
  watchSlidesProgress: true,
});

var swiper2 = new Swiper("#product_slide", {
  loop: false,
  spaceBetween: 15,
  navigation: {
    nextEl: ".ph-caret-right",
    prevEl: ".ph-caret-left",
  },
  thumbs: {
    swiper: swiper,
  },
});


var swiper = new Swiper("#guide_slide", {
  slidesPerView: 1,
  spaceBetween: 10,
  navigation: {
    nextEl: ".ph-arrow-right",
    prevEl: ".ph-arrow-left",
  },
  breakpoints: {
    640: {
      slidesPerView: 2,
      spaceBetween: 20,
    },
    1024: {
      slidesPerView: 3,
      spaceBetween: 30,
    },
  },
});
var swiper = new Swiper("#tAndP", {
  slidesPerView: 1,
  spaceBetween: 10,
  navigation: {
    nextEl: ".ph-arrow-right",
    prevEl: ".ph-arrow-left",
  },
  breakpoints: {
    768: {
      slidesPerView: 2,
      spaceBetween: 20,
    },
  },
});
var swiper = new Swiper("#workplace_slide", {
  slidesPerView: 2,
  spaceBetween: 10,
  navigation: {
    nextEl: ".ph-arrow-right",
    prevEl: ".ph-arrow-left",
  },
  breakpoints: {
    640: {
      slidesPerView: 2,
      spaceBetween: 20,
    },
    768: {
      slidesPerView: 3,
      spaceBetween: 10,
    },
    1024: {
      slidesPerView: 4,
      spaceBetween: 10,
    },
  },
});

var swiper = new Swiper("#favSlide", {
  centeredSlides: true,
  navigation: {
    nextEl: ".ph-caret-right",
    prevEl: ".ph-caret-left",
  },
});



var swiper = new Swiper("#bannerBgSlide", {
  loop: true,
  autoplay: {
    delay: 2500,
    disableOnInteraction: false,
  },
  navigation: {
    nextEl: ".ph-caret-right",
    prevEl: ".ph-caret-left",
  },
});


// get overlay_slide height and add this height in banner
function adjustBannerHeight() {
  var overlaySlide = document.querySelector('.overlay_slide');
  var banners = document.querySelectorAll('.banner'); // Select all .banner elements

  // var heightWithAddition = overlaySlide.offsetHeight + 100;
  // banners.forEach(function (banner) {
  //   banner.style.height = heightWithAddition + 'px';
  // });
}

// Call the function when the page loads
window.addEventListener('load', adjustBannerHeight);

// Call the function when the window is resized
window.addEventListener('resize', adjustBannerHeight);


var swiper = new Swiper(".post_slider", {
  spaceBetween: 30,
  effect: "fade",
  navigation: {
    nextEl: ".ph-caret-right",
    prevEl: ".ph-caret-left",
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
});

var swiper = new Swiper(".img_slid", {
  // loop:true,
  pagination: {
    el: ".swiper-pagination",
    dynamicBullets: true,
  },
  navigation: {
    nextEl: ".ph-caret-right",
    prevEl: ".ph-caret-left",
  },
});
