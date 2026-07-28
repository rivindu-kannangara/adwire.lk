(function(){
  // config used for breakpoints — keep in sync with your Swiper breakpoints
  const breakpointConfig = {
    0: 1,
    520: 2,
    768: 3,
    1000: 4
  };

  function getSlidesPerViewForWidth(width, breakpoints) {
    const keys = Object.keys(breakpoints).map(k => parseInt(k,10)).sort((a,b)=>a-b);
    let chosen = breakpoints[keys[0]];
    for (let i = 0; i < keys.length; i++) {
      if (width >= keys[i]) chosen = breakpoints[keys[i]];
    }
    return chosen;
  }

  function initConditionalSwiper(selector, navNext, navPrev, paginationSelector) {
    const container = document.querySelector(selector);
    if (!container) return null;

    const slidesWrapper = container.querySelector('.cards-wrapper') || container.querySelector('.swiper-wrapper');
    if (!slidesWrapper) return null;

    function buildSwiper(centered) {
      return new Swiper(selector, {
        slidesPerView: 4,
        spaceBetween: 20,

        /* ✅ SCROLL ONE BY ONE */
        slidesPerGroup: 1,
        slidesPerGroupAuto: true,

        loop: false,
        centeredSlides: centered,
        grabCursor: true,

        pagination: {
          el: paginationSelector || ".swiper-pagination",
          clickable: true,
          dynamicBullets: true,
        },

        navigation: {
          nextEl: navNext,
          prevEl: navPrev,
        },

        breakpoints: {
          0: { slidesPerView: 1 },
          520: { slidesPerView: 2 },
          768: { slidesPerView: 3 },
          1000: { slidesPerView: 4 }
        },
      });
    }

    function shouldCenter() {
      const slideCount =
        slidesWrapper.querySelectorAll('.swiper-slide, .cards').length ||
        slidesWrapper.children.length;

      const currentSlidesPerView =
        getSlidesPerViewForWidth(window.innerWidth, breakpointConfig);

      return slideCount === 1;
    }

    let centered = shouldCenter();
    let swiper = buildSwiper(centered);

    let resizeTimeout = null;
    window.addEventListener('resize', function () {
      clearTimeout(resizeTimeout);
      resizeTimeout = setTimeout(function () {
        const newCentered = shouldCenter();
        if (newCentered !== centered) {
          centered = newCentered;
          if (swiper && swiper.destroy) swiper.destroy(true, true);
          swiper = buildSwiper(centered);
          swiper.slideTo(0, 0);
        } else {
          swiper.update();
        }
      }, 120);
    });

    return swiper;
  }

  const swiperA = initConditionalSwiper(
    '.slide-container',
    '#next',
    '#prev',
    '.swiper-pagination'
  );

  const swiperB = initConditionalSwiper(
    '.slide-container-publisher',
    '#next-publisher',
    '#prev-publisher',
    '.swiper-pagination'
  );

  if (swiperA) swiperA.slideTo(0, 0);
  if (swiperB) swiperB.slideTo(0, 0);

})();
