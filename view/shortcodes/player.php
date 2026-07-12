<?php

// فرض: کنترلر را include کنی یا autoload
$controller = new \App\controller\playerSingleController();
$data = $controller->index(); // آرایه داده‌ها
$player_id = intval($_GET['player_id'] ?? 0);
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


<!-- live update script for games tab -->
<script>

    // اسکریپت لایو آپدیت (برای بازی‌های بازیکن)
    document.addEventListener('DOMContentLoaded', function() {
        const playerId = <?php echo intval($_GET['player_id'] ?? 0); ?>;  // پاس دادن player_id از PHP به JS
        const ajaxUrl = '<?php echo admin_url('admin-ajax.php'); ?>';  // URL Ajax WordPress


        function fetchAndUpdateGames() {
            const url = ajaxUrl + '?action=get_player_games&player_id=' + playerId;

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    console.log(data);
                    const gamesContainer = document.getElementById('games-container');
                    if (gamesContainer && data) {
                        let html = ''; // متغیر برای کل محتوا

                        // ۱. ابتدا هدر جدول را اضافه می‌کنیم (فقط یک بار)
                        html += `
                        <tr class="!bg-[#5F5F5F] !border-[#CA0000] !border-1">
                            <th class="!text-white !text-[12px] sm:!text-[13px] md:!text-[15px] lg:!text-[18px] !py-8 !font-bold">تاریخ</th>
                            <th class="!text-white !text-[12px] sm:!text-[13px] md:!text-[15px] lg:!text-[18px] !font-bold">رویداد</th>
                            <th class="!text-white !text-[12px] sm:!text-[13px] md:!text-[15px] lg:!text-[18px] !font-bold">حریف</th>
                            <th class="!text-white !text-[12px] sm:!text-[13px] md:!text-[15px] lg:!text-[18px] !font-bold">نوع بازی</th>
                            <th class="!text-white !text-[12px] sm:!text-[13px] md:!text-[15px] lg:!text-[18px] !font-bold">نتیجه</th>
                            <th class="!text-white !text-[12px] sm:!text-[13px] md:!text-[15px] lg:!text-[18px] !font-bold">وضعیت</th>
                        </tr>`;

                        if (data.player_games && Array.isArray(data.player_games)) {
                            // ۲. روی داده‌های دریافتی (data) حلقه می‌زنیم
                            data.player_games.forEach(game => {

                                // تعیین رنگ وضعیت
                                let color;
                                switch (game.result) {
                                    case 'برد': color = '[#26D266]'; break;
                                    case 'باخت': color = '[#CA0000]'; break;
                                    default: color = '[#00BCD4]';
                                }

                                // محاسبه امتیازات نهایی
                                const p1 = game.final_scores ? (game.final_scores.player1_wins ?? 0) : 0;
                                const p2 = game.final_scores ? (game.final_scores.player2_wins ?? 0) : 0;

                                // اضافه کردن سطر بازی به html
                                html += `
                                <tr class="!border-[#CA0000] !border-1">
                                    <th class="!text-white !text-[12px] md:!text-[13px] lg:!text-[15px] xl:!text-[17px] !py-8 !font-bold">${game.time ?? ''}</th>
                                    <th class="!text-white !text-[12px] md:!text-[13px] lg:!text-[15px] xl:!text-[17px] !font-bold">${game.match_name ?? ''}</th>
                                    <th class="!text-white !text-[12px] md:!text-[13px] lg:!text-[15px] xl:!text-[17px] !font-bold">${game.rival ?? ''}</th>
                                    <th class="!text-white !text-[12px] md:!text-[13px] lg:!text-[15px] xl:!text-[17px] !font-bold">${game.competition_type ?? ''}</th>
                                    <th class="!text-${color} !text-[12px] md:!text-[13px] lg:!text-[15px] xl:!text-[17px] !font-bold">${p1}-${p2}</th>
                                    <th class="!text-white !text-[12px] md:!text-[15px] !font-bold"><div class="!bg-${color} !w-[60px] !h-[35px] lg:!w-[90px] lg:!h-[46px] rounded-[44px] flex !justify-center !items-center mx-auto">${game.result ?? ''}</div></th>
                                </tr>`;

                                // اگر نیاز داری framesHtml را هم جایی نشان دهی، باید اینجا مدیریت کنی
                            });
                        }

                        // ۳. جایگذاری کل HTML ساخته شده در کانتینر
                        gamesContainer.innerHTML = html;
                    }
                })
                .catch();
        }


        fetchAndUpdateGames();  // فراخوانی اولیه
        setInterval(fetchAndUpdateGames, 60000);  // هر ۶۰ ثانیه
    });
</script>



<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . 'assets/css/shortcodes/home.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . 'assets/css/shortcodes/general.css' ?>">
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<script defer src="<?php echo AS_DIR_VIEW_URL ?>assets/js/alpine.min.js"></script>
<link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"
/>
<!--<div id="imageModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 p-4">-->
<!--    <button-->
<!--            type="button"-->
<!--            class="absolute top-4 right-4 !bg-black/80 !text-white !w-4 !h-4  !rounded-full text-3xl "-->
<!--            onclick="closeImageModal()"-->
<!--    >-->
<!--        &times;-->
<!--    </button>-->
<!---->
<!--    <img id="modalImage" src="" class="max-h-[90vh] max-w-[90vw] rounded shadow-lg" alt="Preview">-->
<!--</div>-->


<section class="">
    <div class="h-[1550px] top-15 xl:top-0 sm:h-[1550px] md:h-[1000px] lg:h-[900px] !border-[#ca0000] relative !border-1 !rounded-[30px] !w-[97%] mx-auto flex flex-col items-center justify-center">
        <div class="absolute z-2 -top-17 xl:-top-6 -right-6 w-[100px] h-[103px] md:w-[180px] md:h-[180px] bg-black rounded-full md:flex hidden items-center justify-center overflow-hidden  ">
            <img class="!w-[80%] !h-[80%]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/player1.jpg" alt="">
        </div>
        <div class="relative !mt-[-60px] xl:!mt-[0px] !rounded-t-[30px] w-[100%] h-[50%] !overflow-hidden z-1 ">
            <div class=" flex justify-end items-center h-[100%] z-2 top-0 -left-0 opacity-[20%]">
                <img class="h-[200%] sm:h-[400%] !ml-[-100px] sm:!ml-[-200px] !mt-[100px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/player.png" alt="">
            </div>
            <div class="absolute top-[120px] md:top-[134px] h-[180px] w-[180px] md:h-[201px]  md:w-[201px] left-1/2  -translate-x-1/2  flex flex-col  items-center justify-center">
                <div class="h-[100%] flex items-center justify-center w-[100%] !border-3 !border-black !rounded-full relative">
                    <a href="<?php echo $player_info['instagram'] ?>" class="absolute z-3 top-2/3  -translate-y-1/2 right-[-34px]  flex justify-center items-center !border-3 !bg-white !h-[79px] !w-[79px] !border-black !rounded-full">
                        <img decoding="async" class="  h-[80%] w-[80%] " src="<?php echo AS_DIR_VIEW_URL ?>assets/images/insta.png" alt="">
                    </a>
                </div>
                <div class="absolute !h-[143%] !w-[98%] -top-20 md:-top-22 rounded-full overflow-hidden">
                    <img decoding="async" class=" bottom-0  h-[100%] min-h-[90%] object-cover " src="<?php echo $player_info['avatar'] ?>" alt="<?php echo $player_info['name'] ?>">
                </div>

            </div>
            <div class="w-[100%] left-1/2  -translate-x-1/2  flex flex-col  items-center justify-center absolute top-[320px] md:top-[350px] mx-auto [text-shadow:6px_9px_4px_#000000CC!important] !text-white !text-[25px] md:!text-[25px] lg:!text-[34px] !text-center !flex !items-center !justify-center"><?php echo $player_info['name'] ?></div>
        </div>
        <div class=" bg-[#180404] !my-4 lg:!my-auto xl:bottom-10 rounded-[20px] !border-[#CA0000] !border-1 w-[90%] mx-auto">
            <div class="py-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-4 px-4 items-center justify-items-center">
                <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%] ">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/icon-age.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[25px]  md:text-[20px] lg:text-[28px]">سن</div>
                    </div>
                    <div class="!text-white text-bold text-[17px]  md:text-[12px] lg:text-[20px] flex justify-center items-center"><?= $player_info['age'] ?> </div>
                </div>
                <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%] ">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/location.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[25px]  md:text-[20px] lg:text-[28px]">استان</div>
                    </div>
                    <div class="!text-white text-bold text-[17px]  md:text-[12px] lg:text-[20px]  flex justify-center items-center"><?= $player_info['province'] ?></div>
                </div>
                <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%] ">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/winner.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[25px]  md:text-[20px] lg:text-[28px]">تعداد بازی</div>
                    </div>
                    <div class="!text-white text-bold text-[17px]  md:text-[12px] lg:text-[20px] flex justify-center items-center">3</div>
                </div>
                <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%] ">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/score.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[25px]  md:text-[20px] lg:text-[28px]">جمع امتیازات</div>
                    </div>
                    <div class="!text-white text-bold text-[17px]  md:text-[12px] lg:text-[20px] flex justify-center items-center"><?= $total_score ?></div>
                </div>
                <!--            </div>-->
                <!--            <div class="grid grid-cols-3 xl:grid-cols-4 gap-4 px-4 items-center">-->
                <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%] ">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/ranking-icon.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[25px]  md:text-[20px] lg:text-[28px]">رنکینگ</div>
                    </div>
                    <div class="!text-white text-bold text-[17px]  md:text-[12px] lg:text-[20px] flex justify-center items-center"><?= $total_score ?></div>
                </div>
                <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%] ">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/board.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[25px]  md:text-[20px] lg:text-[28px]">هیئت</div>
                    </div>
                    <div class="!text-white text-bold text-[17px]  md:text-[12px] lg:text-[20px] flex justify-center items-center"><?= $player_info['board_name'] ?></div>
                </div>
                <div class="bg-[#231212] !rounded-[20px] justify-center !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%] ">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/trophy.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[25px]  md:text-[20px] lg:text-[28px]">تعداد قهرمانی</div>
                    </div>
                    <div class="!text-white text-bold text-[17px]  md:text-[12px] lg:text-[20px] flex justify-center items-center"><?= $player_info['win_count'] ?></div>
                </div>
                <div class="bg-[#231212] !rounded-[20px] justify-center !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%] ">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/prize.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[28px]">رتبه</div>
                    </div>
                    <div class="!text-white text-bold text-[17px]  md:text-[12px] lg:text-[20px] flex justify-center items-center"><?= $player_info['ranking'] ?></div>
                </div>

            </div>
        </div>
    </div>
    <div class="w-[97%] mx-auto relative z-[2] !mt-30 xl:!mt-15 " style="min-height: 230px" x-data="{ showTab: 'bio' }">
        <div class="flex items-center  justify-start gap-3 z-[30]">
            <div class="!border-[#ca0000] !border-1 rounded-[67px] rounded-[67px] !text-white !w-[101px] !h-[35px] flex items-center justify-center cursor-pointer"
                 :class="showTab === 'bio' ? 'bg-[#ca0000] text-white' : 'bg-black'"
                 @click="showTab = 'bio'">بیو </div>
            <div class="!border-[#ca0000] !border-1 rounded-[67px]  !text-white !w-[101px] !h-[35px] flex items-center justify-center cursor-pointer"
                 :class="showTab === 'videos' ? 'bg-[#ca0000] text-white' : 'bg-black'"
                 @click="showTab = 'videos'">ویدیو ها </div>
            <div class="!border-[#ca0000] !border-1 rounded-[67px]  !text-white !px-4 !h-[35px] flex items-center justify-center cursor-pointer"
                 :class="showTab === 'images' ? 'bg-[#ca0000] text-white' : 'bg-black'"
                 @click="showTab = 'images'">گالری </div>
        </div>



        <div class="relative  !text-white mx-auto  sm:!mx-1 !text-[16px] md:!text-[24px] !font-bold !indent-0 !my-10 text-justify leading-relaxed w-[95%]"
             x-show="showTab === 'bio'"><?= $player_info['description'] ?></div>
        <style>
            /* این بخش حیاتی است: مجبور کردن تمام ویدیوهای خارجی به پر کردن قاب */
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
            .video-container-upload video {
                top: 0 !important;
            }

            .video-container {
                transition: all 0.3s ease;
                border: 1px solid #eee; /* یک خط نازک برای مشخص شدن مرز در پس‌زمینه سفید */
            }

            .video-container:hover {
                transform: scale(1.02);
                z-index: 10;
            }
        </style>
        <div class="mt-3 mb-3 relative"  x-show="showTab === 'videos'" >
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3 gap-17">
                <?php if(!empty($player_info['player_videos'])){
                    foreach ($player_info['player_videos'] as $video){
                        ?>
                        <div class="video-container !my-10 shadow-lg rounded-xl overflow-hidden bg-black aspect-video relative">
                            <div class="iframe-wrapper">
                                <?= htmlspecialchars_decode($video); ?>
                            </div>
                        </div>
                    <?php }
                } ?>
                <?php if(!empty($player_info['direct_video_upload'])){
                    $upload_dir_url = content_url( '/uploads/sportpress/' );
                    foreach ($player_info['direct_video_upload'] as $video){
                        $video_url = $upload_dir_url . $video;
                        ?>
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
            /**
             * Player Images Slider + Lightbox Modal
             * نسخه بازطراحی‌شده با UI/UX بهتر
             */

            $image_files    = get_user_meta($player_id, 'direct_image_upload', true);
            $upload_dir_url = content_url('/uploads/sportpress/');
            $images_url     = (array) get_user_meta($player_id, 'player_images_url', true);

            // جمع‌آوری همه‌ی عکس‌ها در یک آرایه یکدست (برای شمارنده و ناوبری مودال)
            $all_images = [];

            if (!empty($images_url)) {
                foreach ($images_url as $url) {
                    $all_images[] = esc_url($url);
                }
            }

            if (!empty($image_files) && is_array($image_files)) {
                foreach ($image_files as $filename) {
                    $all_images[] = esc_url($upload_dir_url . $filename);
                }
            }

            if (!empty($all_images)) :
                ?>

                <div class="player-gallery-wrap relative">

                    <div class="swiper swiperImages !pb-10">
                        <div class="swiper-wrapper">
                            <?php foreach ($all_images as $index => $image_url) : ?>
                                <div class="player-image-item swiper-slide group relative h-[220px] w-[260px] overflow-hidden rounded-2xl border border-white/10 bg-[var(--surface-btn)] shadow-lg shadow-black/20 transition-transform duration-300">
                                    <img
                                            src="<?php echo $image_url; ?>"
                                            loading="lazy"
                                            alt="Player image <?php echo $index + 1; ?>"
                                            class="h-full w-full object-cover cursor-pointer transition-transform duration-500 ease-out group-hover:scale-110"
                                            onclick="openImageModal(<?php echo (int) $index; ?>)"
                                    >

                                    <!-- Overlay هاور -->
                                    <div class="pointer-events-none absolute inset-0 flex items-center justify-center bg-black/0 opacity-0 transition-all duration-300 group-hover:bg-black/30 group-hover:opacity-100">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-[#CA0000]/90 text-white shadow-lg scale-75 transition-transform duration-300 group-hover:scale-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="7"></circle>
                                <path d="M21 21l-4.3-4.3"></path>
                                <path d="M11 8v6M8 11h6"></path>
                            </svg>
                        </span>
                                    </div>

                                    <!-- شمارنده روی هر عکس -->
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

                <!-- ================= LIGHTBOX MODAL ================= -->
                <div id="imageModal" class="fixed inset-0 z-[999] hidden items-center justify-center bg-black/90 p-4 backdrop-blur-sm">

                    <!-- دکمه بستن -->
                    <button
                            type="button"
                            class="absolute top-4 right-4 !bg-black/80 !text-white !w-4 !h-4  !rounded-full text-3xl"
                            onclick="closeImageModal()"
                            aria-label="Close"
                    >&times;</button>

                    <!-- شمارنده مودال -->
                    <div id="modalCounter" class="absolute top-6 left-1/2 -translate-x-1/2 !rounded-full bg-white/10 px-4 py-1 text-sm !text-white"></div>

                    <!-- دکمه قبلی -->
                    <button
                            type="button"
                            onclick="changeModalImage(-1)"
                            class="z-100 absolute left-3 md:left-8 flex !h-12 !w-12 items-center justify-center !rounded-full !bg-white/10 !text-white text-xl transition hover:bg-[#CA0000]"
                            aria-label="Previous"
                    >&#10095;</button>

                    <!-- تصویر -->
                    <div class="relative flex items-center justify-center max-h-[85vh] max-w-[90vw]">
                        <img id="modalImage" src="" alt="Preview"
                             class="max-h-[85vh] max-w-[90vw] rounded-xl shadow-2xl transition-opacity duration-200 opacity-0">
                    </div>

                    <!-- دکمه بعدی -->
                    <button
                            type="button"
                            onclick="changeModalImage(1)"
                            class="absolute right-3 md:right-8 flex h-12 w-12 items-center justify-center !rounded-full !bg-white/10 !text-white text-xl transition hover:!bg-[#CA0000]"
                            aria-label="Next"
                    >&#10094;</button>
                </div>

                <style>
                    /* دات‌های سواپر */
                    .swiperImages .swiper-pagination-bullet {
                        background: var(--primary-white, #fff);
                        opacity: .4;
                        width: 8px;
                        height: 8px;
                        transition: all .25s ease;
                    }
                    .swiperImages .swiper-pagination-bullet-active {
                        opacity: 1;
                        background: #CA0000;
                        width: 22px;
                        border-radius: 6px;
                    }

                    #imageModal.flex { display: flex; }

                    #imageModal img.modal-show { opacity: 1 !important; }
                </style>



            <?php endif; ?>


            <?php
            $image_files = get_user_meta($player_id, 'direct_image_upload', true);
            $upload_dir_url = content_url('/uploads/sportpress/');


            $images_url = (array)get_user_meta($player_id, 'player_images_url', true);
            if (!empty($images_url) || !empty($image_files)){
            ?>
            <div class="swiper swiperImages ">
                <div class="swiper-wrapper !text-[var(--primary-white)] flex justify-center">
                    <?php
                    if (!empty($images_url))
                    { ?>
                            <?php foreach ($images_url as $image_url) :
                                ?>
                                <div class="player-image-item swiper-slide h-[200px] w-auto" >
                                        <img src="<?php echo esc_url($image_url); ?>" class="cursor-pointer "
                                             onclick="openImageModal('<?php echo esc_url($image_url); ?>')"
                                        >
                                </div>
                            <?php endforeach; ?>
                   <?php }

                    if (!empty($image_files) && is_array($image_files)) {
                   ?>
                         <?php foreach ($image_files as $filename) :
                                    $image_url = $upload_dir_url . $filename;
                                ?>
                            <div class="player-image-item swiper-slide" style="">
                                    <img src="<?php echo esc_url($image_url); ?>" class="cursor-pointer"
                                         onclick="openImageModal('<?php echo esc_url($image_url); ?>')"
                                    >
                            </div>
                        <?php endforeach; ?>
                    <?php } ?>
                </div>
                <div class="swiper-button-next bg-[var(--surface-btn)] rounded-full text-[var(--primary-red)] !w-10 !h-10 after:text-lg"></div>
                <div class="swiper-button-prev bg-[var(--surface-btn)] rounded-full text-[var(--primary-red)] !w-10 !h-10 after:text-lg"></div>

            </div>
            <?php } ?>
        </div>
    </div>
    <div class="w-[97%] mx-auto mt-2">
        <div class="rounded-[20px] !border-[#CA0000] !border-1">
            <div class="flex justify-start  items-center">
                <img class="w-[90px] h-[90px] md:w-[117px] md:h-[117px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/trophy-1.png" alt="">
                <h2 class="!text-white !font-semibold !text-[18px] lg:!text-[20px] ">تاریخچه مسابقات</h2>
            </div>
            <div class="w-full overflow-x-auto md:mt-0">
                <table class="!mb-20 w-[100%] min-w-[886px] border-collapse !border-0 [&_td]:!border-0 [&_th]:!border-0 [&_tr]:!border-x-0" id="games-container">
                    <tr class="!bg-[#5F5F5F] !border-[#CA0000] !border-1">
                        <th class="!text-white !text-[12px] sm:!text-[13px] md:!text-[15px] lg:!text-[18px] !py-8 !font-bold">تاریخ</th>
                        <th class="!text-white !text-[12px] sm:!text-[13px] md:!text-[15px] lg:!text-[18px] !font-bold">رویداد</th>
                        <th class="!text-white !text-[12px] sm:!text-[13px] md:!text-[15px] lg:!text-[18px] !font-bold">حریف</th>
                        <th class="!text-white !text-[12px] sm:!text-[13px] md:!text-[15px] lg:!text-[18px] !font-bold">نوع بازی</th>
                        <th class="!text-white !text-[12px] sm:!text-[13px] md:!text-[15px] lg:!text-[18px] !font-bold">نتیجه</th>
                        <th class="!text-white !text-[12px] sm:!text-[13px] md:!text-[15px] lg:!text-[18px] !font-bold"> وضعیت</th>
                    </tr>

                    <?php if (!empty($player_games)){
                        foreach ($player_games as $game) {
                            $color = match ($game['result']) {
                                'برد'      => '[#26D266]',
                                'باخت'     => '[#CA0000]',
                                default    => '[#00BCD4]', // در انتظار
                            };
                            ?>
                            <tr class="!border-[#CA0000] !border-1">
                                <th class="!text-white !text-[12px] md:!text-[13px] lg:!text-[15px] xl:!text-[17px] !py-8 !font-bold"><?= $game['time'] ?></th>
                                <th class="!text-white !text-[12px] md:!text-[15px] !font-bold"><?= $game['match_name'] ?></th>
                                <th class="!text-white !text-[12px] md:!text-[13px] lg:!text-[15px] xl:!text-[17px] !font-bold"><?= $game['rival'] ?></th>
                                <th class="!text-white !text-[12px] md:!text-[13px] lg:!text-[15px] xl:!text-[17px] !font-bold"><?= $game['competition_type'] ?></th>
                                <th class="!text-<?= $color ?> !text-[12px] md:!text-[13px] lg:!text-[15px] xl:!text-[17px] !font-bold"><?= $game['final_scores'] ? $game['final_scores']['player1_wins']: 0  ?>-<?= $game['final_scores'] ? $game['final_scores']['player2_wins']: 0  ?></th>
                                <th class="!text-white !text-[12px] md:!text-[15px] !font-bold"><div class="!bg-<?= $color ?> md:!w-[90px] md:!h-[46px] !w-[60px] !h-[35px] rounded-[44px] flex justify-center items-center mx-auto"><?= $game['result'] ?></div></th>
                            </tr>
                        <?php } }?>
                </table>
            </div>
        </div>
    </div>
</section>

<style>

    .swiperImages {
        overflow: hidden;
    }

    .swiperImages .swiper-slide {
        width: auto !important;
        flex-shrink: 0;
    }

    .swiperImages .swiper-slide img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        display: block;
    }


</style>

<script src="<?= AS_URl_assets . '/js/jquery.min.js' ?>"></script>
<script src="<?= AS_URl_assets . '/js/swiper-bundle.min.js' ?>"></script>

<script>
    const swiper = new Swiper('.swiper', {
        // Optional parameters
        loop: true,
        slidesPerView: 3, // در موبایل یک ویدیو
        spaceBetween: 10,
        // observer: true,
        // observeParents: true,

        // If we need pagination
        pagination: {
            el: '.swiper-pagination',
        },

        // Navigation arrows
        navigation: {
            nextEl: '.swiper-button-next-1',
            prevEl: '.swiper-button-prev-1',
        },

        // And if we need scrollbar
        scrollbar: {
            el: '.swiper-scrollbar',
        },
    });
</script>

<script>
    (function () {
        const galleryImages = <?php echo wp_json_encode($all_images); ?>;
        let currentIndex = 0;

        function renderModalImage() {
            const modalImage = document.getElementById('modalImage');
            const counter = document.getElementById('modalCounter');

            modalImage.classList.remove('modal-show');
            // کوچک fade برای تعویض روان
            setTimeout(() => {
                modalImage.src = galleryImages[currentIndex];
                modalImage.onload = () => modalImage.classList.add('modal-show');
            }, 100);

            counter.textContent = (currentIndex + 1) + ' / ' + galleryImages.length;
        }

        window.openImageModal = function (index) {
            currentIndex = index;
            const modal = document.getElementById('imageModal');

            renderModalImage();
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflowY = 'hidden';
        };

        window.closeImageModal = function () {
            const modal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');

            modal.classList.add('hidden');
            modal.classList.remove('flex');
            modalImage.classList.remove('modal-show');
            modalImage.src = '';
            document.body.style.overflowY = 'auto';
        };

        window.changeModalImage = function (direction) {
            currentIndex = (currentIndex + direction + galleryImages.length) % galleryImages.length;
            renderModalImage();
        };

        document.getElementById('imageModal').addEventListener('click', function (e) {
            if (e.target.id === 'imageModal') {
                closeImageModal();
            }
        });

        document.addEventListener('keydown', function (e) {
            const modal = document.getElementById('imageModal');
            if (modal.classList.contains('hidden')) return;

            if (e.key === 'Escape') closeImageModal();
            if (e.key === 'ArrowLeft') changeModalImage(-1);
            if (e.key === 'ArrowRight') changeModalImage(1);
        });
    })();
</script>

<!-- ================= SWIPER INIT ================= -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Swiper === 'undefined') return;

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
    });
</script>