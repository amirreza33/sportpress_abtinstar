<?php

// فرض: کنترلر را include کنی یا autoload
$controller = new \App\controller\playerSingleController();
$data = $controller->index(); // آرایه داده‌ها

// اگر داده‌ها وجود ندارد، پیام خطا نمایش بده
if (!$data) {
    echo '<p>داده‌های بازیکن یافت نشد.</p>';
    return;
}

// استخراج داده‌ها
$player_info = $data['player_info'];
if(isset($player_info['age']) and $player_info['age'] != 'نامشخص') $player_info['age'] = $player_info['age'].' سال';
$total_score = $data['total_score'];
$player_games = $data['player_games'];
?>
<!doctype html>
<html lang="fa_IR" dir="rtl">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if (is_singular() && pings_open()) : ?>
        <link rel="pingback" href="<?php esc_url(get_bloginfo('pingback_url')); ?>">
    <?php endif; ?>
    <script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>

    <?php wp_head(); ?>
    <style>
        @font-face {
            font-family: "f-estedad";
            src: url("<?= AS_URl_assets ?>/fonts/Estedad-Thin.ttf");
            font-weight: 300;
        }

        @font-face {
            font-family: "f-estedad";
            src: url("<?= AS_URl_assets ?>/fonts/Estedad-Light.ttf");
            font-weight: 400;
        }

        @font-face {
            font-family: "f-estedad";
            src: url("<?= AS_URl_assets ?>/fonts/Estedad-Bold.ttf");
            font-weight: 700;
        }

        @font-face {
            font-family: "f-estedad";
            src: url("<?= AS_URl_assets ?>/fonts/Estedad-Black.ttf");
            font-weight: 900;
        }

        * {
            font-family: f-estedad, serif;
            font-weight: lighter;
        }
        .icon {
            width: 1em;
            height: 1em;
            background-image: url("<?= AS_URl_assets ?>/images/up.png");
            background-position: center center;
            background-size: cover;
            background-repeat: no-repeat;
            color: green;
        }
        .icon-down {
            width: 1em;
            height: 1em;
            background-image: url("<?= AS_URl_assets ?>/images/down.png");
            background-position: center center;
            background-size: cover;
            background-repeat: no-repeat;
            color: green;
        }
        .icon-up {
            width: 1em;
            height: 1em;
            background-image: url("<?= AS_URl_assets ?>/images/up.png");
            background-position: center center;
            background-size: cover;
            background-repeat: no-repeat;
            color: green;
        }
    </style>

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

    <!-- tab panels -->
    <script>
        function activateTab(name) {
            const tabs = ['info', 'ranking', 'games'];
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
                const order = ['tab-info', 'tab-ranking', 'tab-games'];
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
        // اسکریپت لایو آپدیت (برای بازی‌های بازیکن)
        document.addEventListener('DOMContentLoaded', function() {
            const playerId = <?php echo intval($_GET['player_id'] ?? 0); ?>;  // پاس دادن player_id از PHP به JS
            const ajaxUrl = '<?php echo admin_url('admin-ajax.php'); ?>';  // URL Ajax WordPress

            function fetchAndUpdateGames() {
                // اضافه کردن player_id به URL Ajax
                const url = ajaxUrl + '?action=get_player_games&player_id=' + playerId;
                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        const gamesContainer = document.getElementById('games-container');  // استفاده از ID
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
                                            <a href="#" class="py-2 w-1/3 flex flex-col items-center hover:!bg-gray-200 rounded-xl">
                                                <figure class="w-20 lg:w-32 h-20 lg:h-32 overflow-hidden rounded-full border border-gray-200">
                                                    <img src="${game.player_1_avatar || '<?= AS_URl_assets . '/avatar.jpg' ?>'}" class="w-full h-full object-cover" alt="" loading="lazy">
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
                                            <a href="#" class="py-2 w-1/3 flex flex-col items-center hover:!bg-gray-200 rounded-xl">
                                                <figure class="w-20 lg:w-32 h-20 lg:h-32 overflow-hidden rounded-full border border-gray-200">
                                                    <img src="${game.player_2_avatar || '<?= AS_URl_assets . '/avatar.jpg' ?>'}" class="w-full h-full object-cover" alt="" loading="lazy">
                                                </figure>
                                                <span class="text-lg font-bold">${game.player_2_name}</span>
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

<div class="mx-auto max-w-6xl">
    <main class="py-20">

        <div class="lg:px-48 flex flex-col gap-y-5">

            <!-- profile -->
            <div class="flex flex-col items-center justify-center">
                <figure class="w-20 lg:w-32 h-20 lg:h-32 overflow-hidden rounded-full border border-gray-200">
                    <img src="<?= $player_info['avatar'] ?>" class="w-full h-full object-cover" alt="" loading="lazy"/>
                </figure>
                <h1 class="text-center text-4xl !font-bold"><?= $player_info['name'] ?></h1>
            </div>

            <!-- tabs -->
            <div class="w-full max-w-3xl mx-auto" style="background: orange">
                <!-- Tab list -->
                <div role="tablist" style="margin-top: 15px"  aria-label="Sections" class="inline-flex gap-x-3">
                    <div id="tab-info" role="tab" aria-selected="true" aria-controls="panel-info" class="px-4 py-2 !font-bold !rounded-lg !bg-teal-600 !text-white font-medium shadow-sm outline-none focus:ring-2 focus:ring-teal-200 cursor-pointer" onclick="activateTab('info')">
                        جزئیات
                    </div>
                    <div id="tab-ranking" role="tab" aria-selected="false" aria-controls="panel-ranking" class="ml-1 px-4 py-2 !font-bold !rounded-lg text-gray-600 hover:text-gray-900 hover:bg-white outline-none focus:ring-2 focus:ring-teal-200 cursor-pointer" onclick="activateTab('ranking')">
                        امتیاز کل
                    </div>
                    <div id="tab-games" role="tab" aria-selected="false" aria-controls="panel-games" class="ml-1 px-4 py-2 !font-bold !rounded-lg text-gray-600 hover:text-gray-900 hover:bg-white outline-none focus:ring-2 focus:ring-teal-200 cursor-pointer" onclick="activateTab('games')">
                        بازی ها
                    </div>
                </div>

                <!-- Tab panels -->
                <div class="mt-4">
                    <div id="panel-info" role="tabpanel" aria-labelledby="tab-info">
                        <div class="p-4 bg-gray-50 border border-gray-200 rounded-md shadow">
                            <h3 class="text-lg font-semibold">Info</h3>
                            <div class="flex flex-wrap text-right">
                                <div class="p-5 w-1/2">
                                    <span>نام</span>
                                    <p class="text-lg !font-bold"><?= $player_info['name'] ?></p>
                                </div>
                                <div class="p-5 w-1/2">
                                    <span>موقعیت</span>
                                    <p class="text-lg !font-bold"><?= $player_info['location'] ?></p>
                                </div>
                                <div class="p-5 w-1/2">
                                    <span>امتیاز کل</span>
                                    <p class="text-lg !font-bold"><?= $total_score ?></p>
                                </div>
                                <div class="p-5 w-1/2">
                                    <span>سن</span>
                                    <p class="text-lg !font-bold"><?= $player_info['age'] ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="panel-ranking" role="tabpanel" aria-labelledby="tab-ranking" hidden>
                        <div class="p-4 bg-gray-50 border border-gray-200 rounded-md shadow">
                            <h3 class="text-lg font-semibold">امتیاز کل</h3>
                            <p>امتیاز کل شما: <?= $total_score ?></p>
                        </div>
                    </div>

                    <div id="panel-games" role="tabpanel" aria-labelledby="tab-games" hidden>
                        <div class="p-4 bg-white border border-gray-200 rounded-md shadow">
                            <h3 class="text-lg font-semibold">Games</h3>
                            <div id="games-container">
                                <?php foreach ($player_games as $game): ?>
                                    <div class="mb-5 p-2 lg:p-10 border border-gray-200 rounded-xl bg-gray-50">
                                        <div class="flex flex-wrap items-center justify-between">
                                            <!-- مشابه کد شما، اما دینامیک -->
                                            <a href="<?= $game["player_1_url"] ?>" class="py-2 w-1/3 flex flex-col items-center hover:!bg-gray-200 rounded-xl">
                                                <figure class="w-20 lg:w-32 h-20 lg:h-32 overflow-hidden rounded-full border border-gray-200">
                                                    <img src="<?= $game['player_1_avatar'] ?? AS_URl_assets . '/p1.jpeg' ?>" class="w-full h-full object-cover" alt="" loading="lazy" />
                                                </figure>

                                                <span class="text-lg font-bold"><?= $game['player_1_name'] ?? 'نامشخص' ?></span>

                                            </a>
                                            <div class="w-1/3 flex flex-col items-center">
                                                <div><?= $game['time'] ?? '' ?></div>
                                                <div class="text-gray-500"><?= $game['address'] ?? '' ?></div>
                                                <div><?= $game['title'] ?? '' ?></div>
                                                <div class="mt-12 py-3 border border-gray-300 bg-gray-100 rounded-lg">
                                                    <div class="flex flex-wrap items-center divide-x divide-gray-300 font-bold">
                                                        <div class="w-12 text-xl text-center"><?= $game['final_scores']['player1_wins'] ?? 0 ?></div>
                                                        <div class="w-12 text-xl text-center"><?= $game['final_scores']['player2_wins'] ?? 0 ?></div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <button class="!mt-5 !bg-red-500 !text-white !font-bold !rounded-lg" type="button">جزییات مسابقه</button>
                                                </div>
                                            </div>
                                            <a href="<?= $game["player_2_url"] ?>" class="py-2 w-1/3 flex flex-col items-center hover:!bg-gray-200 rounded-xl">
                                                <figure class="w-20 lg:w-32 h-20 lg:h-32 overflow-hidden rounded-full border border-gray-200">
                                                    <img src="<?= $game['player_2_avatar'] ?? AS_URl_assets . '/p2.jpeg' ?>" class="w-full h-full object-cover" alt="" loading="lazy" />
                                                </figure>

                                                <span class="text-lg font-bold"><?= $game['player_2_name'] ?? 'نامشخص' ?></span>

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
                                                    <?php if (!empty($game['frames_data']['points1'])): ?>
                                                        <?php for ($i = 0; $i < count($game['frames_data']['points1']); $i++): ?>
                                                            <div class="py-2 flex flex-wrap items-center justify-around text-center">
                                                                <div class="w-1/5"><?= $game['frames_data']['plusfiftin1'] ?? '-' ?></div>
                                                                <div class="w-1/5"><?= $game['frames_data']['points1'][$i] ?? '-' ?></div>
                                                                <div class="w-1/5"><?= $i + 1 ?></div>
                                                                <div class="w-1/5"><?= $game['frames_data']['points2'][$i] ?? '-' ?></div>
                                                                <div class="w-1/5"><?= $game['frames_data']['plusfiftin2'] ?? '-' ?></div>
                                                            </div>
                                                        <?php endfor; ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                function activateTab(name) {
                    const tabs = ['info', 'ranking', 'games'];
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
                        const order = ['tab-info', 'tab-ranking', 'tab-games'];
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
        </div>

    </main>
</div>

<?php wp_footer(); ?>
</body>
</html>

<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . 'assets/css/shortcodes/home.css' ?>">
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<script defer src="<?php echo AS_DIR_VIEW_URL ?>assets/js/alpine.min.js"></script>
<section class="">
    <div class="h-[1550px] sm:h-[1550px] md:h-[1000px] lg:h-[900px] !border-[#ca0000] relative !border-1 !rounded-[30px] !w-[97%] mx-auto flex flex-col items-center justify-center">
        <div class="absolute z-2 -top-30 xl:-top-25 -right-4 w-[100px] h-[103px] md:w-[217px] md:h-[220px] bg-black rounded-full flex items-center justify-center overflow-hidden ">
            <img class="!w-[80%] !h-[80%]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/player1" alt="">
        </div>
        <div class="!bg-red-500 relative !mt-[-60px] xl:!mt-[0px] !rounded-t-[30px] w-[100%] h-[45%] !overflow-hidden z-1 ">
            <div class="flex justify-end items-center h-[100%] z-2 top-0 -left-0 opacity-[20%]">
                <img class="h-[200%] sm:h-[400%] !ml-[-100px] sm:!ml-[-200px] !mt-[100px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/player.png" alt="">
            </div>


            <div class="absolute top-[50px] left-1/2  -translate-x-1/2  flex flex-col items-center justify-center">
                <div class="h-[200px] w-[200px] !border-3 !border-black !rounded-full relative">
                    <img class="absolute bottom-0  h-[120%] min-h-[120%] object-cover " src="<?= $player_info['avatar'] ?>" alt="<?= $player_info['name'] ?>">

                    <div class="absolute z-3 bottom-0  flex justify-center items-center !border-3 !bg-white !h-[73px] !w-[79px] !border-black !rounded-full">
                        <img class="  h-[80%] w-[80%] " src="<?= AS_DIR_VIEW_URL ?>/assets/images/insta.png" alt="">
                    </div>
                </div>
                <div class="mx-auto [text-shadow:6px_9px_4px_#000000CC!important] !text-white !text-[35px] md:!text-[45px] lg:!text-[54px] !text-center !flex !items-center !justify-center"><?= $player_info['name'] ?></div>
            </div>
        </div>
        <div class=" bg-[#180404] !my-4 lg:!my-auto xl:bottom-10 rounded-[20px] !border-[#CA0000] !border-1 w-[90%] mx-auto">
            <div class=" grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-4 px-4 items-center justify-items-center">
                <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%] ">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/icon-age.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[28px]">سن</div>
                    </div>
                    <div class="!text-white text-bold text-[20px] flex justify-center items-center"><?= $player_info['age'] ?> </div>
                </div>
                <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%] ">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/location.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[28px]">استان</div>
                    </div>
                    <div class="!text-white text-bold text-[20px]  flex justify-center items-center">تهران</div>
                </div>
                <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%] ">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/winner.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[28px]">تعداد بازی</div>
                    </div>
                    <div class="!text-white text-bold text-[20px] flex justify-center items-center">3</div>
                </div>
                <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%] ">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/score.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[28px]">جمع امتیازات</div>
                    </div>
                    <div class="!text-white text-bold text-[20px] flex justify-center items-center"><?= $total_score ?></div>
                </div>
<!--            </div>-->
<!--            <div class="grid grid-cols-3 xl:grid-cols-4 gap-4 px-4 items-center">-->
                <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%] ">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/score.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[28px]">جمع امتیازات</div>
                    </div>
                    <div class="!text-white text-bold text-[20px] flex justify-center items-center"><?= $total_score ?></div>
                </div>
                <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%] ">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/board.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[28px]">هیبت</div>
                    </div>
                    <div class="!text-white text-bold text-[20px] flex justify-center items-center"></div>
                </div>
                <div class="bg-[#231212] !rounded-[20px] justify-center !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%] ">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/trophy.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[28px]">تعداد قهرمانی</div>
                    </div>
                    <div class="!text-white text-bold text-[20px] flex justify-center items-center">4</div>
                </div>
                <div class="bg-[#231212] !rounded-[20px] justify-center !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%] ">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/prize.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[28px]">رتبه</div>
                    </div>
                    <div class="!text-white text-bold text-[20px] flex justify-center items-center">4</div>
                </div>

            </div>
        </div>
    </div>

    <div class="w-[97%] !mt-[-35px] mx-auto ">

        <div class="flex items-center justify-start gap-3">
            <div class="bg-[#ca0000] rounded-[67px] !text-white !w-[101px] !h-[35px] flex items-center justify-center ">بیو </div>
            <div class="!border-[#ca0000] !border-1 rounded-[67px] !text-white !w-[101px] !h-[35px] flex items-center justify-center ">ویدیو ها </div>
        </div>
        <p class="!text-white mx-auto sm:!mx-1 !text-[16px] md:!text-[24px] !font-bold !indent-0 text-justify leading-relaxed w-[95%]">ابراهیم معصوم بابایی یکی از با استعدادترین و آرام‌ترین بازیکنان نسل جدید بیلیارد ایران است. از کودکی عاشق صدای برخورد توپ‌ها بود و در سالن‌های قدیمی تبریز چوب به دست گرفت. لقب «معصومِ سیاه» را به خاطر چهره معصومانه و در عین حال بازی مرگبار و بی‌رحمش روی میز سیاه‌رنگ به او دادند. او در سال ۱۴۰۱ با بریک ۱۴۴ در تورنمنت سراسری مشهد همه را شوکه کرد و یک سال بعد در فینال لیگ برتر ناین‌بال تهران با رن ۹ تایی قهرمان شد. طرفدارانش می‌گویند وقتی ابراهیم بالای میز می‌ایستد، انگار زمان متوقف می‌شود؛ فقط صدای نفس‌های عمیق و ضربه‌های دقیقش شنیده می‌شود. شعارش: «من با توپ‌ها حرف نمی‌زنم… اونا خودشون راهشون رو پیدا می‌کنن.»</p>

    </div>
    <div class="w-[97%] !mt-[-55px] md:!mt-[-35px] mx-auto">
        <div class="rounded-[20px] !border-[#CA0000] !border-1">
            <div class="flex justify-start !mt-[-40px] items-center">
                <img class="w-[90px] h-[90px] md:w-[117px] md:h-[117px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/trophy-1.png" alt="">
                <h2 class="!text-white !font-semibold !text-[20px] md:!text-[30px]">تاریخچه مسابقات</h2>
            </div>
            <div class="w-full overflow-x-auto !mt-[-80px] md:mt-0">
                <table class="w-[100%] min-w-[700px]">
                <tr class="!bg-[#5F5F5F] !border-y-[#CA0000] !border-1">
                    <th class="!text-white !text-[12px] md:!text-[20px] !py-8 !font-bold">تاریخ</th>
                    <th class="!text-white !text-[12px] md:!text-[20px] !font-bold">رویداد</th>
                    <th class="!text-white !text-[12px] md:!text-[20px] !font-bold">حریف</th>
                    <th class="!text-white !text-[12px] md:!text-[20px] !font-bold">نوع بازی</th>
                    <th class="!text-white !text-[12px] md:!text-[20px] !font-bold">نتیجه</th>
                    <th class="!text-white !text-[12px] md:!text-[20px] !font-bold"> وضعیت</th>
                </tr>
                    <?php if (!empty($player_games)){
                        foreach ($player_games as $game) {
                            $color = match ($game['result']) {
                                'برد'      => '[#26D266]',
                                'باخت'     => '[#CA0000]',
                                default    => '[#00BCD4]', // در انتظار
                            };
                        ?>
                        <tr class="!border-y-[#CA0000] !border-1">
                            <th class="!text-white !text-[12px] md:!text-[20px] !py-8 !font-bold"><?= $game['time'] ?></th>
                            <th class="!text-white !text-[12px] md:!text-[20px] !font-bold"><?= $game['match_name'] ?></th>
                            <th class="!text-white !text-[12px] md:!text-[20px] !font-bold"><?= $game['rival'] ?></th>
                            <th class="!text-white !text-[12px] md:!text-[20px] !font-bold"><?= $game['competition_type'] ?></th>
                            <th class="!text-<?= $color ?> !text-[12px] md:!text-[24px] !font-bold"><?= $game['final_scores'] ? $game['final_scores']['player1_wins']: 0  ?>-<?= $game['final_scores'] ? $game['final_scores']['player2_wins']: 0  ?></th>
                            <th class="!text-white !text-[12px] md:!text-[15px] !font-bold"><div class="!bg-<?= $color ?> md:!w-[90px] md:!h-[46px] rounded-[44px] flex justify-center items-center mx-auto"><?= $game['result'] ?></div></th>
                        </tr>
                   <?php } }?>
            </table>
            </div>
        </div>
    </div>

</section>