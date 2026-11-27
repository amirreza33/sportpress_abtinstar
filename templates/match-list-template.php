<?php
/*
Template Name: Matches Combined
Template Post Type: page
*/

use AsInc\Helper;

$match_id = 1 ;
$match_id = intval($_GET['match_id'] ?? 0);  // استخراج match_id از URL
$controller = new \App\controller\matchGamesController();

$match_id = sanitize_text_field($match_id) ;
$games = $controller->get_games_array($match_id);

echo $controller->notice->show_notices_tailwind($controller->notice) ?? '';  // نمایش نوتیفیکیشن‌ها

// داده‌های استاتیک برای نمودار (از صفحه دوم)
$elimination_controller = new \App\controller\eliminationTableHelper();
$elimination_data_controller = new \App\controller\org_elimination_table();
$data_rounds_real = [
    "winners_tabel" => [
        "round_1" => [1, 2, 3, 4, 5, 6, 7, 8],
        "round_2" => [2, 3, 6, 8],
        "round_3" => [2, 8],
        "round_4" => [8],
    ]
];
$data_rounds_real = $elimination_data_controller->getEliminationData($match_id) ;
$knockout_type = get_post_meta($match_id, 'knockout_table_type', true);
$is_double_elimination = in_array($knockout_type, ['doubleElimination', 'doubleEliminationGroup'], true);
if (!$is_double_elimination) {
    $data_rounds_real = $elimination_controller->getSingleEliminationData($match_id);
}
$has_winner_bracket = !empty($data_rounds_real['winners_tabel']['round_1'])
    && is_array($data_rounds_real['winners_tabel']['round_1']);
$has_loser_bracket = !empty($data_rounds_real['losers_tabel']['round_1'])
    && is_array($data_rounds_real['losers_tabel']['round_1']);

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if (is_singular() && pings_open()) : ?>
        <link rel="pingback" href="<?php esc_url(get_bloginfo('pingback_url')); ?>">
    <?php endif; ?>
    <script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
    <?php wp_head(); ?>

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

                                html += `
                                    <div class="p-2 lg:p-10 border border-gray-200 rounded-xl bg-gray-50">
                                        <div class="flex flex-wrap items-center justify-between">
                                            <a href="${game.player_1_url}" class="py-2 w-1/3 flex flex-col items-center hover:!bg-gray-200 rounded-xl">
                                                <figure class="w-20 lg:w-32 h-20 lg:h-32 overflow-hidden rounded-full border border-gray-200">
                                                    <img src="${game.player_1_avatar || '<?=  Helper::getAvatar('default_avatar_attachment_id') ?>'}" class="w-full h-full object-cover" alt="" loading="lazy">
                                                </figure>
                                                <span class="text-lg font-bold">${game.player_1_name}</span>
                                            </a>
                                            <div class="w-1/3 flex flex-col items-center">
                                                <div>${game.time || ''}</div>
                                                <div class="text-gray-500">${game.address || ''}</div>
                                                <div>${game.title || ''}</div>
                                                <div class="mt-12 py-3 border border-gray-300 bg-gray-100 rounded-lg">
                                                    <div class="flex flex-wrap items-center divide-x divide-gray-300 font-bold">
                                                        <div class="w-12 text-xl text-center">${game.final_scores ? game.final_scores.player1_wins : 0}</div>
                                                        <div class="w-12 text-xl text-center">${game.final_scores ? game.final_scores.player2_wins : 0}</div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <button class="!mt-5 !bg-red-500 !text-white !font-bold !rounded-lg" type="button">جزییات مسابقه</button>
                                                </div>
                                            </div>
                                            <a href="${game.player_2_url}" class="py-2 w-1/3 flex flex-col items-center hover:!bg-gray-200 rounded-xl">
                                                <figure class="w-20 lg:w-32 h-20 lg:h-32 overflow-hidden rounded-full border border-gray-200">
                                                    <img src="${game.player_2_avatar || '<?=  Helper::getAvatar('default_avatar_attachment_id') ?>'}" class="w-full h-full object-cover" alt="" loading="lazy">
                                                </figure>
                                                <span class="text-lg font-bold">${game.player_2_name}</span>
                                            </a>
                                            <div class="mt-10 w-full overflow-hidden scale-y-95 opacity-0 pointer-events-none max-h-0">
                                                <div class="bg-gray-200 divide-y divide-gray-400 border border-gray-400 rounded-lg">
                                                    <div class="py-2 flex flex-wrap items-center justify-around font-bold text-center">
                                                        <div class="w-1/5">Break 50+</div>
                                                        <div class="w-1/5">Points</div>
                                                        <div class="w-1/5">Frame</div>
                                                        <div class="w-1/5">Points</div>
                                                        <div class="w-1/5">Break 50+</div>
                                                    </div>
                                                    ${framesHtml}  <!-- rows فریم‌ها -->
                                                </div>
                                            </div>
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
</head>
<body>
<div class="mx-auto max-w-6xl" style="background: orange">
    <main class="py-20">
        <h1 class="!mb-20 text-center text-4xl !font-bold">لیست بازی ها</h1>

        <!-- Tab list -->
        <div role="tablist" aria-label="Sections" class="mb-10 flex justify-center gap-x-3">
            <div id="tab-matches"
                 role="tab"
                 aria-selected="true"
                 aria-controls="panel-matches"
                 class="px-4 py-2 !font-bold !rounded-lg !bg-teal-600 !text-white font-medium shadow-sm
                            outline-none focus:ring-2 focus:ring-teal-200 cursor-pointer"
                 onclick="activateTab('matches')">
                بازی ها
            </div>
            <div id="tab-draw"
                 role="tab"
                 aria-selected="false"
                 aria-controls="panel-draw"
                 class="ml-1 px-4 py-2 !font-bold !rounded-lg text-gray-600 hover:text-gray-900
                            hover:bg-white outline-none focus:ring-2 focus:ring-teal-200 cursor-pointer"
                 onclick="activateTab('draw')">
                جدول حذفی
            </div>
            <div id="tab-ranking"
                 role="tab"
                 aria-selected="false"
                 aria-controls="panel-ranking"
                 class="ml-1 px-4 py-2 !font-bold !rounded-lg text-gray-600 hover:text-gray-900
                            hover:bg-white outline-none focus:ring-2 focus:ring-teal-200 cursor-pointer"
                 onclick="activateTab('ranking')">
                رنکینگ
            </div>
        </div>

        <!-- Tab panel for بازی ها (dynamic from backend) -->
        <div id="panel-matches" role="tabpanel" aria-labelledby="tab-matches"  class="lg:px-48 flex flex-col gap-y-5">
            <div id="games-container">
                <?php foreach ($games as $game): ?>
                    <div class="p-2 lg:p-10 border border-gray-200 rounded-xl bg-gray-50">
                        <div class="flex flex-wrap items-center justify-between">
                            <a href="<?= $game["player_1_url"] ?>" class="py-2 w-1/3 flex flex-col items-center hover:!bg-gray-200 rounded-xl">
                                <figure class="w-20 lg:w-32 h-20 lg:h-32 overflow-hidden rounded-full border border-gray-200">
                                    <img src="<?= $game["player_1_avatar"] ?>" class="w-full h-full object-cover" alt="" loading="lazy" />
                                </figure>
                                <span class="text-lg font-bold"><?= $game["player_1_name"] ?></span>
                            </a>
                            <div class="w-1/3 flex flex-col items-center">
                                <div ><?= $game["time"] ?></div>
                                <div class="text-gray-500"><?= $game["address"] ?></div>
                                <div><?= $game["title"] ?></div>
                                <div class="mt-12 py-3 border border-gray-300 bg-gray-100 rounded-lg">
                                    <div class="flex flex-wrap items-center divide-x divide-gray-300 font-bold">
                                        <div class="w-12 text-xl text-center"><?= $game["final_scores"]["player1_wins"] ?></div>
                                        <div class="w-12 text-xl text-center"><?= $game["final_scores"]["player2_wins"] ?></div>
                                    </div>
                                </div>
                                <div>
                                    <button class="!mt-5 !bg-red-500 !text-white !font-bold !rounded-lg" type="button">جزییات مسابقه</button>
                                </div>
                            </div>
                            <a href="<?= $game["player_2_url"] ?>" class="py-2 w-1/3 flex flex-col items-center hover:!bg-gray-200 rounded-xl">
                                <figure class="w-20 lg:w-32 h-20 lg:h-32 overflow-hidden rounded-full border border-gray-200">
                                    <img src="<?= $game["player_2_avatar"] ?>" class="w-full h-full object-cover" alt="" loading="lazy" />
                                </figure>
                                <span class="text-lg font-bold"><?= $game["player_2_name"] ?></span>
                            </a>
                            <div class="mt-10 w-full">
                                <div class="bg-gray-200 divide-y divide-gray-400 border border-gray-400 rounded-lg">
                                    <div class="py-2 flex flex-wrap items-center justify-around font-bold text-center">
                                        <div class="w-1/5">Break 50+</div>
                                        <div class="w-1/5">Points</div>
                                        <div class="w-1/5">Frame</div>
                                        <div class="w-1/5">Points</div>
                                        <div class="w-1/5">Break 50+</div>
                                    </div>
                                    <?php $i = 0; foreach ($game["frames_data"]["points1"] as $point): ?>
                                        <div class="py-2 flex flex-wrap items-center justify-around text-center">
                                            <div class="w-1/5"><?= $game["frames_data"]["plusfiftin1"] ?></div>
                                            <div class="w-1/5"><?= $game["frames_data"]["points1"][$i] ?></div>
                                            <div class="w-1/5"><?= $i + 1 ?></div>
                                            <div class="w-1/5"><?= $game["frames_data"]["points2"][$i] ?></div>
                                            <div class="w-1/5"><?= $game["frames_data"]["plusfiftin2"] ?></div>
                                        </div>
                                        <?php $i++; endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Tab panel for نمودار (داده‌ی واقعی مسابقه) -->
        <div id="panel-draw" role="tabpanel" style="background: aliceblue" aria-labelledby="tab-draw" hidden>
            <?php
            if ($has_winner_bracket) {
                if ($is_double_elimination) {
                    echo '<h2 class="text-center font-bold text-xl my-6">جدول برنده‌ها</h2>';
                }
                $elimination_controller->create_elimination_table_new(
                    $data_rounds_real,
                    $is_double_elimination ? 'duble' : 'single'
                );
            }
            if ($is_double_elimination && $has_loser_bracket) {
                echo '<h2 class="text-center font-bold text-xl my-6">جدول بازنده‌ها</h2>';
                $elimination_controller->create_elimination_loser_table_new($data_rounds_real, 'single');
            }
            ?>
        </div>

        <!-- Tab panel for رنکینگ (using shortcode) -->
        <div id="panel-ranking" role="tabpanel" style="background: azure" aria-labelledby="tab-ranking" hidden class="lg:px-48">
            <?php echo do_shortcode('[ranking match_id="' . $match_id . '" max="512" competition_type="all" cssid="rankingTable1"]'); ?>
        </div>

    </main>
</div>
<?php wp_footer(); ?>
</body>
</html>
