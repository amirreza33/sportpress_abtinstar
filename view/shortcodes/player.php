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
                        const gamesContainer = document.getElementById('games-container');
                        if (gamesContainer && data) {
                            let html = ''; // متغیر برای کل محتوا

                            // ۱. ابتدا هدر جدول را اضافه می‌کنیم (فقط یک بار)
                            html += `
                <tr class="!bg-[#5F5F5F] !border-y-[#CA0000] !border-1">
                    <th class="!text-white !text-[12px] md:!text-[20px] !py-8 !font-bold">تاریخ</th>
                    <th class="!text-white !text-[12px] md:!text-[20px] !font-bold">رویداد</th>
                    <th class="!text-white !text-[12px] md:!text-[20px] !font-bold">حریف</th>
                    <th class="!text-white !text-[12px] md:!text-[20px] !font-bold">نوع بازی</th>
                    <th class="!text-white !text-[12px] md:!text-[20px] !font-bold">نتیجه</th>
                    <th class="!text-white !text-[12px] md:!text-[20px] !font-bold">وضعیت</th>
                </tr>`;

                            if (data.player_games && Array.isArray(data.player_games)) {
                                // ۲. روی داده‌های دریافتی (data) حلقه می‌زنیم
                                data.player_games.forEach(game => {
                                console.log(game)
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
                    <tr class="!border-y-[#CA0000] !border-1">
                        <th class="!text-white !text-[12px] md:!text-[20px] !py-8 !font-bold">${game.time ?? ''}</th>
                        <th class="!text-white !text-[12px] md:!text-[20px] !font-bold">${game.match_name ?? ''}</th>
                        <th class="!text-white !text-[12px] md:!text-[20px] !font-bold">${game.rival ?? ''}</th>
                        <th class="!text-white !text-[12px] md:!text-[20px] !font-bold">${game.competition_type ?? ''}</th>
                        <th class="!text-${color} !text-[12px] md:!text-[24px] !font-bold">${p1}-${p2}</th>
                        <th class="!text-white !text-[12px] md:!text-[15px] !font-bold"><div class="!bg-${color} md:!w-[90px] md:!h-[46px] rounded-[44px] flex !justify-center !items-center mx-auto">${game.result ?? ''}</div></th>
                    </tr>`;

                                // اگر نیاز داری framesHtml را هم جایی نشان دهی، باید اینجا مدیریت کنی
                            });
                            }

                            // ۳. جایگذاری کل HTML ساخته شده در کانتینر
                            gamesContainer.innerHTML = html;
                        }
                    })
                    .catch(error => console.error('Error fetching games:', error));
            }


            fetchAndUpdateGames();  // فراخوانی اولیه
            setInterval(fetchAndUpdateGames, 60000);  // هر ۶۰ ثانیه
        });
    </script>



<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . 'assets/css/shortcodes/home.css' ?>">
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<script defer src="<?php echo AS_DIR_VIEW_URL ?>assets/js/alpine.min.js"></script>
<link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"
/>
<section class="">
    <div class="h-[1550px] sm:h-[1550px] md:h-[1000px] lg:h-[900px] !border-[#ca0000] relative !border-1 !rounded-[30px] !w-[97%] mx-auto flex flex-col items-center justify-center">
        <div class="absolute z-2 -top-30 xl:-top-25 -right-4 w-[100px] h-[103px] md:w-[217px] md:h-[220px] bg-black rounded-full flex items-center justify-center overflow-hidden ">
            <img class="!w-[80%] !h-[80%]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/player1.jpg" alt="">
        </div>
        <div class="!bg-red-500 relative !mt-[-60px] xl:!mt-[0px] !rounded-t-[30px] w-[100%] h-[45%] !overflow-hidden z-1 ">
            <div class="flex justify-end items-center h-[100%] z-2 top-0 -left-0 opacity-[20%]">
                <img class="h-[200%] sm:h-[400%] !ml-[-100px] sm:!ml-[-200px] !mt-[100px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/player.png" alt="">
            </div>
            <div class="absolute top-[50px] left-1/2 -translate-x-1/2 flex flex-col items-center">
                <!-- Container -->
                <div class="relative w-[200px] h-[260px] flex justify-center">

                    <!-- Image (آزاد برای بیرون زدن از بالا) -->
                    <img decoding="async" src="http://localhost/sportpress1/wp-content/uploads/2025/12/setayesh.png" alt="user 27" class="absolute top-[-3px] rounded-b-full h-[260px] w-[200px] object-cover z-[2]">

                    <!-- Circle Mask (فقط برای بریدن پایین) -->
                    <div class="absolute bottom-0 h-[200px] w-[200px]
                    !border-3 !border-black !rounded-full
                    overflow-hidden z-[1]">
                    </div>
                    <!-- Instagram Button -->
                    <a href="<?= $player_info['instagram'] ?>" class="absolute z-[5] top-[160px] right-[-27px]
              flex items-center justify-center
              !border-3 !border-black !bg-white
              !h-[73px] !w-[79px] !rounded-full">
                        <img decoding="async" src="http://localhost/sportpress1/wp-content/plugins/sportpress_abtinstar/view//assets/images/insta.png" alt="" class="h-[80%] w-[80%]">
                    </a>
                </div>


                <!-- Player Name -->
                <div class="mt-4 mx-auto
                [text-shadow:6px_9px_4px_#000000CC!important]
                !text-white !text-[35px]
                md:!text-[45px]
                lg:!text-[54px]
                text-center">
                    <?= $player_info['name'] ?>
                </div>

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
                    <div class="!text-white text-bold text-[20px]  flex justify-center items-center"><?= $player_info['province'] ?></div>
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
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/ranking-icon.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[28px]">رنکینگ</div>
                    </div>
                    <div class="!text-white text-bold text-[20px] flex justify-center items-center"><?= $total_score ?></div>
                </div>
                <div class="bg-[#231212] !rounded-[20px] !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%] ">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/board.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[28px]">هیبت</div>
                    </div>
                    <div class="!text-white text-bold text-[20px] flex justify-center items-center"><?= $player_info['board_name'] ?></div>
                </div>
                <div class="bg-[#231212] !rounded-[20px] justify-center !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%] ">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/trophy.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[28px]">تعداد قهرمانی</div>
                    </div>
                    <div class="!text-white text-bold text-[20px] flex justify-center items-center"><?= $player_info['win_count'] ?></div>
                </div>
                <div class="bg-[#231212] !rounded-[20px] justify-center !pt-[20px] gap-2 !w-[100%] sm:w-[268px] h-[123px] flex flex-col items-center">
                    <div class="flex items-center justify-center gap-2 w-[100%] ">
                        <img class="w-[37px] h-[37px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/prize.png" alt="">
                        <div class="!text-[#CA0000] text-bold text-[28px]">رتبه</div>
                    </div>
                    <div class="!text-white text-bold text-[20px] flex justify-center items-center"><?= $player_info['ranking'] ?></div>
                </div>

            </div>
        </div>
    </div>
        <div class="w-[97%] mx-auto relative z-[2] mt-3 " style="min-height: 230px" x-data="{ showTab: 'bio' }">
            <div class="flex items-center  justify-start gap-3 z-[30]">
                <div class="!border-[#ca0000] !border-1 rounded-[67px] rounded-[67px] !text-white !w-[101px] !h-[35px] flex items-center justify-center cursor-pointer"
                     :class="showTab === 'bio' ? 'bg-[#ca0000] text-white' : 'bg-black'"
                     @click="showTab = 'bio'">بیو </div>
                <div class="!border-[#ca0000] !border-1 rounded-[67px]  !text-white !w-[101px] !h-[35px] flex items-center justify-center cursor-pointer"
                     :class="showTab === 'videos' ? 'bg-[#ca0000] text-white' : 'bg-black'"
                     @click="showTab = 'videos'">ویدیو ها </div>
            </div>
            <div class="relative mt-3 mb-3 !text-white mx-auto  sm:!mx-1 !text-[16px] md:!text-[24px] !font-bold !indent-0 text-justify leading-relaxed w-[95%]"
                 x-show="showTab === 'bio'"><?= $player_info['description'] ?></div>
            <style>
                /* این بخش حیاتی است: مجبور کردن تمام ویدیوهای خارجی به پر کردن قاب */
                .iframe-wrapper iframe,
                .iframe-wrapper embed,
                .iframe-wrapper object,
                .iframe-wrapper video {
                    position: absolute;
                    top: -100px !important;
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
                                <div class="video-container shadow-lg rounded-xl overflow-hidden bg-black aspect-video relative">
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
        </div>
    <div class="w-[97%] mx-auto mt-2">
        <div class="rounded-[20px] !border-[#CA0000] !border-1">
            <div class="flex justify-start  items-center">
                <img class="w-[90px] h-[90px] md:w-[117px] md:h-[117px]" src="<?= AS_DIR_VIEW_URL ?>/assets/images/trophy-1.png" alt="">
                <h2 class="!text-white !font-semibold !text-[20px] md:!text-[30px]">تاریخچه مسابقات</h2>
            </div>
            <div class="w-full overflow-x-auto !mt-[-80px] md:mt-0">
                <table class="w-[100%] min-w-[700px]" id="games-container">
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


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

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
