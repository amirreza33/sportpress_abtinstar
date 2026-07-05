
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
    slidesPerView: 3.5,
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
const swiperShop = new Swiper('.swiper-shop', {
    loop: true,
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev'
    },
    slidesPerView: 1,
    spaceBetween: 10, // مقدار پیش‌فرض برای موبایل
    breakpoints: {
        640: {
            slidesPerView: 1,
            spaceBetween: 15,
        },
        768: {
            slidesPerView: 2,
            spaceBetween: 15,
        },
        1024: {
            slidesPerView: 3, // ✅ عدد صحیح
            spaceBetween: 15,
        },
        1280: {
            slidesPerView: 5, // ✅ به جای 6 (برای فاصله بهتر)
            spaceBetween: 10,
        },
    }
});
const swiperVideo = new Swiper('.swiper-video', {
    loop: true,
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
    slidesPerView: 3.5,
    spaceBetween: 15,
},
    1280: { // xl
    slidesPerView: 5,
    spaceBetween: 15,
},
}
});


function gameShareArticle(btn) {
    var url = btn.getAttribute('data-share-url');
    var title = btn.getAttribute('data-share-title') || document.title;

    if (navigator.share) {
        navigator.share({ title: title, url: url }).catch(function () {});
    } else {
        gameCopyLink(btn);
    }
}

function gameCopyLink(btn) {
    var url = btn.getAttribute('data-share-url');

    function showTooltip() {
        var tooltip = btn.querySelector('.copy-tooltip');
        if (tooltip) {
            tooltip.style.opacity = '1';
            setTimeout(function () { tooltip.style.opacity = '0'; }, 1500);
        }
    }

    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(showTooltip);
    } else {
        var temp = document.createElement('input');
        document.body.appendChild(temp);
        temp.value = url;
        temp.select();
        document.execCommand('copy');
        document.body.removeChild(temp);
        showTooltip();
    }
}