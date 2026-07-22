
const swiper = new Swiper('.mySwiper', {
    loop: false,
    navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
    slidesPerView: 1,
    breakpoints: {
        640: { // sm
            slidesPerView: 1,
            spaceBetween: 15,
        },
        768: { // md
            slidesPerView: 2,
            spaceBetween: 15,
        },
        1024: { // lg
            slidesPerView: 3,
            spaceBetween: 15,
        },
        1280: { // xl
            slidesPerView: 4,
            spaceBetween: 15,
        },
    }
});
const swiperTop = new Swiper('.swiper-top', {
    slidesPerView: 1,
    loop: true,
    autoplay: {
        delay: 6000,
        disableOnInteraction: false,
    },
    pagination: {
        el: '.swiper-pagination',
        clickable: true,
    },
    effect: 'fade',
    fadeEffect: {
        crossFade: true,
    },
});
const swiperShop = new Swiper('.swiperShop', {
    loop: false,
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev'
    },
    slidesPerView: 1,
    breakpoints: {
        640: { // sm
            slidesPerView: 1,
            spaceBetween: 15,
        },
        768: { // md
            slidesPerView: 2,
            spaceBetween: 15,
        },
        1024: { // lg
            slidesPerView: 3,
            spaceBetween: 15,
        },
        1280: { // xl
            slidesPerView: 3,
            spaceBetween: 15,
        },
        1500: { // xl
            slidesPerView: 4,
            spaceBetween: 15,
        },
    }
});
const swiperVideo = new Swiper('.swiper-video', {
    loop: false,
    navigation: { nextEl: '.swiper-video .swiper-button-next', prevEl: '.swiper-video .swiper-button-prev' },
    slidesPerView: 1,
    breakpoints: {
        640: { // sm
            slidesPerView: 1,
            spaceBetween: 15,
        },
        768: { // md
            slidesPerView: 2,
            spaceBetween: 15,
        },
        1024: { // lg
            slidesPerView: 3,
            spaceBetween: 15,
        },
        1280: { // xl
            slidesPerView: 4,
            spaceBetween: 15,
        },
    }
});
