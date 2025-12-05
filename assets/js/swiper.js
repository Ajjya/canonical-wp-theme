document.addEventListener("DOMContentLoaded", function () {

  const swiper1 = new Swiper('.swiper--events', {
    direction: "horizontal",
    slidesPerView: 1,
    pagination: {
      el: '.swiper-pagination',
      type: 'bullets',
      clickable: true
    },
    breakpoints: {
      // when window width is >= 640px
      781: {
        slidesPerView: 2
      },
      1024: {
        slidesPerView: 3
      }
    },
    spaceBetween: 18,
    autoplay: {
      delay: 555000,
      disableOnInteraction: false,
    },
    speed: 1000,
  });

  const swiper2 = new Swiper('.swiper-timeline', {
    direction: "horizontal",
    slidesPerView: 1,
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    breakpoints: {
      // when window width is >= 640px
      480: {
        slidesPerView: 2
      },
      781: {
        slidesPerView: 3
      },
      1024: {
        slidesPerView: 4
      }
    },
    spaceBetween: 0,
    autoplay: false,
    speed: 1000,
  });


});

