<?php

use AsInc\Helper;

$match_id = 1 ;
$match_id = intval($_GET['match_id'] ?? 0);  // استخراج match_id از URL

$controller = new \App\controller\matchGamesController();

$match_id = sanitize_text_field($match_id) ;
$games = $controller->get_games_array($match_id);

echo $controller->notice->show_notices_tailwind($controller->notice) ?? '';  // نمایش نوتیفیکیشن‌ها

// داده‌های استاتیک برای نمودار (از صفحه دوم)
$elimination_controller = new \App\controller\eliminationTableHelper();
$data_rounds_real = [
    "winners_tabel" => [
        "round_1" => [1, 2, 3, 4, 5, 6, 7, 8],
        "round_2" => [2, 3, 6, 8],
        "round_3" => [2, 8],
        "round_4" => [8],
    ]
];
$data_rounds_real                     = $elimination_controller->getEliminationData($match_id) ;
$page_id                              = get_option('as_player_game_details_page_id');
$player_game_details_page_url         = get_permalink($page_id);
?>
<!-- match details toggle script -->
<script>
    // Initialize: hide all details by adding Tailwind utility classes
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.mt-10.w-full').forEach(function (el) {
            el.classList.add('origin-top', 'transform', 'transition-all', 'duration-300', 'ease-in-out');
            el.classList.add('scale-y-95', 'opacity-0', 'pointer-events-none', 'max-h-0', 'overflow-hidden');
        });
    });

    // Toggle on button click
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('button');
        if (!btn) return;
        if (btn.textContent.trim() !== 'جزییات مسابقه') return;

        const matchCard = btn.closest('.p-2');
        if (!matchCard) return;
        const details = matchCard.querySelector('.mt-10.w-full');
        if (!details) return;

        const isHidden = details.classList.contains('max-h-0');

        if (isHidden) {
            details.classList.remove('scale-y-95', 'opacity-0', 'pointer-events-none', 'max-h-0');
            details.classList.add('scale-y-100', 'opacity-100', 'max-h-[1000px]');
            setTimeout(() => {
                details.classList.remove('overflow-hidden');
                details.classList.add('overflow-visible');
            }, 300);
        } else {
            details.classList.remove('scale-y-100', 'opacity-100', 'max-h-[1000px]', 'overflow-visible');
            details.classList.add('overflow-hidden', 'scale-y-95', 'opacity-0', 'pointer-events-none', 'max-h-0');
        }
    });
</script>

<!-- tab panels script -->
<script>
    function activateTab(name) {
        const tabs = ['matches', 'draw', 'ranking'];  // اضافه کردن 'ranking'
        tabs.forEach(t => {
            const tab = document.getElementById('tab-' + t);
            const panel = document.getElementById('panel-' + t);
            const isActive = t === name;
            tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
            tab.classList.toggle('!bg-teal-600', isActive);
            tab.classList.toggle('!text-white', isActive);
            tab.classList.toggle('font-medium', isActive);
            tab.classList.toggle('shadow-sm', isActive);
            tab.classList.toggle('text-gray-600', !isActive);
            if (isActive) tab.focus();
            if (panel) panel.hidden = !isActive;
        });
    }

    // keyboard navigation
    document.querySelectorAll('[role="tab"]').forEach(tab => {
        tab.addEventListener('keydown', e => {
            const order = ['tab-matches', 'tab-draw', 'tab-ranking'];  // اضافه کردن 'tab-ranking'
            const idx = order.indexOf(e.currentTarget.id);
            if (e.key === 'ArrowRight') {
                const next = order[(idx + 1) % order.length];
                document.getElementById(next).click();
                e.preventDefault();
            } else if (e.key === 'ArrowLeft') {
                const prev = order[(idx - 1 + order.length) % order.length];
                document.getElementById(prev).click();
                e.preventDefault();
            } else if (e.key === 'Home') {
                document.getElementById(order[0]).click();
                e.preventDefault();
            } else if (e.key === 'End') {
                document.getElementById(order[order.length - 1]).click();
                e.preventDefault();
            }
        });
    });
</script>

<!-- live update script for games tab -->
<script>
    // اسکریپت لایو آپدیت (اصلاح‌شده)
    document.addEventListener('DOMContentLoaded', function() {
        const matchId = <?php echo $match_id; ?>;  // پاس دادن match_id از PHP به JS
        const ajaxUrl = '<?php echo admin_url('admin-ajax.php'); ?>';  // URL Ajax WordPress

        function fetchAndUpdateGames() {
            // اضافه کردن match_id به URL Ajax
            const url = ajaxUrl + '?action=get_games&match_id=' + matchId;
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    const gamesContainer = document.getElementById('games-container');  // استفاده از ID (ساده و بدون خطا)
                    if (gamesContainer) {
                        let html = '';  // ساخت HTML جدید
                        data.forEach(game => {
                            // ساخت rows برای فریم‌ها (شبیه loop PHP)
                            let framesHtml = '';
                            if (game.frames_data && game.frames_data.points1 && game.frames_data.points1.length > 0) {
                                game.frames_data.points1.forEach((point, index) => {
                                    framesHtml += `
                                            <div class="py-2 flex flex-wrap items-center justify-around text-center">
                                                <div class="w-1/5">${game.frames_data.plusfiftin1}</div>
                                                <div class="w-1/5">${game.frames_data.points1[index]}</div>
                                                <div class="w-1/5">${index + 1}</div>
                                                <div class="w-1/5">${game.frames_data.points2[index]}</div>
                                                <div class="w-1/5">${game.frames_data.plusfiftin2}</div>
                                            </div>
                                        `;
                                });
                            }
                            let link_iframe = ''
                            if(game.iframe_code){
                                link_iframe += `<a href="${game.live}" class="text-center flex justify-center items-center !text-white w-[120px] sm:w-[150px] h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000] bg-[#CA0000] sm:text-[16px] text-[12px]">نمایش لایو بازی</a>`
                            }


       //                     html += `
       //                          <div class="!border-b-1 !border-b-[#CA0000] px-4 !py-15">
       //    <div class="!text-white text-center leading-[1.5]">
       //        <div>
       //           ${game.date}
       //        </div>
       //        <div>${game.time}</div>
       //       <div>${game.referee !== '' ? ` داور : ${game.referee}` : ''}</div>
       //
       //    </div>
       //
       //    <div class="flex justify-center !mt-10 gap-4">
       //        <a href="${game.player_1_url}">
       //            <div class="flex justify-center items-center flex-col gap-4">
       //                <div class="
       //                     flex justify-center items-center w-[120px] sm:w-[150px]
       //                     md:h-[100px]
       //                     h-[80px]
       //                    !border-[#CA0000]
       //                     rounded-[10px]
       //                     !border
       //                     !border-[1px]
       //                     relative
       //
       //                    ">
       //                     <img class="absolute !bottom-[0px]  !w-full h-[95px] sm:h-[109px]  md:h-[129px] object-contain" src="${game.player_1_avatar || '<?php //=  Helper::getAvatar('default_avatar_attachment_id') ?>//'}"  alt="">
       //                </div>
       //                <span class="!text-white text-center text-sm md:text-lg font-bold">${game.player_1_name} </span>
       //            </div>
       //        </a>
       //        <div class="flex justify-center items-center">
       //            <div class="flex p-1 justify-around items-center w-[70px] h-[39px] !border-[#CA0000] rounded-[5px] !font-bold !text-white !border !border-[1px] ">
       //                <span class="">${game.final_scores ? game.final_scores.player1_wins : 0}</span>
       //                <span class="h-[80%] my-auto border-l-[#CA0000] !border-l"></span>
       //                <span>${game.final_scores ? game.final_scores.player2_wins : 0}</span>
       //            </div>
       //
       //        </div>
       //        <a class="flex flex-col gap-3 justify-center items-center" href="${game.player_2_url}">
       //            <div class="
       //                 flex justify-center items-center w-[120px] sm:w-[150px]
       //                 md:h-[100px]
       //                 h-[80px]
       //                !border-[#CA0000]
       //                 rounded-[10px]
       //                 !border
       //                 !border-[1px]
       //                 relative
       //
       //             ">
       //                <img class="absolute !bottom-[0px]  !w-full h-[95px] sm:h-[109px]  md:h-[129px] object-contain" src="${game.player_2_avatar || '<?php ////= Helper::getAvatar('default_avatar_attachment_id') ?>////'}" alt="">
       //             </div>
       //             <span class="!text-white text-center text-sm md:text-lg font-bold">${game.player_2_name} </span>
       //        </a>
       //
       //    </div>
       //
       //    <div class="flex justify-center items-center mt-5 ${game.iframe_code ? 'flex-col gap-3' : ''}">
       //        ${link_iframe}
       //        <a href="${game.link_show_details}" class="text-center flex justify-center items-center !text-white w-[120px] sm:w-[150px] h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000] bg-[#CA0000] sm:text-[16px] text-[12px]">نمایش جزئیات</a>
       //    </div>
       //
       //</div>
       //                            `;

                            html += `
      <div class="!border-b-1 !border-b-[#CA0000] px-4 !py-15 relative">
    <div class="absolute top-3 left-3 flex gap-2">
        <button type="button" title="اشتراک‌گذاری"
                class="game-share-btn flex justify-center items-center w-[34px] h-[34px] rounded-full !border !border-[1px] !border-[#CA0000] !text-white !bg-[#CA0000] transition-colors"
                data-share-url="${game.link_show_details}"
                data-share-title="${game.player_1_name} - ${game.player_2_name}"
                onclick="gameShareArticle(this)">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92 1.61 0 2.92-1.31 2.92-2.92s-1.31-2.92-2.92-2.92z"/>
            </svg>
        </button>
        <button type="button" title="کپی لینک"
                class="game-copy-btn relative flex justify-center items-center w-[34px] h-[34px] rounded-full !border !border-[1px] !border-[#CA0000] !text-white !bg-[#CA0000] transition-colors"
                data-share-url="${game.link_show_details}"
                onclick="gameCopyLink(this)">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/>
            </svg>
            <span class="copy-tooltip absolute -top-9 left-1/2 -translate-x-1/2 bg-black text-white text-xs px-2 py-1 rounded opacity-0 pointer-events-none transition-opacity whitespace-nowrap">کپی شد!</span>
        </button>
    </div>

    <div class="!text-white text-center leading-[1.5]">
        <div>${game.date}</div>
        <div>${game.time}</div>
        <div>${game.referee !== '' ? ` داور : ${game.referee}` : ''}</div>
    </div>

    <div class="flex justify-center !mt-10 gap-4">
        <a href="${game.player_1_url}">
            <div class="flex justify-center items-center flex-col gap-4">
                <div class="flex justify-center items-center w-[120px] sm:w-[150px] md:h-[100px] h-[80px] !border-[#CA0000] rounded-[10px] !border !border-[1px] relative">
                    <img class="absolute !bottom-[0px] !w-full h-[95px] sm:h-[109px] md:h-[129px] object-contain" src="${game.player_1_avatar || '<?=  Helper::getAvatar('default_avatar_attachment_id') ?>'}" alt="">
                </div>
                <span class="!text-white text-center text-sm md:text-lg font-bold">${game.player_1_name} </span>
            </div>
        </a>
        <div class="flex justify-center items-center">
            <div class="flex p-1 justify-around items-center w-[70px] h-[39px] !border-[#CA0000] rounded-[5px] !font-bold !text-white !border !border-[1px]">
                <span>${game.final_scores ? game.final_scores.player1_wins : 0}</span>
                <span class="h-[80%] my-auto border-l-[#CA0000] !border-l"></span>
                <span>${game.final_scores ? game.final_scores.player2_wins : 0}</span>
            </div>
        </div>
        <a class="flex flex-col gap-3 justify-center items-center" href="${game.player_2_url}">
            <div class="flex justify-center items-center w-[120px] sm:w-[150px] md:h-[100px] h-[80px] !border-[#CA0000] rounded-[10px] !border !border-[1px] relative">
                <img class="absolute !bottom-[0px] !w-full h-[95px] sm:h-[109px] md:h-[129px] object-contain" src="${game.player_2_avatar || '<?php //= Helper::getAvatar('default_avatar_attachment_id') ?>//'}" alt="">
            </div>
            <span class="!text-white text-center text-sm md:text-lg font-bold">${game.player_2_name} </span>
        </a>
    </div>

    <div class="flex justify-center items-center mt-5 ${game.iframe_code ? 'flex-col gap-3' : ''}">
        ${link_iframe}
        <a href="${game.link_show_details}" class="text-center flex justify-center items-center !text-white w-[120px] sm:w-[150px] h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000] bg-[#CA0000] sm:text-[16px] text-[12px]">نمایش جزئیات</a>
    </div>
</div>
      `;

                        });
                        gamesContainer.innerHTML = html;  // جایگزینی محتوای جدید
                    }
                })
                .catch(error => console.error('Error fetching games:', error));
        }

        fetchAndUpdateGames();  // فراخوانی اولیه
        setInterval(fetchAndUpdateGames, 60000);  // هر ۶۰ ثانیه
    });
</script>

<script>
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

    function gameShareSingle(btn) {
        var url = btn.getAttribute('data-share-url');
        var title = btn.getAttribute('data-share-title') || document.title;
        var label = btn.querySelector('.btn-label');

        if (navigator.share) {
            navigator.share({ title: title, url: url }).catch(function () {});
            return;
        }

        var restore = label.textContent;
        function done() {
            label.textContent = 'کپی شد!';
            setTimeout(function () { label.textContent = restore; }, 1500);
        }

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(url).then(done);
        } else {
            var temp = document.createElement('input');
            document.body.appendChild(temp);
            temp.value = url;
            temp.select();
            document.execCommand('copy');
            document.body.removeChild(temp);
            done();
        }
    }
</script>


<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . 'assets/css/shortcodes/home.css' ?>">
<script defer src="<?php echo AS_DIR_VIEW_URL ?>assets/js/alpine.min.js"></script>


<section class="!bg-black mb-50" x-data="{ active: 'games' }">
    <div class="relative z-2 w-full h-[413px]">
        <img
                src="<?= AS_DIR_VIEW_URL ?>assets/images/list_of_games.jpg"
                class="w-full h-[413px] object-cover object-[50%_60%]"
        />
        <div class="absolute inset-0 bg-black/80"></div>
        <h2 class="absolute top-[80px] font-[Inria Sans] !text-white w-full
        font-bold
        md:!text-[48px]
        !text-[40px]
        leading-[126%]
        tracking-normal
        !text-center">لیست بازی ها</h2>
        <div class="absolute
            md:bottom-[80px]
            bottom-[30px]
            left-1/2
            -translate-x-1/2
            w-[80%]
            md:w-[60%]
            lg:max-w-[500px]
            grid
            grid-cols-1 md:grid-cols-3
            justify-items-center gap-4">

            <div class="!text-white cursor-pointer  w-[150px] flex justify-center items-center h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000]" :class="active === 'games' ? 'bg-[#CA0000]' : ''"  @click="active = (active === 'games' ? '' : 'games')">بازی ها  (<?= count($games) ?>)</div>
            <div class="!text-white cursor-pointer  w-[150px] flex justify-center items-center h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000]" :class="active === 'bracket' ? 'bg-[#CA0000]' : ''"  @click="active = (active === 'bracket' ? '' : 'bracket')">جدول حذفی</div>
            <div class="!text-white cursor-pointer  w-[150px] flex justify-center items-center h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000]" :class="active === 'ranking' ? 'bg-[#CA0000]' : ''" @click="active = (active === 'ranking' ? '' : 'ranking')">رنکینگ</div>
        </div>
    </div>

    <div class=" lg:px-auto !mb-10" x-show="active === 'games'">
        <h3 class="!mt-15
        !font-bold
        !text-white
        md:!text-[40px]
        !text-[30px]
        !leading-[100%]
        !tracking-[0%]
        !text-center">بازی ها</h3>
        <div id="panel-matches" role="tabpanel" aria-labelledby="tab-matches"  class="lg:px-48 flex flex-col gap-y-5">
            <div id="games-container">
                <?php foreach ($games as $game): ?>

                        <div class="!border-b-1 !border-b-[#CA0000] px-4 !py-15 relative">
                            <div class="absolute top-3 left-3 flex gap-2">
                                <button type="button" title="اشتراک‌گذاری"
                                        class="game-share-btn flex justify-center items-center w-[34px] h-[34px] rounded-full !border !border-[1px] !border-[#CA0000] !text-white !bg-[#CA0000] transition-colors"
                                        data-share-url="${game.link_show_details}"
                                        data-share-title="${game.player_1_name} - ${game.player_2_name}"
                                        onclick="gameShareArticle(this)">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92 1.61 0 2.92-1.31 2.92-2.92s-1.31-2.92-2.92-2.92z"/>
                                    </svg>
                                </button>
                                <button type="button" title="کپی لینک"
                                        class="game-copy-btn relative flex justify-center items-center w-[34px] h-[34px] rounded-full !border !border-[1px] !border-[#CA0000] !text-white !bg-[#CA0000] transition-colors"
                                        data-share-url="${game.link_show_details}"
                                        onclick="gameCopyLink(this)">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/>
                                    </svg>
                                    <span class="copy-tooltip absolute -top-9 left-1/2 -translate-x-1/2 bg-black text-white text-xs px-2 py-1 rounded opacity-0 pointer-events-none transition-opacity whitespace-nowrap">کپی شد!</span>
                                </button>
                            </div>
                        <div class="!text-white text-center leading-[1.5]">
                            <div><?= $game["date"] ?>
                            </div>
                            <div><?= $game["time"] ?></div>
                            <div><?php if ($game["referee"] != '') { echo ' داور : '. $game["referee"];} ?></div>

                        </div>

                        <div class="flex justify-center !mt-10 gap-4">
                            <a href="<?= $game["player_1_url"] ?>">
                                <div class="flex justify-center items-center flex-col gap-4">
                                    <div class="
                                        flex justify-center items-center w-[120px] sm:w-[150px]
                                        md:h-[100px]
                                        h-[80px]
                                       !border-[#CA0000]
                                        rounded-[10px]
                                        !border
                                        !border-[1px]
                                        relative

                                       ">
                                        <img class="absolute !bottom-[0px]  !w-full h-[95px] sm:h-[109px]  md:h-[129px] object-contain" src="<?= $game['player_1_avatar'] ??   Helper::getAvatar('default_avatar_attachment_id') ?>"  alt="">
                                    </div>
                                    <span class="!text-white text-center text-sm md:text-lg font-bold"><?= $game["player_1_name"] ?> </span>
                                </div>
                            </a>
                            <div class="flex justify-center items-center">
                                <div class="flex p-1 justify-around items-center w-[70px] h-[39px] !border-[#CA0000] rounded-[5px] !font-bold !text-white !border !border-[1px] ">
                                    <span><?= $game["final_scores"] ? $game['final_scores']['player1_wins'] : 0 ?></span>
                                    <span class="h-[80%] my-auto border-l-[#CA0000] !border-l"></span>
                                    <span><?= $game["final_scores"] ? $game['final_scores']['player2_wins'] : 0 ?></span>
                                </div>

                            </div>
                            <a class="flex flex-col gap-3 justify-center items-center" href="<?= $game['player_2_url'] ?>">
                                <div class="
                                flex justify-center items-center w-[120px] sm:w-[150px]
                                md:h-[100px]
                                h-[80px]
                               !border-[#CA0000]
                                rounded-[10px]
                                !border
                                !border-[1px]
                                relative

                            ">
                                    <img class="absolute !bottom-[0px]  !w-full h-[95px] sm:h-[109px]  md:h-[129px] object-contain" src="<?= $game['player_2_avatar'] ??  Helper::getAvatar('default_avatar_attachment_id') ?>" alt="">
                                </div>
                                <span class="!text-white text-center text-sm md:text-lg font-bold"><?= $game['player_2_name'] ?> </span>
                            </a>

                        </div>

                        <div class="flex justify-center items-center mt-5  <?php if ($game['iframe_code']):  ?> flex-col gap-3 <?php endif; ?>">
                            <?php
                            $link1 = add_query_arg('game_id', $game['game_id'], $player_game_details_page_url);
                            ?>
                            <?php if ($game['iframe_code']):  ?>
                                <a href="<?php echo $game['live'] ?>" class="text-center flex justify-center items-center !text-white w-[120px] sm:w-[150px] h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000] bg-[#CA0000] sm:text-[16px] text-[12px]">نمایش لایو بازی</a>
                            <?php endif; ?>
                            <a href="<?php echo $link1 ?>" class="text-center flex justify-center items-center !text-white w-[120px] sm:w-[150px] h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000] bg-[#CA0000] sm:text-[16px] text-[12px]">نمایش جزئیات</a>
                        </div>

                    </div>



                <?php endforeach; ?>
            </div>
        </div>
    </div>


    <!-- Tab panel for بازی ها (dynamic from backend) -->

    <div class=" relative mx-auto md:px-auto !mb-10" x-show="active === 'ranking'">
        <!-- تصویر پشت محتوا -->
        <div class="absolute flex justify-end w-[70%] sm:w-[50%] lg:w-[40%] xl:w-auto left-[0px] sm:-left-[10px] -top-[50px]  sm:-top-[100px] -z-10 lg:z-999">
            <img class="!opacity-30 md:!opacity-100 w-full" src="<?= AS_DIR_VIEW_URL ?>/assets/images/ranking.png" alt="">
        </div>
        <h3 class="!mt-15
        !font-bold
        !text-white
        lg:!text-[40px]
        !text-[30px]
        !leading-[100%]
        !tracking-[0%]
        !text-center">رنکینگ</h3>

        <div class=" sm:!px-10 xl:!px-20 2xl:!px-50 !mt-15 sm:!mt-30 w-[95%]  [@media(max-width:797px)]:!mx-auto  md:w-[80%] lg:w-[70%] relative !z-1000">
            <!-- Tab panel for رنکینگ (using shortcode) -->
            <div id="panel-ranking" role="tabpanel" aria-labelledby="tab-ranking" class=" lg:px-48">
                <?php echo do_shortcode('[ranking_new match_id="' . $match_id . '" max="512" competition_type="all" cssid="rankingTable2"]'); ?>
            </div>

            <div class="flex justify-center items-center gap-4 !mt-10">
                <!-- براکت‌ها به‌صورت استایل شده نمایش داده می‌شوند -->

                <span class="text-4xl !text-[#ca0000]">&#10094;</span>

                <div class="relative">
                    <div class="inline-flex items-center justify-center !text-white from-indigo-100 to-indigo-50 border border-indigo-200">
                        <span class="text-3xl font-bold">1</span>
                    </div>
                </div>
                <span class="text-4xl !text-[#ca0000]">&#10095;</span>
            </div>
        </div>


    </div>

    <div class=" relative mx-auto md:px-auto !mx-20 !mb-10" x-show="active === 'bracket'">
        <h3 class="!mt-20 !mb-20
        !font-bold
        !text-white
        md:!text-[40px]
        !text-[30px]
        !leading-[100%]
        !tracking-[0%]
        !text-center">جدول مسابقات</h3>
        <div class="absolute !-mt-54 z-1 -right-20">
            <img class="!opacity-30 md:!opacity-100" src="<?= AS_DIR_VIEW_URL ?>/assets/images/bracket.png" alt="">
        </div>
        <div id="panel-draw" role="tabpanel"  aria-labelledby="tab-draw" class=" !py-[-30px] sm:!py-3 !text-white flex flex-col gap-10 justify-center items-center">
            <?php if (count($data_rounds_real['winners_tabel'])) $elimination_controller->create_elimination_table_new($data_rounds_real, "single"); ?>
            <?php if (count($data_rounds_real['losers_tabel'])) $elimination_controller->create_elimination_loser_table_new($data_rounds_real, "single"); ?>
        </div>
    </div>

</section>




<script>
    (function() {
        let direction = 'down'; // جهت اسکرول: 'down' یا 'up'
        const scrollAmount = 100; // مقدار اسکرول در هر مرحله
        const threshold = 150; // فاصله آستانه از پایین صفحه برای تغییر جهت

        const scrollInterval = setInterval(() => {
            const scrollY = window.scrollY;
            const windowHeight = window.innerHeight;
            const documentHeight = document.documentElement.scrollHeight;

            // اگر در حال اسکرول به پایین هستیم و نزدیک انتهای صفحه رسیده‌ایم
            if (direction === 'down' && scrollY + windowHeight >= documentHeight - threshold) {
                direction = 'up'; // تغییر جهت به بالا
            }
            // اگر در حال اسکرول به بالا هستیم و به بالای صفحه رسیده‌ایم
            else if (direction === 'up' && scrollY <= 0) {
                direction = 'down'; // تغییر جهت به پایین
            }

            // اجرای اسکرول بر اساس جهت
            if (direction === 'down') {
                window.scrollBy({
                    top: scrollAmount,
                    behavior: 'smooth'
                });
                console.log('Scrolled down. Current position:', scrollY);
            } else {
                window.scrollBy({
                    top: -scrollAmount,
                    behavior: 'smooth'
                });
                console.log('Scrolled up. Current position:', scrollY);
            }

            // نمایش وضعیت جهت
            console.log('Current direction:', direction);
        }, 10000);

        // تابع برای توقف اسکرول اتوماتیک
        window.stopAutoScroll = function() {
            clearInterval(scrollInterval);
            console.log('Auto-scrolling stopped.');
        };

        console.log('Auto-scrolling started. Page will scroll automatically every minute.');
    })();
</script>

