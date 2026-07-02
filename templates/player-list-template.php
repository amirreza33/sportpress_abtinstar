<?php
/*
Template Name: Player Single
Template Post Type: page
*/

use AsInc\Helper;

$controller = new \App\controller\playersListController();
$data = $controller->index();
$pagination = $data['pagination'];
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
</head>
<body class="!bg-black">

<div class="mx-auto max-w-6xl">
    <main class="py-20">

        <h1 class="!mb-20 text-center text-4xl !font-bold !text-white">لیست بازیکنان</h1>

        <div class="text-center mb-16 flex justify-center">

            <div class="relative w-full max-w-md group">
                <div class="absolute -inset-0.5 bg-[#CA0000] rounded-[11px] opacity-20 group-focus-within:opacity-50 blur transition duration-300"></div>

                <div x-data="{
                        search: '<?php echo esc_js($data['search']); ?>',
                        submitSearch() {
                            const url = new URL(window.location.href);
                            url.searchParams.set('search', this.search.trim());
                            url.searchParams.set('page_num', 1);
                            window.location.href = url.href;
                        }
                    }" class="text-center mb-16 flex justify-center">

                    <div class="relative w-full max-w-md group">
                        <div class="relative">
                            <input
                                    type="text"
                                    placeholder="نام بازیکن را جستجو کنید..."
                                    x-model="search"
                                    @keydown.enter="submitSearch()"
                                    class="w-full bg-[#0f111a] text-white px-5 py-4 !border-[#CA0000]/50 !border-[1px] rounded-[10px] outline-none transition-all duration-500 focus:!border-[#CA0000] focus:ring-0 placeholder:text-gray-500"
                            />

                            <div
                                    @click="submitSearch()"
                                    class="absolute left-4 top-1/2 -translate-y-1/2 text-[#CA0000] cursor-pointer hover:scale-110 transition-transform duration-300"
                                    title="جستجو"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 drop-shadow-[0_0_5px_rgba(202,0,0,0.8)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- players list -->
        <div class="lg:px-20 flex flex-wrap !mt-20">
            <?php foreach ($data['players'] as $player) { ?>
                <div class="p-3 w-full sm:w-1/4 player-item !mb-10" >
                    <a href="<?= $player['url'] ?>" class="group flex flex-col items-center gap-4 transition-transform duration-300 hover:scale-105">
                        <div class="!border-[#CA0000] rounded-[10px] !border-[1px] relative flex h-24 w-48 items-center justify-center rounded-xl border border-red-600 bg-gray-900/50 md:h-32 md:w-52">
                            <img
                                    src="<?= $player['avatar'] ??  Helper::getAvatar('default_avatar_attachment_id') ?>"
                                    alt="<?= esc_attr($player['name']); ?>"
                                    class="absolute bottom-0 h-[110%] w-full object-contain drop-shadow-lg"
                            >
                        </div>
                        <div class="flex flex-col items-center gap-2">
                            <h3 class="text-xl font-black text-white drop-shadow-md group-hover:text-red-500 transition-colors">
                                <?= esc_html($player['name']); ?>
                            </h3>

                            <div class="flex items-center gap-2 bg-white/10 px-3 py-1 rounded-full border border-white/20 backdrop-blur-sm">
                                <span class="text-xs text-gray-400 font-medium">امتیاز:</span>
                                <span class="text-base font-bold text-red-500 tracking-wider">
                                    <?= esc_html($player['ranking']); ?>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php } ?>
        </div>

        <div class="flex justify-center items-center">
            <div id="pagination" class="!mt-6">
                <?php if ($pagination['total_pages'] > 1): ?>
                    <div  class=" flex justify-center items-center space-x-2 flex-wrap gap-2">
                        <?php
                        // دریافت کلمه جستجو شده برای حفظ در لینک‌ها
                        $current_search = $data['search'] ?? '';
                        ?>
                        <!-- دکمه قبلی -->
                        <?php if ($pagination['current_page'] > 1): ?>
                            <a href="<?= add_query_arg('page_num', $pagination['current_page'] - 1) ?>"
                               class="cursor-pointer !text-white w-[80px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-[#CA0000] hover:bg-[#CA0000]">
                                قبلی
                            </a>
                        <?php else: ?>
                            <span class="cursor-not-allowed !text-white w-[80px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-gray-700 bg-gray-800">
                    قبلی
                </span>
                        <?php endif; ?>

                        <!-- شماره صفحات -->
                        <?php
                        $total = $pagination['total_pages'];
                        $current = $pagination['current_page'];
                        $range = 2; // تعداد صفحات قبل و بعد از صفحه فعلی
                        $pages = [];

                        for ($i = 1; $i <= $total; $i++) {
                            if ($i == 1 || $i == $total || ($i >= $current - $range && $i <= $current + $range)) {
                                $pages[] = $i;
                            }
                        }

                        $last = 0;
                        foreach ($pages as $i):
                            if ($last && $i - $last > 1) {
                                echo '<span class="cursor-default !text-white w-[40px] flex justify-center items-center h-[35px]">…</span>';
                            }
                            $last = $i;
                            if ($i == $current): ?>
                                <span class="cursor-pointer !text-white w-[40px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-[#CA0000] bg-[#CA0000] font-bold"><?= $i ?></span>
                            <?php else: ?>

                                <a type="submit" href="<?= add_query_arg('page_num', $i) ?>"
                                   class="page-number page-btn cursor-pointer !text-white w-[40px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-[#CA0000] hover:bg-[#CA0000]" data-page="<?= $i ?>">
                                    <?= $i ?>
                                </a>

                            <?php endif;
                        endforeach;
                        ?>

                        <!-- دکمه بعدی -->
                        <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                            <a href="<?= add_query_arg('page_num', $pagination['current_page'] + 1) ?>"
                               class="cursor-pointer !text-white w-[80px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-[#CA0000] hover:bg-[#CA0000]">
                                بعدی
                            </a>
                        <?php else: ?>
                            <span class="cursor-not-allowed !text-white w-[80px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-gray-700 bg-gray-800">
                    بعدی
                </span>
                        <?php endif; ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>

    </main>
</div>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<?php wp_footer(); ?>
</body>
</html>
