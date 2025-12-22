<?php
/*
Template Name: Player Single
Template Post Type: page
*/
$controller = new \App\controller\playersListController();
$data = $controller->index();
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

        <h1 class="!mb-20 text-center text-4xl !font-bold">لیست بازیکنان</h1>

        <!-- search input -->
<!--        <div class="text-center mb-10">-->
<!--            <input id="playerSearch"-->
<!--                   type="text"-->
<!--                   placeholder="جستجوی بازیکن..."-->
<!--                   value="--><?php //echo esc_attr($data['search']); ?><!--"-->
<!--                   class="border !border-gray-200 px-4 py-2 !rounded-lg !w-1/3" />-->
<!--        </div>-->
        <div class="text-center mb-16 flex justify-center">
            <div class="relative w-full max-w-md group">
                <div class="absolute -inset-0.5 bg-[#CA0000] rounded-[11px] opacity-20 group-focus-within:opacity-50 blur transition duration-300"></div>

                <div class="relative">
                    <input id="playerSearch"
                           type="text"
                           placeholder="نام بازیکن را جستجو کنید..."
                           value="<?php echo esc_attr($data['search']); ?>"
                           class="w-full bg-[#0f111a] text-white px-5 py-4
                          !border-[#CA0000]/50 !border-[1px] rounded-[10px]
                          outline-none transition-all duration-500
                          focus:!border-[#CA0000] focus:ring-0
                          placeholder:text-gray-500 placeholder:italic
                          tracking-wide" />

                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-[#CA0000] group-focus-within:scale-110 transition-transform duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 drop-shadow-[0_0_5px_rgba(202,0,0,0.8)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>

                    <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-[2px] bg-[#CA0000] transition-all duration-500 group-focus-within:w-1/2 rounded-full"></div>
                </div>
            </div>
        </div>
<!--        <div class="text-center mb-16 flex justify-center">-->
<!--            <div class="relative w-full max-w-md">-->
<!--                <input id="playerSearch"-->
<!--                       type="text"-->
<!--                       placeholder="جستجوی بازیکن..."-->
<!--                       value="--><?php //echo esc_attr($data['search']); ?><!--"-->
<!--                       class="w-full bg-gray-900/50 text-white px-5 py-3-->
<!--                      !border-[#CA0000] !border-[1px] rounded-[10px]-->
<!--                      outline-none transition-all duration-300-->
<!--                      focus:shadow-[0_0_15px_rgba(202,0,0,0.3)]-->
<!--                      placeholder:text-gray-500 " />-->
<!---->
<!--                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-[#CA0000]">-->
<!--                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">-->
<!--                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />-->
<!--                    </svg>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->

        <!-- players list -->
        <div class="lg:px-20 flex flex-wrap !mt-20">
            <?php foreach ($data['players'] as $player) { ?>
                <div class="p-3 w-full sm:w-1/4 player-item !mb-10" >
                    <a href="<?= $player['url'] ?>" class="group flex flex-col items-center gap-4 transition-transform duration-300 hover:scale-105">
                        <div class="!border-[#CA0000] rounded-[10px] !border-[1px] relative flex h-24 w-48 items-center justify-center rounded-xl border border-red-600 bg-gray-900/50 md:h-32 md:w-52">
                            <img
                                    src="<?= $player['avatar'] ?? AS_URl_assets . '/avatar.jpg' ?>"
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

    </main>
</div>

<script>
    const searchInput = document.getElementById("playerSearch");
    const players = document.querySelectorAll(".player-item");

    searchInput.addEventListener("keyup", () => {
        const query = searchInput.value.toLowerCase().trim();

        players.forEach(player => {
            const name = player.querySelector(".player-name").textContent.toLowerCase();
            if (name.includes(query)) {
                player.style.display = "";
            } else {
                player.style.display = "none";
            }
        });
    });
</script>
<?php wp_footer(); ?>
</body>
</html>
