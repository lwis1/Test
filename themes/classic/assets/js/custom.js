/*
 * Custom code goes here.
 * A template should always ship with an empty custom.js
 */
/*
 * Custom code goes here.
 * A template should always ship with an empty custom.js
 */

document.addEventListener('DOMContentLoaded', function () {
  new Swiper('.subcategory-swiper', {
    slidesPerView: 'auto',
    spaceBetween: 20,
    freeMode: true,
    loop: false,
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    breakpoints: {
      320: {
        slidesPerView: 2.5,
      },
      480: {
        slidesPerView: 3.5,
      },
      768: {
        slidesPerView: 5,
      },
      1024: {
        slidesPerView: 6,
      }
    }
  });
});