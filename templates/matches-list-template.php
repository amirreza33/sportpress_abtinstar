<?php
/*
Template Name: Matches List
Template Post Type: page
*/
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

</head>
<body>

<div class="mx-auto max-w-6xl">
    <main class="py-20">

        <h1 class="!mb-20 text-center text-4xl !font-bold">لیست مسابقات</h1>

        <div class="lg:px-48 flex flex-col gap-y-5">

            <?php for ($i = 0; $i < 10; $i++) { ?>
                <div class="p-2 lg:p-10 border border-gray-200 rounded-xl bg-gray-50">
                    <div class="flex flex-wrap items-center justify-between">

                        <div class="w-1/3 flex flex-col items-center">
                            <figure class="w-20 lg:w-32 h-20 lg:h-32 overflow-hidden rounded-full border border-gray-200">
                                <img src="<?= AS_URl_assets . '/p1.jpeg' ?>" loading="lazy"
                                     class="w-full h-full object-cover"
                                     alt=""
                                />
                            </figure>
                            <span class="text-lg font-bold">علی راستی</span>
                        </div>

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

                        <div class="w-1/3 flex flex-col items-center">
                            <figure class="w-20 lg:w-32 h-20 lg:h-32 overflow-hidden rounded-full border border-gray-200">
                                <img src="<?= AS_URl_assets . '/p2.jpeg' ?>" loading="lazy"
                                     class="w-full h-full object-cover"
                                     alt=""
                                />
                            </figure>
                            <span class="text-lg font-bold">علی راستی</span>
                        </div>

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

    </main>
</div>

<?php wp_footer(); ?>
</body>
</html>