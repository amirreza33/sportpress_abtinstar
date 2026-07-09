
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
        $('#player_1').text(gameData.player_1);
        $('#player_2').text(gameData.player_2);
        $('#start_time').text(gameData.start_time);
        $('#start_date').text(gameData.start_date);
        $('#match_name').text(gameData.match_name);
        $('#avatar_player_1').attr('src', gameData.player_1_avatar);
        $('#avatar_player_2').attr('src', gameData.player_2_avatar);

        $('#avatar_player_1').attr('alt', gameData.player_1);
        $('#avatar_player_2').attr('alt', gameData.player_2);


        if(gameData.start_date == '')
        {
            $('#time_date').css('display','none');
        }else {
            $('#time_date').css('display','block');
            $('#start_date').text(gameData.start_date);
        }

        if (gameData.status == 'pending' || gameData.start_date_timestamp > Math.floor(Date.now() / 1000))
        {
            $('#emptyState').css('display','flex');
            $('#liveIframe').css('display', 'none');
            if (typeof window.startLiveCountdown === 'function') {
                window.startLiveCountdown(gameData.start_date_timestamp);
            }
        }else
        {
            $('#emptyState').css('display','none');
            $('#liveIframe').css('display', 'block');
            $('#liveIframe').html(gameData.iframe_code);
        }



    }
});