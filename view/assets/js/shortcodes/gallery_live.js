
$(document).ready(function () {
    setTimeout(function () {
        const swiperLive = new Swiper('.swiperLive', {
            loop: false,
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
            slidesPerView: 1,
            spaceBetween: 15,
            breakpoints: {
                640:  { slidesPerView: 1, spaceBetween: 15 },
                768:  { slidesPerView: 2, spaceBetween: 15 },
                1024: { slidesPerView: 3.5, spaceBetween: 15 },
                1280: { slidesPerView: 4, spaceBetween: 15 },
            }
        });
    }, 100);



    // با event delegation، هم برای المنت‌های موجود و هم المنت‌های داینامیک آینده کار می‌کنه
    $(document).on('click', '.show_game', function () {
        const gameData = $(this).data('game'); // jQuery خودش JSON رو parse می‌کنه
        showGame(gameData);
    });

    function showGame(gameData)
    {
        $('#match_name').text(gameData.match_name);
        $('#liveIframe').text(gameData.iframe_code);
        $('#liveIframe').html(gameData.iframe_code);
        $('#player_1').text(gameData.player_1);
        $('#player_2').text(gameData.player_2);
        if(gameData.start_date == '')
        {
            $('#time_date').css('display','none');
        }else {
            $('#time_date').css('display','block');
            $('#start_date').text(gameData.start_date);
        }
    }
});