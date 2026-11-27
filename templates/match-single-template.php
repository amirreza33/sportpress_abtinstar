<?php
/*
Template Name: Matches Single
Template Post Type: page
*/
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if (is_singular() && pings_open()) : ?>
        <link rel="pingback" href="<?php esc_url(get_bloginfo('pingback_url')); ?>">
    <?php endif; ?>
    <script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>

    <?php wp_head(); ?>

    <!-- match details -->
    <script>
        // Initialize: hide all details by adding Tailwind utility classes
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.mt-10.w-full').forEach(function (el) {
                // hidden state: scale-y-95, opacity-0, pointer-events-none, max-h-0, overflow-hidden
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
                // show: remove hidden utilities and set expanded utilities
                details.classList.remove('scale-y-95', 'opacity-0', 'pointer-events-none', 'max-h-0');
                // set a large max-h to allow expansion; Tailwind doesn't provide dynamic max-height via inline, use a large value class
                details.classList.add('scale-y-100', 'opacity-100', 'max-h-[1000px]');
                // ensure overflow visible after transition
                setTimeout(() => {
                    details.classList.remove('overflow-hidden');
                    details.classList.add('overflow-visible');
                }, 300);
            } else {
                // hide: revert to hidden utilities
                details.classList.remove('scale-y-100', 'opacity-100', 'max-h-[1000px]', 'overflow-visible');
                details.classList.add('overflow-hidden', 'scale-y-95', 'opacity-0', 'pointer-events-none', 'max-h-0');
                // after transition remove max-h restriction to keep DOM tidy (optional)
                setTimeout(() => {
                    // nothing required
                }, 300);
            }
        });
    </script>

    <!-- tab panels -->
    <script>
        function activateTab(name) {
            const tabs = ['matches', 'draw'];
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
                const order = ['tab-matches', 'tab-draw'];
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
</head>
<body>

<div class="mx-auto max-w-6xl">
    <main class="py-20">

        <h1 class="!mb-20 text-center text-4xl !font-bold">جزییات بازی</h1>

        <?php
        $matchId = absint($_GET['match_id'] ?? ($data['match_id'] ?? 0));
        $gamesController = new \App\controller\matchGamesController();
        $games = $matchId ? $gamesController->get_games_array($matchId) : [];
        $eliminationController = new \App\controller\eliminationTableHelper();
        $eliminationDataController = new \App\controller\org_elimination_table();
        $data_rounds_real = $matchId
            ? $eliminationDataController->getEliminationData($matchId)
            : ['winners_tabel' => [], 'losers_tabel' => []];
        $knockoutType = $matchId ? get_post_meta($matchId, 'knockout_table_type', true) : '';
        $isDoubleElimination = in_array($knockoutType, ['doubleElimination', 'doubleEliminationGroup'], true);
        ?>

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
                 aria-selected="true"
                 aria-controls="panel-draw"
                 class="ml-1 px-4 py-2 !font-bold !rounded-lg text-gray-600 hover:text-gray-900
                            hover:bg-white outline-none focus:ring-2 focus:ring-teal-200 cursor-pointer"
                 onclick="activateTab('draw')">
                نمودار
            </div>
        </div>

        <div id="panel-matches" role="tabpanel" aria-labelledby="tab-matches" class="lg:px-48 flex flex-col gap-y-5">
            <?php foreach ($games as $game) { ?>
                <div class="p-2 lg:p-10 border border-gray-200 rounded-xl bg-gray-50">
                    <div class="flex flex-wrap items-center justify-between">

                        <a href="#" class="py-2 w-1/3 flex flex-col items-center hover:!bg-gray-200 rounded-xl">
                            <figure class="w-20 lg:w-32 h-20 lg:h-32 overflow-hidden rounded-full border border-gray-200">
                                <img src="<?= AS_URl_assets . '/p1.jpeg' ?>" loading="lazy"
                                     class="w-full h-full object-cover"
                                     alt=""
                                />
                            </figure>
                            <span class="text-lg font-bold"><?= esc_html($game['player_1_name'] ?? '') ?></span>
                        </a>

                        <div class="w-1/3 flex flex-col items-center">
                            <div><?= esc_html($game['time'] ?? '') ?></div>
                            <div class="text-gray-500"><?= esc_html($game['date'] ?? '') ?></div>
                            <div><?= esc_html($game['title'] ?? '') ?></div>
                            <div class="mt-12 py-3 border border-gray-300 bg-gray-100 rounded-lg">
                                <div class="flex flex-wrap items-center divide-x divide-gray-300 font-bold">
                                    <div class="w-12 text-xl text-center"><?= esc_html($game['final_scores']['player1_wins'] ?? 0) ?></div>
                                    <div class="w-12 text-xl text-center"><?= esc_html($game['final_scores']['player2_wins'] ?? 0) ?></div>
                                </div>
                            </div>
                            <div>
                                <button class="!mt-5 !bg-teal-500 !border-none !text-white !font-bold !rounded-lg"
                                        type="button">
                                    جزییات مسابقه
                                </button>
                            </div>
                        </div>

                        <a href="#" class="py-2 w-1/3 flex flex-col items-center hover:!bg-gray-200 rounded-xl">
                            <figure class="w-20 lg:w-32 h-20 lg:h-32 overflow-hidden rounded-full border border-gray-200">
                                <img src="<?= AS_URl_assets . '/p2.jpeg' ?>" loading="lazy"
                                     class="w-full h-full object-cover"
                                     alt=""
                                />
                            </figure>
                            <span class="text-lg font-bold"><?= esc_html($game['player_2_name'] ?? '') ?></span>
                        </a>

                        <!-- match details -->
                        <div class="mt-10 w-full">
                            <div class="bg-gray-200 divide-y divide-gray-400 border border-gray-400 rounded-lg">
                                <div class="py-2 flex flex-wrap items-center justify-around font-bold text-center">
                                    <div class="w-1/5">Break 50+</div>
                                    <div class="w-1/5">Points</div>
                                    <div class="w-1/5">Frame</div>
                                    <div class="w-1/5">Points</div>
                                    <div class="w-1/5">Break 50+</div>
                                </div>
                                <div class="py-2 flex flex-wrap items-center justify-around text-center">
                                    <div class="w-1/5">-</div>
                                    <div class="w-1/5">69</div>
                                    <div class="w-1/5">1</div>
                                    <div class="w-1/5">5</div>
                                    <div class="w-1/5">-</div>
                                </div>
                                <div class="py-2 flex flex-wrap items-center justify-around text-center">
                                    <div class="w-1/5">-</div>
                                    <div class="w-1/5">0</div>
                                    <div class="w-1/5">2</div>
                                    <div class="w-1/5">128</div>
                                    <div class="w-1/5">106</div>
                                </div>
                                <div class="py-2 flex flex-wrap items-center justify-around text-center">
                                    <div class="w-1/5">-</div>
                                    <div class="w-1/5">16</div>
                                    <div class="w-1/5">3</div>
                                    <div class="w-1/5">61</div>
                                    <div class="w-1/5">-</div>
                                </div>
                                <div class="py-2 flex flex-wrap items-center justify-around text-center">
                                    <div class="w-1/5">-</div>
                                    <div class="w-1/5">103</div>
                                    <div class="w-1/5">4</div>
                                    <div class="w-1/5">1</div>
                                    <div class="w-1/5">-</div>
                                </div>
                                <div class="py-2 flex flex-wrap items-center justify-around text-center">
                                    <div class="w-1/5">-</div>
                                    <div class="w-1/5">77</div>
                                    <div class="w-1/5">5</div>
                                    <div class="w-1/5">55</div>
                                    <div class="w-1/5">-</div>
                                </div>
                                <div class="py-2 flex flex-wrap items-center justify-around text-center">
                                    <div class="w-1/5">103</div>
                                    <div class="w-1/5">103</div>
                                    <div class="w-1/5">6</div>
                                    <div class="w-1/5">0</div>
                                    <div class="w-1/5">-</div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            <?php } ?>
            <?php if (!$games) { ?>
                <p class="text-center text-gray-500">بازی‌ای برای این مسابقه ثبت نشده است.</p>
            <?php } ?>
        </div>

        <div id="panel-draw" role="tabpanel" aria-labelledby="tab-draw" hidden>
            <?= $data["display_notice"] ?? '' ?>
            <?php if (!empty($data_rounds_real['winners_tabel'])) {
                $eliminationController->create_elimination_table_new($data_rounds_real, 'single');
            }
            if ($isDoubleElimination && !empty($data_rounds_real['losers_tabel'])) {
                $eliminationController->create_elimination_loser_table_new($data_rounds_real, 'single');
            } ?>
        </div>

    </main>
</div>

<?php wp_footer(); ?>
</body>
</html>
