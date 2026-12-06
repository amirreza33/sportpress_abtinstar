<?php

use App\inc\Frontend\Components\Component;
use App\inc\Frontend\Components\GameComponent;
use App\inc\Status\GameStatus;
use AsInc\Helper;

$component      = new Component();
$game_component = new GameComponent(new GameStatus());

$match_id = 1;
$match_id = intval($_GET['match_id'] ?? 0);

$controller = new \App\controller\matchGamesController();

$match_id = sanitize_text_field($match_id);
$games    = $controller->get_games_array($match_id);



echo $controller->notice->show_notices_tailwind($controller->notice) ?? '';

// داده‌های استاتیک برای نمودار
$elimination_controller = new \App\controller\eliminationTableHelper();
$data_rounds_real = [
    "winners_tabel" => [
        "round_1" => [1, 2, 3, 4, 5, 6, 7, 8],
        "round_2" => [2, 3, 6, 8],
        "round_3" => [2, 8],
        "round_4" => [8],
    ]
];
$data_rounds_real = $elimination_controller->getEliminationData($match_id);
$page_id          = get_option('as_player_game_details_page_id');
$player_game_details_page_url = get_permalink($page_id);

// ============================================
// 🆕 تشخیص نوع مسابقه (لیگ یا حذفی)
// ============================================
$knockout_type = get_post_meta($match_id, 'knockout_table_type', true);
$is_league     = in_array($knockout_type, ['league', 'leagueTeam'], true);
$is_double_elimination = in_array($knockout_type, ['doubleElimination', 'doubleEliminationGroup'], true);
$table_tab_label = $is_league ? 'جدول رده بندی' : 'جدول حذفی';

// ============================================
// 🆕 گروه‌بندی بازی‌ها (رفت / برگشت) برای لیگ
// ============================================
$games_leg_first  = [];
$games_leg_second = [];
$games_no_leg     = [];

foreach ($games as $g) {
    $game_id = $g['game_id'] ?? 0;
    $leg     = $game_id ? get_post_meta($game_id, 'leg', true) : '';

    if ($leg === 'first') {
        $games_leg_first[] = $g;
    } elseif ($leg === 'second') {
        $games_leg_second[] = $g;
    } else {
        $games_no_leg[] = $g;
    }
}

$has_legs = !empty($games_leg_first) || !empty($games_leg_second);
?>
<style>
    .game-share-btn {
        background: #ca0000;
        color: #fff;
    }

    /* ============================================================
       🆕 نمایش انتخاب‌شده بین دسکتاپ و موبایل برای جدول رنکینگ
       ============================================================ */
    .ranking-desktop-only { display: none; }
    .ranking-mobile-only  { display: block; }

    @media (min-width: 768px) {
        .ranking-desktop-only { display: block; }
        .ranking-mobile-only  { display: none; }
    }
</style>

<!-- match details toggle script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.mt-10.w-full').forEach(function (el) {
            el.classList.add('origin-top', 'transform', 'transition-all', 'duration-300', 'ease-in-out');
            el.classList.add('scale-y-95', 'opacity-0', 'pointer-events-none', 'max-h-0', 'overflow-hidden');
        });
    });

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

<!-- live update script for games tab -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const matchId = <?php echo $match_id; ?>;
        const ajaxUrl = '<?php echo admin_url('admin-ajax.php'); ?>';

        function fetchAndUpdateGames() {
            const url = ajaxUrl + '?action=get_games&match_id=' + matchId;
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    // ⚠️ برای جلوگیری از پیچیدگی، live update رو غیرفعال می‌کنیم
                    // چون حالا بازی‌ها گروه‌بندی شدن و آپدیت live می‌تونه ساختار رو خراب کنه
                    console.log('Games fetched (live update disabled for grouped legs)');
                })
                .catch(error => console.error('Error fetching games:', error));
        }

        // live update غیرفعال
        // fetchAndUpdateGames();
        // setInterval(fetchAndUpdateGames, 60000);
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
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/ranking.css' ?>">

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
            lg:max-w-[400px]
            grid
            grid-cols-2
            justify-items-center gap-4">

            <div class="!text-white cursor-pointer w-[150px] flex justify-center items-center h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000]" :class="active === 'games' ? 'bg-[#CA0000]' : ''" @click="active = (active === 'games' ? '' : 'games')">بازی ها (<?= count($games) ?>)</div>
            <div class="!text-white cursor-pointer w-[150px] flex justify-center items-center h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000]" :class="active === 'table' ? 'bg-[#CA0000]' : ''" @click="active = (active === 'table' ? '' : 'table')"><?= esc_html($table_tab_label) ?></div>
        </div>
    </div>

    <!-- ============================================
         تب بازی‌ها
         ============================================ -->
    <div class="lg:px-auto !mb-10" x-show="active === 'games'">
        <h3 class="!mt-15
        !font-bold
        !text-white
        md:!text-[40px]
        !text-[30px]
        !leading-[100%]
        !tracking-[0%]
        !text-center">بازی ها</h3>
        <div id="panel-matches" role="tabpanel" aria-labelledby="tab-matches" class="lg:px-48 flex flex-col gap-y-5">
            <div id="games-container">

                <?php if ($has_legs): ?>
                    <?php
                    // ============================================
                    // حالت لیگ: گروه‌بندی رفت / برگشت
                    // ============================================

                    // تابع کمکی برای رندر یه بازی (تا تکرار نشه)
                    $render_game_card = function($game) use ($game_component , $player_game_details_page_url) {
                        $text_share = $game_component->share_text($game);
                        

                        ?>
                        <div class="!border-b-1 !border-b-[#CA0000] px-4 !py-15 relative">
                            <div class="absolute top-3 left-3 flex gap-2">
                                <button type="button" title="اشتراک‌گذاری"
                                        class="game-share-btn flex justify-center items-center w-[34px] h-[34px] rounded-full !border !border-[1px] !border-[#CA0000] !text-white !bg-[#CA0000] transition-colors"
                                        data-share-url="<?= esc_attr($game['link_show_details'] ?? '') ?>"
                                        data-share-title="<?= esc_attr(($game['player_1_name'] ?? '') . ' - ' . ($game['player_2_name'] ?? '')) ?>"
                                        onclick="gameShareArticle(this)">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92 1.61 0 2.92-1.31 2.92-2.92s-1.31-2.92-2.92-2.92z"/>
                                    </svg>
                                </button>
                                <button type="button" title="کپی لینک"
                                        class="game-copy-btn relative flex justify-center items-center w-[34px] h-[34px] rounded-full !border !border-[1px] !border-[#CA0000] !text-white !bg-[#CA0000] transition-colors"
                                        data-share-url="<?= esc_attr($game['link_show_details'] ?? '') ?>"
                                        onclick="gameCopyLink(this)">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/>
                                    </svg>
                                    <span class="copy-tooltip absolute -top-9 left-1/2 -translate-x-1/2 bg-black text-white text-xs px-2 py-1 rounded opacity-0 pointer-events-none transition-opacity whitespace-nowrap">کپی شد!</span>
                                </button>
                            </div>
                            <div class="!text-white text-center leading-[1.5]">
                                <div><?= $game["date"] ?? '' ?></div>
                                <div><?= $game["time"] ?? '' ?></div>
                                <div><?php if (!empty($game["referee"])) { echo ' داور : ' . $game["referee"]; } ?></div>
                            </div>

                            <div class="flex justify-center !mt-10 gap-4">
                                <a href="<?= $game["player_1_url"] ?? '#' ?>">
                                    <div class="flex justify-center items-center flex-col gap-4">
                                        <div class="flex justify-center items-center w-[120px] sm:w-[150px] md:h-[100px] h-[80px] !border-[#CA0000] rounded-[10px] !border !border-[1px] relative">
                                            <img class="absolute !bottom-[0px] !w-full h-[95px] sm:h-[109px] md:h-[129px] object-contain" src="<?= $game['player_1_avatar'] ?? Helper::getAvatar('default_avatar_attachment_id') ?>" alt="">
                                        </div>
                                        <span class="!text-white text-center text-sm md:text-lg font-bold"><?= $game["player_1_name"] ?? '' ?></span>
                                    </div>
                                </a>
                                <div class="flex justify-center items-center">
                                    <div class="flex p-1 vs-seal justify-around items-center w-[70px] h-[39px] border-[#CA0000] rounded-[5px] !font-bold !text-white !border !border-[1px]">
                                        <span><?= !empty($game["final_scores"]) ? $game['final_scores']['player1_wins'] : 0 ?></span>
                                        <span class="h-[80%] my-auto border-l-[#CA0000] !border-l"></span>
                                        <span><?= !empty($game["final_scores"]) ? $game['final_scores']['player2_wins'] : 0 ?></span>
                                    </div>
                                </div>
                                <a class="flex flex-col gap-3 justify-center items-center" href="<?= $game['player_2_url'] ?? '#' ?>">
                                    <div class="flex justify-center items-center w-[120px] sm:w-[150px] md:h-[100px] h-[80px] !border-[#CA0000] rounded-[10px] !border !border-[1px] relative">
                                        <img class="absolute !bottom-[0px] !w-full h-[95px] sm:h-[109px] md:h-[129px] object-contain" src="<?= $game['player_2_avatar'] ?? Helper::getAvatar('default_avatar_attachment_id') ?>" alt="">
                                    </div>
                                    <span class="!text-white text-center text-sm md:text-lg font-bold"><?= $game['player_2_name'] ?? '' ?></span>
                                </a>
                            </div>

                            <div class="flex justify-center items-center mt-5 <?php if (!empty($game['iframe_code'])): ?> flex-col gap-3 <?php endif; ?>">
                                <?php
                                $link1 = add_query_arg('game_id', $game['game_id'] ?? 0, $player_game_details_page_url);
                                ?>
                                <?php if (!empty($game['iframe_code'])): ?>
                                    <a href="<?= $game['live'] ?? '#' ?>" class="text-center flex justify-center items-center !text-white w-[120px] sm:w-[150px] h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000] bg-[#CA0000] sm:text-[16px] text-[12px]">نمایش لایو بازی</a>
                                <?php endif; ?>
                                <a href="<?= $link1 ?>" class="text-center flex justify-center items-center !text-white w-[120px] sm:w-[150px] h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000] bg-[#CA0000] sm:text-[16px] text-[12px]">نمایش جزئیات</a>
                            </div>
                        </div>
                        <?php
                    };
                    ?>

                    <!-- بخش رفت -->
                    <?php if (!empty($games_leg_first)): ?>
                        <h4 class="!text-white !text-[22px] md:!text-[26px] !font-bold !text-center !mt-6 !mb-2">🟢 بازی‌های رفت</h4>
                        <?php foreach ($games_leg_first as $game): ?>
                            <?php $render_game_card($game); ?>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- بخش برگشت -->
                    <?php if (!empty($games_leg_second)): ?>
                        <h4 class="!text-white !text-[22px] md:!text-[26px] !font-bold !text-center !mt-10 !mb-2">🔵 بازی‌های برگشت</h4>
                        <?php foreach ($games_leg_second as $game): ?>
                            <?php $render_game_card($game); ?>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- بازی‌های بدون leg (اگه بود) -->
                    <?php if (!empty($games_no_leg)): ?>
                        <?php foreach ($games_no_leg as $game): ?>
                            <?php $render_game_card($game); ?>
                        <?php endforeach; ?>
                    <?php endif; ?>

                <?php else: ?>
                    <?php
                    // ============================================
                    // حالت غیرلیگ: مثل قبل
                    // ============================================
                    foreach ($games as $game):
                        $text_share = $game_component->share_text($game);
                        ?>
                        <div class="!border-b-1 !border-b-[#CA0000] px-4 !py-15 relative">
                            <div class="absolute top-3 left-3 flex gap-2">
                                <button type="button" title="اشتراک‌گذاری"
                                        class="game-share-btn flex justify-center items-center w-[34px] h-[34px] rounded-full !border !border-[1px] !border-[#CA0000] !text-white !bg-[#CA0000] transition-colors"
                                        data-share-url="<?= esc_attr($game['link_show_details'] ?? '') ?>"
                                        data-share-title="<?= esc_attr(($game['player_1_name'] ?? '') . ' - ' . ($game['player_2_name'] ?? '')) ?>"
                                        onclick="gameShareArticle(this)">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92 1.61 0 2.92-1.31 2.92-2.92s-1.31-2.92-2.92-2.92z"/>
                                    </svg>
                                </button>
                                <button type="button" title="کپی لینک"
                                        class="game-copy-btn relative flex justify-center items-center w-[34px] h-[34px] rounded-full !border !border-[1px] !border-[#CA0000] !text-white !bg-[#CA0000] transition-colors"
                                        data-share-url="<?= esc_attr($game['link_show_details'] ?? '') ?>"
                                        onclick="gameCopyLink(this)">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/>
                                    </svg>
                                    <span class="copy-tooltip absolute -top-9 left-1/2 -translate-x-1/2 bg-black text-white text-xs px-2 py-1 rounded opacity-0 pointer-events-none transition-opacity whitespace-nowrap">کپی شد!</span>
                                </button>
                            </div>
                            <div class="!text-white text-center leading-[1.5]">
                                <div><?= $game["date"] ?? '' ?></div>
                                <div><?= $game["time"] ?? '' ?></div>
                                <div><?php if (!empty($game["referee"])) { echo ' داور : ' . $game["referee"]; } ?></div>
                            </div>

                            <div class="flex justify-center !mt-10 gap-4">
                                <a href="<?= $game["player_1_url"] ?? '#' ?>">
                                    <div class="flex justify-center items-center flex-col gap-4">
                                        <div class="flex justify-center items-center w-[120px] sm:w-[150px] md:h-[100px] h-[80px] !border-[#CA0000] rounded-[10px] !border !border-[1px] relative">
                                            <img class="absolute !bottom-[0px] !w-full h-[95px] sm:h-[109px] md:h-[129px] object-contain" src="<?= $game['player_1_avatar'] ?? Helper::getAvatar('default_avatar_attachment_id') ?>" alt="">
                                        </div>
                                        <span class="!text-white text-center text-sm md:text-lg font-bold"><?= $game["player_1_name"] ?? '' ?></span>
                                    </div>
                                </a>
                                <div class="flex justify-center items-center">
                                    <div class="flex p-1 vs-seal justify-around items-center w-[70px] h-[39px] border-[#CA0000] rounded-[5px] !font-bold !text-white !border !border-[1px]">
                                        <span><?= !empty($game["final_scores"]) ? $game['final_scores']['player1_wins'] : 0 ?></span>
                                        <span class="h-[80%] my-auto border-l-[#CA0000] !border-l"></span>
                                        <span><?= !empty($game["final_scores"]) ? $game['final_scores']['player2_wins'] : 0 ?></span>
                                    </div>
                                </div>
                                <a class="flex flex-col gap-3 justify-center items-center" href="<?= $game['player_2_url'] ?? '#' ?>">
                                    <div class="flex justify-center items-center w-[120px] sm:w-[150px] md:h-[100px] h-[80px] !border-[#CA0000] rounded-[10px] !border !border-[1px] relative">
                                        <img class="absolute !bottom-[0px] !w-full h-[95px] sm:h-[109px] md:h-[129px] object-contain" src="<?= $game['player_2_avatar'] ?? Helper::getAvatar('default_avatar_attachment_id') ?>" alt="">
                                    </div>
                                    <span class="!text-white text-center text-sm md:text-lg font-bold"><?= $game['player_2_name'] ?? '' ?></span>
                                </a>
                            </div>

                            <div class="flex justify-center items-center mt-5 <?php if (!empty($game['iframe_code'])): ?> flex-col gap-3 <?php endif; ?>">
                                <?php
                                $link1 = add_query_arg('game_id', $game['game_id'] ?? 0, $player_game_details_page_url);
                                ?>
                                <?php if (!empty($game['iframe_code'])): ?>
                                    <a href="<?= $game['live'] ?? '#' ?>" class="text-center flex justify-center items-center !text-white w-[120px] sm:w-[150px] h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000] bg-[#CA0000] sm:text-[16px] text-[12px]">نمایش لایو بازی</a>
                                <?php endif; ?>
                                <a href="<?= $link1 ?>" class="text-center flex justify-center items-center !text-white w-[120px] sm:w-[150px] h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000] bg-[#CA0000] sm:text-[16px] text-[12px]">نمایش جزئیات</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <!-- ============================================
         تب جدول (ادغام جدول حذفی + رنکینگ)
         ============================================ -->
    <div class="relative mx-auto md:px-auto !mb-10" x-show="active === 'table'">

        <?php if ($is_league): ?>
            <!-- ============ لیگ: رنکینگ ============ -->
            <h3 class="!mt-15
            !font-bold
            !text-white
            lg:!text-[40px]
            !text-[30px]
            !leading-[100%]
            !tracking-[0%]
            !text-center" style="width: auto;">جدول</h3>

            <div class="sm:!px-10 xl:!px-20 2xl:!px-50 !mt-10 sm:!mt-15 w-[95%] [@media(max-width:797px)]:!mx-auto md:w-[100%] lg:w-[100%] relative !z-1000">
                <div id="panel-ranking" role="tabpanel" aria-labelledby="tab-ranking">
                    <!-- نسخه دسکتاپ -->
                    <div class="ranking-desktop-only">
                        <?php
                        $ranking_model = new \App\model\rankingModel();
                        echo $ranking_model->ranking_desktop(512, $match_id, 'all', 'rankingTable2_desktop');
                        ?>
                    </div>

                    <!-- نسخه موبایل -->
                    <div class="ranking-mobile-only">
                        <?php
                        $ranking_model = new \App\model\rankingModel();
                        echo $ranking_model->display_ranking_league(512, $match_id, 'all', 'rankingTable2_mobile');
                        ?>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <!-- ============ حذفی: جدول ============ -->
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
            <div id="panel-draw" role="tabpanel" aria-labelledby="tab-draw" class="!py-[-30px] sm:!py-3 !text-white flex flex-col gap-10 justify-center items-center">
                <?php if (count($data_rounds_real['winners_tabel'])) $elimination_controller->create_elimination_table_new($data_rounds_real, "single"); ?>
                <?php if (count($data_rounds_real['losers_tabel'])) $elimination_controller->create_elimination_loser_table_new($data_rounds_real, $is_double_elimination ? "duble" : "single"); ?>
            </div>
        <?php endif; ?>

    </div>

</section>

<script src="<?= AS_URl_assets . '/js/jquery.min.js' ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/share.js?v=' . time() ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/screenshot.js?v=' . time() ?>"></script>
