var swiper = new Swiper(".mySwiperOurHonor", {
  spaceBetween: 20,
  slidesPerView: "auto",
  breakpoints: {
    1024: {
      slidesPerView: 3,
      spaceBetween: 40,
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
    },
  },
});
var swiper2 = new Swiper(".mySwiperMeetOur", {
  loop: true,
  spaceBetween: 16,
  slidesPerView: "auto",
  watchSlidesProgress: true,
  centeredSlides: true,
  breakpoints: {
    950: {
      slidesPerView: 5,
      centeredSlides: false,
    },
  },
});
var swiper3 = new Swiper(".mySwiperMeetOur2", {
  loop: true,
  spaceBetween: 10,
  effect: "fade",
  thumbs: {
    swiper: swiper2,
  },
});
