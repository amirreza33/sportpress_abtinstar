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
<body>

<div class="mx-auto max-w-6xl">
    <main class="py-20">

        <h1 class="!mb-20 text-center text-4xl !font-bold">لیست بازیکنان</h1>

        <!-- search input -->
        <div class="text-center mb-10">
            <input id="playerSearch"
                   type="text"
                   placeholder="جستجوی بازیکن..."
                   value="<?php echo esc_attr($data['search']); ?>"
                   class="border !border-gray-200 px-4 py-2 !rounded-lg !w-1/3" />
        </div>

        <!-- players list -->
        <div class="lg:px-20 flex flex-wrap">
            <?php foreach ($data['players'] as $player) { ?>
                <div class="p-3 w-full sm:w-1/3 player-item">
                    <a href="<?php echo esc_url($player['url']); ?>" class="p-5 w-full inline-block border border-gray-200 rounded-xl bg-gray-50">
                        <div class="flex flex-wrap items-center gap-x-3">
                            <figure class="!mb-0 w-16 h-16 overflow-hidden rounded-full border border-gray-200">
                                <img src="<?php echo esc_url($player['avatar']); ?>"
                                     class="w-full h-full object-cover" loading="lazy"
                                     alt="<?php echo esc_attr($player['name']); ?>"
                                />
                            </figure>
                            <div class="">
                                <div class="player-name text-lg font-bold"><?php echo esc_html($player['name']); ?></div>
                                <span class="text-gray-500">امتیاز بازیکن : <?php echo esc_html($player['ranking']); ?></span>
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
