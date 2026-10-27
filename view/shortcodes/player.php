<?php
// فایل: player_single.php

$controller = new \App\controller\playerSingleController();
$data = $controller->index();
$player_id = intval($_GET['player_id'] ?? 0);

if (!$data) {
    echo '<p>داده‌های بازیکن یافت نشد.</p>';
    return;
}

$player_info = $data['player_info'];
$is_team     = !empty($data['is_team']);
$games_count = $data['games_count'] ?? 0;

if (!$is_team && isset($player_info['age']) && $player_info['age'] != 'نامشخص') {
    $player_info['age'] = $player_info['age'] . ' سال';
}
$total_score  = $data['total_score'];
$player_games = $data['player_games'];

// 🆕 داده‌های صفحه‌بندی
$games_total       = $data['games_total']       ?? count($player_games);
$games_per_page    = $data['games_per_page']    ?? 20;
$games_page        = $data['games_page']        ?? 1;
$games_total_pages = $data['games_total_pages'] ?? 0;
?>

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

<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . 'assets/css/shortcodes/home.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . 'assets/css/shortcodes/general.css' ?>">
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<script defer src="<?= AS_DIR_VIEW_URL ?>assets/js/alpine.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css" />

<section class="">
    <!-- ============ هدر پروفایل ============ -->
    <div class="h-[1550px] top-15 xl:top-0 sm:h-[1550px] md:h-[1000px] lg:h-[900px] !border-[#ca0000] relative !border-1 !rounded-[30px] !w-[97%] mx-auto flex flex-col items-center justify-center">
        <div class="absolute z-2 -top-17 xl:-top-6 -right-6 w-[100px] h-[103px] md:w-[180px] md:h-[180px] bg-black rounded-full md:flex hidden items-center justify-center overflow-hidden">
            <img class="!w-[80%] !h-[80%]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/player1.jpg" alt="">
        </div>
        <div class="relative !mt-[-60px] xl:!mt-[0px] !rounded-t-[30px] w-[100%] h-[50%] !overflow-hidden z-1">
            <div class="flex justify-end items-center h-[100%] z-2 top-0 -left-0 opacity-[20%]">
                <img class="h-[200%] sm:h-[400%] !ml-[-100px] sm:!ml-[-200px] !mt-[100px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/player.png" alt="">
            </div>
            <div class="absolute top-[120px] md:top-[134px] h-[180px] w-[180px] md:h-[201px] md:w-[201px] left-1/2 -translate-x-1/2 flex flex-col items-center justify-center">
                <div class="h-[100%] flex items-center justify-center w-[100%] !border-3 !border-black !rounded-full relative">
                    <a href="<?php echo esc_url($player_info['instagram'] ?: '#'); ?>" class="absolute z-3 top-2/3 -translate-y-1/2 right-[-34px] flex justify-center items-center !border-3 !bg-white !h-[79px] !w-[79px] !border-black !rounded-full">
                        <img class="h-[80%] w-[80%]" src="<?php echo AS_DIR_VIEW_URL ?>assets/images/insta.png" alt="">
                    </a>
                </div>
                <div class="absolute !h-[143%] !w-[98%] -top-20 md:-top-22 rounded-full overflow-hidden">
                    <img class="bottom-0 h-[100%] min-h-[90%] object-cover" src="<?php echo esc_url($player_info['avatar']); ?>" alt="<?php echo esc_attr($player_info['name']); ?>">
                </div>
            </div>
            <div class="w-[100%] left-1/2 -translate-x-1/2 flex flex-col items-center justify-center absolute top-[320px] md:top-[350px] mx-auto [text-shadow:6px_9px_4px_#000000CC!important] !text-white !text-[25px] md:!text-[25px] lg:!text-[34px] !text-center">
                <?php echo esc_html($player_info['name']); ?>
            </div>
        </div>

        <!-- ============ کارت‌های آماری ============ -->
        <div class="bg-[#180404] !my-4 lg:!my-auto xl:bottom-10 rounded-[20px] !border-[#CA0000] !border-1 w-[90%] mx-auto">
            <div class="py-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-4 px-4 items-center justify-items-center">

                <!-- کارت اول: تیم → تاریخ تاسیس / بازیکن → سن -->
                <?php if ($is_team): ?>
                    <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                        <div class="flex items-center justify-center gap-2 w-[100%]">
                            <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/icon-age.png" alt="">
                            <div class="!text-[#CA0000] text-bold text-[25px] md:text-[20px] lg:text-[28px]">تاریخ تاسیس</div>
                        </div>
                        <div class="!text-white text-bold text-[17px] md:text-[12px] lg:text-[20px] flex justify-center items-center"><?= esc_html($player_info['founded_date'] ?? 'نامشخص') ?></div>
                    </div>
                <?php else: ?>
                    <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                        <div class="flex items-center justify-center gap-2 w-[100%]">
                            <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/icon-age.png" alt="">
                            <div class="!text-[#CA0000] text-bold text-[25px] md:text-[20px] lg:text-[28px]">سن</div>
                        </div>
                        <div class="!text-white text-bold text-[17px] md:text-[12px] lg:text-[20px] flex justify-center items-center"><?= esc_html($player_info['age'] ?? 'نامشخص') ?></div>
                    </div>
                <?php endif; ?>

                <!-- استان -->
                <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%]">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/location.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[25px] md:text-[20px] lg:text-[28px]">استان</div>
                    </div>
                    <div class="!text-white text-bold text-[17px] md:text-[12px] lg:text-[20px] flex justify-center items-center"><?= esc_html($player_info['province'] ?? 'نامشخص') ?></div>
                </div>

                <!-- تعداد بازی -->
                <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%]">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/winner.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[25px] md:text-[20px] lg:text-[28px]">تعداد بازی</div>
                    </div>
                    <div class="!text-white text-bold text-[17px] md:text-[12px] lg:text-[20px] flex justify-center items-center"><?= (int) $games_count ?></div>
                </div>

                <!-- جمع امتیازات -->
                <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%]">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/score.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[25px] md:text-[20px] lg:text-[28px]">جمع امتیازات</div>
                    </div>
                    <div class="!text-white text-bold text-[17px] md:text-[12px] lg:text-[20px] flex justify-center items-center"><?= (int) $total_score ?></div>
                </div>

                <!-- رنکینگ -->
                <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%]">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/ranking-icon.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[25px] md:text-[20px] lg:text-[28px]">رنکینگ</div>
                    </div>
                    <div class="!text-white text-bold text-[17px] md:text-[12px] lg:text-[20px] flex justify-center items-center"><?= esc_html((string) ($player_info['ranking'] ?? 'نامشخص')) ?></div>
                </div>

                <!-- هیئت -->
                <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%]">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/board.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[25px] md:text-[20px] lg:text-[28px]">هیئت</div>
                    </div>
                    <div class="!text-white text-bold text-[17px] md:text-[12px] lg:text-[20px] flex justify-center items-center"><?= esc_html($player_info['board_name'] ?? 'نامشخص') ?></div>
                </div>

                <!-- تعداد قهرمانی -->
                <div class="bg-[#231212] !rounded-[20px] justify-center !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%]">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/trophy.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[25px] md:text-[20px] lg:text-[28px]">تعداد قهرمانی</div>
                    </div>
                    <div class="!text-white text-bold text-[17px] md:text-[12px] lg:text-[20px] flex justify-center items-center"><?= (int) ($player_info['win_count'] ?? 0) ?></div>
                </div>

                <!-- رتبه -->
                <div class="bg-[#231212] !rounded-[20px] justify-center !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%]">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/prize.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[28px]">رتبه</div>
                    </div>
                    <div class="!text-white text-bold text-[17px] md:text-[12px] lg:text-[20px] flex justify-center items-center"><?= esc_html((string) ($player_info['ranking'] ?? 'نامشخص')) ?></div>
                </div>

            </div>
        </div>
    </div>

    <!-- ============ تب‌های بیو/ویدیو/گالری ============ -->
    <div class="w-[97%] mx-auto relative z-[2] !mt-30 xl:!mt-15" style="min-height: 230px" x-data="{ showTab: 'bio' }">
        <div class="flex items-center justify-start gap-3 z-[30]">
            <div class="!border-[#ca0000] !border-1 rounded-[67px] !text-white !w-[101px] !h-[35px] flex items-center justify-center cursor-pointer"
                 :class="showTab === 'bio' ? 'bg-[#ca0000] text-white' : 'bg-black'"
                 @click="showTab = 'bio'">بیو</div>
            <div class="!border-[#ca0000] !border-1 rounded-[67px] !text-white !w-[101px] !h-[35px] flex items-center justify-center cursor-pointer"
                 :class="showTab === 'videos' ? 'bg-[#ca0000] text-white' : 'bg-black'"
                 @click="showTab = 'videos'">ویدیو ها</div>
            <div class="!border-[#ca0000] !border-1 rounded-[67px] !text-white !px-4 !h-[35px] flex items-center justify-center cursor-pointer"
                 :class="showTab === 'images' ? 'bg-[#ca0000] text-white' : 'bg-black'"
                 @click="showTab = 'images'">گالری</div>
        </div>

        <div class="relative !text-white mx-auto sm:!mx-1 !text-[16px] md:!text-[24px] !font-bold !indent-0 !my-10 text-justify leading-relaxed w-[95%]"
             x-show="showTab === 'bio'"><?= $player_info['description'] ?></div>

        <style>
            .iframe-wrapper iframe,
            .iframe-wrapper embed,
            .iframe-wrapper object,
            .iframe-wrapper video {
                position: absolute;
                left: 0;
                width: 100% !important;
                height: 100% !important;
                border: 0;
            }
            .video-container-upload video { top: 0 !important; }
            .video-container { transition: all 0.3s ease; border: 1px solid #eee; }
            .video-container:hover { transform: scale(1.02); z-index: 10; }
        </style>

        <div class="mt-3 mb-3 relative" x-show="showTab === 'videos'">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 gap-17">
                <?php if (!empty($player_info['player_videos'])){
                    foreach ($player_info['player_videos'] as $video){ ?>
                        <div class="video-container !my-10 shadow-lg rounded-xl overflow-hidden bg-black aspect-video relative">
                            <div class="iframe-wrapper"><?= htmlspecialchars_decode($video); ?></div>
                        </div>
                    <?php }
                } ?>
                <?php if (!empty($player_info['direct_video_upload'])){
                    $upload_dir_url = content_url('/uploads/sportpress/');
                    foreach ($player_info['direct_video_upload'] as $video){
                        $video_url = $upload_dir_url . $video; ?>
                        <div class="video-container video-container-upload shadow-lg rounded-xl overflow-hidden bg-black aspect-video relative">
                            <div class="iframe-wrapper">
                                <video controls class="h-[100%]" style="border-radius: 8px; background: #000;">
                                    <source src="<?php echo esc_url($video_url); ?>" type="video/mp4">
                                    مرورگر شما از پخش ویدیو پشتیبانی نمی‌کند.
                                </video>
                            </div>
                        </div>
                    <?php }
                } ?>
            </div>
        </div>

        <div class="relative !my-6" x-show="showTab === 'images'">
            <?php
            $image_files    = get_user_meta($player_id, 'direct_image_upload', true);
            $upload_dir_url = content_url('/uploads/sportpress/');
            $images_url     = (array) get_user_meta($player_id, 'player_images_url', true);

            $all_images = [];
            $clean = [];
            foreach ($images_url as $key => $value) {
                if ($value !== '') $clean[$key] = $value;
            }
            $images_url = $clean;
            if (!empty($images_url)) {
                foreach ($images_url as $url) $all_images[] = esc_url($url);
            }
            if (!empty($image_files) && is_array($image_files)) {
                foreach ($image_files as $filename) $all_images[] = esc_url($upload_dir_url . $filename);
            }

            if (!empty($all_images)) : ?>
                <div class="player-gallery-wrap relative">
                    <div class="swiper swiperImages !pb-10">
                        <div class="swiper-wrapper">
                            <?php foreach ($all_images as $index => $image_url) : ?>
                                <div class="player-image-item swiper-slide group relative h-[220px] w-[260px] overflow-hidden rounded-2xl border border-white/10 bg-[var(--surface-btn)] shadow-lg shadow-black/20 transition-transform duration-300">
                                    <img src="<?php echo $image_url; ?>" loading="lazy" alt="Player image <?php echo $index + 1; ?>"
                                         class="h-full w-full object-cover cursor-pointer transition-transform duration-500 ease-out group-hover:scale-110"
                                         onclick="openImageModal(<?php echo (int) $index; ?>)">
                                    <span class="absolute bottom-2 left-2 rounded-full bg-black/60 px-2 py-0.5 text-xs font-medium text-white">
                                        <?php echo $index + 1; ?> / <?php echo count($all_images); ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="swiper-pagination !bottom-0"></div>
                        <div class="swiper-button-next !text-[#CA0000] after:!text-lg !h-10 !w-10 rounded-full bg-[var(--surface-btn)] shadow-md"></div>
                        <div class="swiper-button-prev !text-[#CA0000] after:!text-lg !h-10 !w-10 rounded-full bg-[var(--surface-btn)] shadow-md"></div>
                    </div>
                </div>

                <!-- LIGHTBOX MODAL -->
                <div id="imageModal" class="fixed inset-0 z-[999] hidden items-center justify-center bg-black/90 p-4 backdrop-blur-sm">
                    <button type="button" class="absolute top-4 right-4 !bg-black/80 !text-white !w-4 !h-4 !rounded-full text-3xl" onclick="closeImageModal()" aria-label="Close">&times;</button>
                    <div id="modalCounter" class="absolute top-6 left-1/2 -translate-x-1/2 !rounded-full bg-white/10 px-4 py-1 text-sm !text-white"></div>
                    <button type="button" onclick="changeModalImage(-1)" class="z-100 absolute left-3 md:left-8 flex !h-12 !w-12 items-center justify-center !rounded-full !bg-white/10 !text-white text-xl transition hover:bg-[#CA0000]" aria-label="Previous">&#10095;</button>
                    <div class="relative flex items-center justify-center max-h-[85vh] max-w-[90vw]">
                        <img id="modalImage" src="" alt="Preview" class="max-h-[85vh] max-w-[90vw] rounded-xl shadow-2xl transition-opacity duration-200 opacity-0">
                    </div>
                    <button type="button" onclick="changeModalImage(1)" class="absolute right-3 md:right-8 flex h-12 w-12 items-center justify-center !rounded-full !bg-white/10 !text-white text-xl transition hover:!bg-[#CA0000]" aria-label="Next">&#10094;</button>
                </div>

                <style>
                    .swiperImages .swiper-pagination-bullet { background: #fff; opacity: .4; width: 8px; height: 8px; transition: all .25s ease; }
                    .swiperImages .swiper-pagination-bullet-active { opacity: 1; background: #CA0000; width: 22px; border-radius: 6px; }
                    #imageModal.flex { display: flex; }
                    #imageModal img.modal-show { opacity: 1 !important; }
                </style>
            <?php endif; ?>
        </div>
    </div>

    <!-- ============ تاریخچه مسابقات (با صفحه‌بندی AJAX) ============ -->
    <!-- ============ تاریخچه مسابقات (با صفحه‌بندی AJAX) ============ -->
    <div class="w-[97%] mx-auto mt-2">
        <div class="rounded-[20px] !border-[#CA0000] !border-1">
            <div class="flex justify-start items-center">
                <img class="w-[90px] h-[90px] md:w-[117px] md:h-[117px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/trophy-1.png" alt="">
                <h2 class="!text-white !font-semibold !text-[18px] lg:!text-[20px]">تاریخچه مسابقات</h2>
            </div>

            <div class="w-full overflow-x-auto md:mt-0">
                <table class="!mb-6 w-[100%] min-w-[886px] border-collapse !border-0 [&_td]:!border-0 [&_th]:!border-0 [&_tr]:!border-x-0" id="player-games-table">
                    <thead>
                    <tr class="!bg-[#5F5F5F] !border-[#CA0000] !border-1">
                        <th class="!text-white !text-[12px] sm:!text-[13px] md:!text-[15px] lg:!text-[18px] !py-8 !font-bold">تاریخ</th>
                        <th class="!text-white !text-[12px] sm:!text-[13px] md:!text-[15px] lg:!text-[18px] !font-bold">رویداد</th>
                        <th class="!text-white !text-[12px] sm:!text-[13px] md:!text-[15px] lg:!text-[18px] !font-bold">حریف</th>
                        <th class="!text-white !text-[12px] sm:!text-[13px] md:!text-[15px] lg:!text-[18px] !font-bold">نوع بازی</th>
                        <th class="!text-white !text-[12px] sm:!text-[13px] md:!text-[15px] lg:!text-[18px] !font-bold">نتیجه</th>
                        <th class="!text-white !text-[12px] sm:!text-[13px] md:!text-[15px] lg:!text-[18px] !font-bold">وضعیت</th>
                    </tr>
                    </thead>
                    <tbody id="player-games-body">
                    <?php if (!empty($player_games)): ?>
                        <?php foreach ($player_games as $game): ?>
                            <?php
                            $color = match ($game['result']) {
                                'برد'   => '[#26D266]',
                                'باخت'  => '[#CA0000]',
                                default => '[#00BCD4]',
                            };
                            ?>
                            <tr class="!border-[#CA0000] !border-1">
                                <th class="!text-white !text-[12px] md:!text-[13px] lg:!text-[15px] xl:!text-[17px] !py-8 !font-bold"><?= esc_html($game['time']) ?></th>
                                <th class="!text-white !text-[12px] md:!text-[15px] !font-bold"><?= esc_html($game['match_name']) ?></th>
                                <th class="!text-white !text-[12px] md:!text-[13px] lg:!text-[15px] xl:!text-[17px] !font-bold"><?= esc_html($game['rival'] ?? '') ?></th>
                                <th class="!text-white !text-[12px] md:!text-[13px] lg:!text-[15px] xl:!text-[17px] !font-bold"><?= esc_html($game['competition_type']) ?></th>
                                <th class="!text-<?= $color ?> !text-[12px] md:!text-[13px] lg:!text-[15px] xl:!text-[17px] !font-bold"><?= $game['final_scores'] ? (int) $game['final_scores']['player1_wins'] : 0 ?>-<?= $game['final_scores'] ? (int) $game['final_scores']['player2_wins'] : 0 ?></th>
                                <th class="!text-white !text-[12px] md:!text-[15px] !font-bold"><div class="!bg-<?= $color ?> md:!w-[90px] md:!h-[46px] !w-[60px] !h-[35px] rounded-[44px] flex justify-center items-center mx-auto"><?= esc_html($game['result']) ?></div></th>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="!text-white !text-center !py-10">بازی‌ای برای نمایش وجود ندارد.</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- صفحه‌بندی -->
            <div id="player-games-pagination" class="px-4 pb-6">
                <?php $controller->render_pagination_html($games_page, $games_total_pages); ?>
            </div>
        </div>
    </div>
</section>

<style>
    .swiperImages { overflow: hidden; }
    .swiperImages .swiper-slide { width: auto !important; flex-shrink: 0; }
    .swiperImages .swiper-slide img { width: 100%; height: 200px; object-fit: cover; display: block; }
</style>

<script src="<?= AS_URl_assets . '/js/jquery.min.js' ?>"></script>
<script src="<?= AS_URl_assets . '/js/swiper-bundle.min.js' ?>"></script>

<!-- گالری (با محافظت از null) -->
<script>
    (function () {
        const galleryImages = <?php echo wp_json_encode($all_images ?? []); ?>;
        let currentIndex = 0;

        if (!galleryImages || galleryImages.length === 0) return;

        const modalEl = document.getElementById('imageModal');
        const modalImage = document.getElementById('modalImage');
        const counter = document.getElementById('modalCounter');

        if (!modalEl || !modalImage || !counter) return;

        function renderModalImage() {
            modalImage.classList.remove('modal-show');
            setTimeout(() => {
                modalImage.src = galleryImages[currentIndex];
                modalImage.onload = () => modalImage.classList.add('modal-show');
            }, 100);
            counter.textContent = (currentIndex + 1) + ' / ' + galleryImages.length;
        }

        window.openImageModal = function (index) {
            currentIndex = index;
            renderModalImage();
            modalEl.classList.remove('hidden');
            modalEl.classList.add('flex');
            document.body.style.overflowY = 'hidden';
        };

        window.closeImageModal = function () {
            modalEl.classList.add('hidden');
            modalEl.classList.remove('flex');
            modalImage.classList.remove('modal-show');
            modalImage.src = '';
            document.body.style.overflowY = 'auto';
        };

        window.changeModalImage = function (direction) {
            currentIndex = (currentIndex + direction + galleryImages.length) % galleryImages.length;
            renderModalImage();
        };

        modalEl.addEventListener('click', function (e) {
            if (e.target.id === 'imageModal') closeImageModal();
        });

        document.addEventListener('keydown', function (e) {
            if (modalEl.classList.contains('hidden')) return;
            if (e.key === 'Escape') closeImageModal();
            if (e.key === 'ArrowLeft') changeModalImage(-1);
            if (e.key === 'ArrowRight') changeModalImage(1);
        });
    })();
</script>

<!-- Swiper init -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Swiper === 'undefined') return;
        if (document.querySelector('.swiperImages')) {
            new Swiper('.swiperImages', {
                slidesPerView: 'auto',
                spaceBetween: 16,
                centeredSlides: false,
                grabCursor: true,
                pagination: {
                    el: '.swiperImages .swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiperImages .swiper-button-next',
                    prevEl: '.swiperImages .swiper-button-prev',
                },
                breakpoints: {
                    0:   { spaceBetween: 10 },
                    768: { spaceBetween: 16 },
                },
            });
        }
    });
</script>



<!-- 🆕 AJAX صفحه‌بندی تاریخچه -->
<script>
    (function(){
        const playerId  = <?= (int) $player_id ?>;
        const ajaxUrl   = '<?= admin_url('admin-ajax.php') ?>';
        const tableBody = document.getElementById('player-games-body');
        const paginationWrap = document.getElementById('player-games-pagination');

        if (!tableBody || !paginationWrap) return;

        function loadPage(page) {
            paginationWrap.style.opacity = '0.5';
            paginationWrap.style.pointerEvents = 'none';

            const url = ajaxUrl + '?action=get_player_games_page&player_id=' + playerId + '&page=' + page;

            fetch(url)
                .then(r => r.json())
                .then(res => {
                    if (!res.success) { console.error(res); return; }
                    tableBody.innerHTML = res.data.rows_html;
                    paginationWrap.innerHTML = res.data.pagination_html;
                    document.getElementById('player-games-table').scrollIntoView({ behavior: 'smooth', block: 'start' });
                })
                .catch(err => console.error(err))
                .finally(() => {
                    paginationWrap.style.opacity = '1';
                    paginationWrap.style.pointerEvents = 'auto';
                });
        }

        paginationWrap.addEventListener('click', function(e) {
            const btn = e.target.closest('.games-page-btn');
            if (!btn) return;
            const page = parseInt(btn.dataset.page, 10);
            if (!page) return;
            loadPage(page);
        });
    })();
</script>