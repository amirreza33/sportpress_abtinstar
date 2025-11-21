<?php
/*
Template Name: Player List
Template Post Type: page
*/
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
</head>
<body>

<div class="mx-auto max-w-6xl">
    <main class="py-20">


        <div class="lg:px-48 flex flex-col gap-y-5">

            <!-- profile -->
            <div class="flex flex-col items-center justify-center">
                <figure class="w-20 lg:w-32 h-20 lg:h-32 overflow-hidden rounded-full border border-gray-200">
                    <img src="<?= AS_URl_assets . '/p1.jpeg' ?>" loading="lazy"
                         class="w-full h-full object-cover"
                         alt=""
                    />
                </figure>
                <h1 class="text-center text-4xl !font-bold">علی راستی</h1>
            </div>

            <!-- tabs -->
            <div class="w-full max-w-3xl mx-auto">
                <!-- Tab list -->
                <div role="tablist" aria-label="Sections" class="inline-flex gap-x-3">
                    <div id="tab-info" role="tab"
                            aria-selected="true"
                            aria-controls="panel-info"
                            class="px-4 py-2 !font-bold !rounded-lg !bg-teal-600 !text-white font-medium shadow-sm
                            outline-none focus:ring-2 focus:ring-teal-200 cursor-pointer"
                            onclick="activateTab('info')">
                        جزيیات
                    </div>
                    <div id="tab-ranking"
                            role="tab"
                            aria-selected="false"
                            aria-controls="panel-ranking"
                            class="ml-1 px-4 py-2 !font-bold !rounded-lg text-gray-600 hover:text-gray-900
                            hover:bg-white outline-none focus:ring-2 focus:ring-teal-200 cursor-pointer"
                            onclick="activateTab('ranking')">
                        رده بندی
                    </div>
                    <div id="tab-games"
                            role="tab"
                            aria-selected="false"
                            aria-controls="panel-games"
                            class="ml-1 px-4 py-2 !font-bold !rounded-lg text-gray-600 hover:text-gray-900
                            hover:bg-white outline-none focus:ring-2 focus:ring-teal-200 cursor-pointer"
                            onclick="activateTab('games')">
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
                                    <p class="text-lg !font-bold">علی راستی</p>
                                </div>

                                <div class="p-5 w-1/2">
                                    <span>موقعیت</span>
                                    <p class="text-lg !font-bold">تهران</p>
                                </div>

                                <div class="p-5 w-1/2">
                                    <span>رتبه رده بندی</span>
                                    <p class="text-lg !font-bold">14</p>
                                </div>

                                <div class="p-5 w-1/2">
                                    <span>سن</span>
                                    <p class="text-lg !font-bold">25</p>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div id="panel-ranking" role="tabpanel" aria-labelledby="tab-ranking" hidden>
                        <div class="p-4 bg-gray-50 border border-gray-200 rounded-md shadow">
                            <h3 class="text-lg font-semibold">Ranking</h3>
                            <?php for ($i = 0; $i < 10; $i++) { ?>
                                <div class="mb-3 p-3 flex items-center bg-white border border-gray-200 rounded-xl">

                                    <div class="flex-1 flex items-center">
                                        <div class="w-16 h-16 flex items-center justify-center text-3xl">
                                            <?= ($i) + 1; ?>
                                        </div>

                                        <div>علی راستی</div>
                                    </div>

                                    <div class="flex items-center gap-x-2">
                                        <span>700</span>
                                        <span class="icon <?= ($i % 2 === 0) ? 'icon-up' : 'icon-down'; ?>">
                                        </span>
                                        <span>4</span>
                                    </div>

                                </div>
                            <?php } ?>
                        </div>
                    </div>

                    <div id="panel-games" role="tabpanel" aria-labelledby="tab-games" hidden>
                        <div class="p-4 bg-white border border-gray-200 rounded-md shadow">
                            <h3 class="text-lg font-semibold">Games</h3>
                            <?php for ($i = 0; $i < 10; $i++) { ?>
                                <div class="mb-5 p-2 lg:p-10 border border-gray-200 rounded-xl bg-gray-50">
                                    <div class="flex flex-wrap items-center justify-between">

                                        <a href="#"
                                           class="py-2 w-1/3 flex flex-col items-center hover:!bg-gray-200 rounded-xl">
                                            <figure class="w-20 lg:w-32 h-20 lg:h-32 overflow-hidden rounded-full border border-gray-200">
                                                <img src="<?= AS_URl_assets . '/p1.jpeg' ?>" loading="lazy"
                                                     class="w-full h-full object-cover"
                                                     alt=""
                                                />
                                            </figure>
                                            <span class="text-lg font-bold">علی راستی</span>
                                        </a>

                                        <div class="w-1/3 flex flex-col items-center">
                                            <div>13:30</div>
                                            <div class="text-gray-500">دوشنبه ۱۴ شهریور</div>
                                            <div>مسابقه ۱۰</div>
                                            <div class="mt-12 py-3 border border-gray-300 bg-gray-100 rounded-lg">
                                                <div class="flex flex-wrap items-center divide-x divide-gray-300 font-bold">
                                                    <div class="w-12 text-xl text-center">3</div>
                                                    <div class="w-12 text-xl text-center">10</div>
                                                </div>
                                            </div>
                                            <div>
                                                <button class="!mt-5 !bg-red-500 !text-white !font-bold !rounded-lg"
                                                        type="button">
                                                    جزییات مسابقه
                                                </button>
                                            </div>
                                        </div>

                                        <a href="#"
                                           class="py-2 w-1/3 flex flex-col items-center hover:!bg-gray-200 rounded-xl">
                                            <figure class="w-20 lg:w-32 h-20 lg:h-32 overflow-hidden rounded-full border border-gray-200">
                                                <img src="<?= AS_URl_assets . '/p2.jpeg' ?>" loading="lazy"
                                                     class="w-full h-full object-cover"
                                                     alt=""
                                                />
                                            </figure>
                                            <span class="text-lg font-bold">علی راستی</span>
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
