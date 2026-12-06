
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
        // در نسخه لینک‌محور، مرورگر باید به صفحه عمومی پخش برود.
        // فقط دکمه‌های قدیمیِ دارای payload را داخل قاب فعلی مدیریت می‌کنیم.
        if (!gameData) return;
        showGame(gameData);
    });

    function showGame(gameData)
    {
        let player_1 = gameData.player_1;
        let player_2 = gameData.player_2;
        if(gameData.player_1 == '') player_1 = 'نامشخص';
        if(gameData.player_2 == '') player_2 = 'نامشخص';

        $('#player_1').text(player_1);
        $('#player_2').text(player_2);
        $('#match_name').text(gameData.match_name);
        $('#avatar_player_1').attr('src', gameData.player_1_avatar || '');
        $('#avatar_player_2').attr('src', gameData.player_2_avatar || '');

        $('#avatar_player_1').attr('alt', gameData.player_1 ?? '');
        $('#avatar_player_2').attr('alt', gameData.player_2 ?? '');


        $('#link_player_1').attr('href', gameData.link_player_1);
        $('#link_player_2').attr('href', gameData.link_player_2);




        if(gameData.start_date == '') {
            $('#start_date').css('display', 'none');
            $('#start_time').css('display', 'none');
            $('#sep').css('display', 'none');
            $('#no_time').css('display', 'block');
        } else {
            $('#no_time').css('display', 'none');
            $('#start_date').css('display', 'block');
            $('#start_time').css('display', 'block');
            $('#start_time').text(gameData.start_time);
            $('#start_date').text(gameData.start_date);
            $('#sep').css('display', 'block');
        }


        if (gameData.status == 'pending' || gameData.start_date_timestamp > Math.floor(Date.now() / 1000))
        {
            $('#emptyState').css('display','flex');
            $('#liveIframe').css('display', 'none').find('.aspect-video').empty();
            if (typeof window.startLiveCountdown === 'function') {
                window.startLiveCountdown(gameData.start_date_timestamp);
            }
        }else
        {
            $('#emptyState').css('display','none');
            $('#liveIframe').css('display', 'block').find('.aspect-video').html(gameData.iframe_code || '');
        }



    }
});
