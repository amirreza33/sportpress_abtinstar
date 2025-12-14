<?php
$match_id = 1 ;
$match_id = intval($_GET['match_id'] ?? 0);  // استخراج match_id از URL
$controller = new \App\controller\matchGamesController();

$match_id = sanitize_text_field($match_id) ;
$games = $controller->get_games_array($match_id);

echo $controller->notice->show_notices_tailwind($controller->notice) ?? '';  // نمایش نوتیفیکیشن‌ها

// داده‌های استاتیک برای نمودار (از صفحه دوم)
$elimination_controller = new \App\controller\eliminationTableHelper();
$data_rounds_real = [
    "winners_tabel" => [
        "round_1" => [1, 2, 3, 4, 5, 6, 7, 8],
        "round_2" => [2, 3, 6, 8],
        "round_3" => [2, 8],
        "round_4" => [8],
    ]
];
$data_rounds_real = $elimination_controller->getEliminationData($match_id) ;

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

    <!-- tab panels script -->
    <script>
        function activateTab(name) {
            const tabs = ['matches', 'draw', 'ranking'];  // اضافه کردن 'ranking'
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
                const order = ['tab-matches', 'tab-draw', 'tab-ranking'];  // اضافه کردن 'tab-ranking'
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
        // اسکریپت لایو آپدیت (اصلاح‌شده)
        document.addEventListener('DOMContentLoaded', function() {
            const matchId = <?php echo $match_id; ?>;  // پاس دادن match_id از PHP به JS
            const ajaxUrl = '<?php echo admin_url('admin-ajax.php'); ?>';  // URL Ajax WordPress

            function fetchAndUpdateGames() {
                // اضافه کردن match_id به URL Ajax
                const url = ajaxUrl + '?action=get_games&match_id=' + matchId;
                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        const gamesContainer = document.getElementById('games-container');  // استفاده از ID (ساده و بدون خطا)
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
                                 <div class="!border-b-1 !border-b-[#CA0000] px-4 !py-15">
           <div class="!text-white text-center leading-[1]">
               <div>
                  ${game.date}
               </div>
               <div>${game.time}</div>
               <div>${game.title}</div>
           </div>

           <div class="flex justify-center !mt-10 gap-4">
               <a href="${game.player_1_url}">
                   <div class="flex justify-center items-center flex-col gap-4">
                       <div class="
                            flex justify-center items-center w-[150px]
                            md:h-[100px]
                            h-[80px]
                           !border-[#CA0000]
                            rounded-[10px]
                            !border
                            !border-[1px]
                            relative

                           ">
                            <img class="absolute !bottom-[0px]  !w-full h-[109px]  md:h-[129px] object-contain" src="${game.player_1_avatar || '<?= AS_URl_assets . '/avatar.jpg' ?>'}"  alt="">
                       </div>
                       <span class="!text-white text-center text-lg font-bold">${game.player_1_name} </span>
                   </div>
               </a>
               <div class="flex justify-center items-center">
                   <div class="flex p-1 justify-around items-center w-[70px] h-[39px] !border-[#CA0000] rounded-[5px] !font-bold !text-white !border !border-[1px] ">
                       <span class="">${game.final_scores ? game.final_scores.player1_wins : 0}</span>
                       <span class="h-[80%] my-auto border-l-[#CA0000] !border-l"></span>
                       <span>${game.final_scores ? game.final_scores.player2_wins : 0}</span>
                   </div>

               </div>
               <a class="flex flex-col gap-3 justify-center items-center" href="${game.player_2_url}">
                   <div class="
                        flex justify-center items-center w-[150px]
                        md:h-[100px]
                        h-[80px]
                       !border-[#CA0000]
                        rounded-[10px]
                        !border
                        !border-[1px]
                        relative

                    ">
                       <img class="absolute !bottom-[0px]  !w-full h-[109px]  md:h-[129px] object-contain" src="${game.player_2_avatar || '<?php //= AS_URl_assets . '/avatar.jpg' ?>//'}" alt="">
                    </div>
                    <span class="!text-white text-center text-lg font-bold">${game.player_2_name} </span>
               </a>

           </div>

           <div class="flex justify-center items-center mt-5">
               <div class="text-center flex justify-center items-center !text-white w-[120px] sm:w-[150px] h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000] bg-[#CA0000]">پخش زنده</div>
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


<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . 'assets/css/shortcodes/home.css' ?>">
<script defer src="<?php echo AS_DIR_VIEW_URL ?>assets/js/alpine.min.js"></script>


<section class="!bg-black mb-50" x-data="{ active: 'bracket' }">
    <div class="relative w-full h-[413px]">
        <img
                src="<?= AS_DIR_VIEW_URL ?>/assets/images/list_of_games"
                class="w-full h-[413px] object-cover object-[50%_60%]"
        />
        <div class="absolute inset-0 bg-black/80"></div>
        <h2 class="absolute top-[80px] font-[Inria Sans] !text-white w-full
        font-bold
        md:!text-[48px]
        !text-[40px]
        leading-[126%]
        tracking-normal
        !text-center">لیست بازی ها</h2>
        <div class="absolute
            md:bottom-[80px]
            bottom-[30px]
            left-1/2
            -translate-x-1/2
            w-[80%]
            md:w-[60%]
            lg:max-w-[500px]
            grid
            grid-cols-1 md:grid-cols-3
            justify-items-center gap-4">

            <div class="!text-white cursor-pointer  w-[150px] flex justify-center items-center h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000]" :class="active === 'games' ? 'bg-[#CA0000]' : ''"  @click="active = (active === 'games' ? '' : 'games')">بازی ها</div>
            <div class="!text-white cursor-pointer  w-[150px] flex justify-center items-center h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000]" :class="active === 'bracket' ? 'bg-[#CA0000]' : ''"  @click="active = (active === 'bracket' ? '' : 'bracket')">جدول حذفی</div>
            <div class="!text-white cursor-pointer  w-[150px] flex justify-center items-center h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000]" :class="active === 'ranking' ? 'bg-[#CA0000]' : ''" @click="active = (active === 'ranking' ? '' : 'ranking')">رنکینگ</div>
        </div>
    </div>

   <div class=" lg:px-auto !mb-10" x-show="active === 'games'">
       <h3 class="!mt-15
        !font-bold
        !text-white
        md:!text-[40px]
        !text-[38px]
        !leading-[100%]
        !tracking-[0%]
        !text-center">بازی ها</h3>
       <div id="panel-matches" role="tabpanel" aria-labelledby="tab-matches"  class="lg:px-48 flex flex-col gap-y-5">
           <div id="games-container">
               <?php foreach ($games as $game): ?>
                   <div class="p-2 lg:p-10 border border-gray-200 rounded-xl bg-gray-50">
                       <div class="flex flex-wrap items-center justify-between">
                           <a href="<?= $game["player_1_url"] ?>" class="py-2 w-1/3 flex flex-col items-center hover:!bg-gray-200 rounded-xl">
                               <figure class="w-20 lg:w-32 h-20 lg:h-32 overflow-hidden rounded-full border border-gray-200">
                                   <img src="<?= $game["player_1_avatar"] ?>" class="w-full h-full object-cover" alt="" loading="lazy" />
                               </figure>
                               <span class="!text-white text-lg font-bold"><?= $game["player_1_name"] ?></span>
                           </a>
                           <div class="w-1/3 flex flex-col items-center">
                               <div ><?= $game["time"] ?></div>
                               <div class="text-gray-500"><?= $game["address"] ?></div>
                               <div><?= $game["title"] ?></div>
                               <div class="mt-12 py-3 border border-gray-300 bg-gray-100 rounded-lg">
                                   <div class="flex flex-wrap items-center divide-x divide-gray-300 font-bold">
                                       <div class="w-12 text-xl text-center"><?= $game["final_scores"]["player1_wins"] ?></div>
                                       <div class="w-12 text-xl text-center"><?= $game["final_scores"]["player2_wins"] ?></div>
                                   </div>
                               </div>
                               <div>
                                   <button class="!mt-5 !bg-red-500 !text-white !font-bold !rounded-lg" type="button">جزییات مسابقه</button>
                               </div>
                           </div>
                           <a href="<?= $game["player_2_url"] ?>" class="py-2 w-1/3 flex flex-col items-center hover:!bg-gray-200 rounded-xl">
                               <figure class="w-20 lg:w-32 h-20 lg:h-32 overflow-hidden rounded-full border border-gray-200">
                                   <img src="<?= $game["player_2_avatar"] ?>" class="w-full h-full object-cover" alt="" loading="lazy" />
                               </figure>
                               <span class="!text-white text-lg font-bold"><?= $game["player_2_name"] ?></span>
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
                                   <?php $i = 0; foreach ($game["frames_data"]["points1"] as $point): ?>
                                       <div class="py-2 flex flex-wrap items-center justify-around text-center">
                                           <div class="w-1/5"><?= $game["frames_data"]["plusfiftin1"] ?></div>
                                           <div class="w-1/5"><?= $game["frames_data"]["points1"][$i] ?></div>
                                           <div class="w-1/5"><?= $i + 1 ?></div>
                                           <div class="w-1/5"><?= $game["frames_data"]["points2"][$i] ?></div>
                                           <div class="w-1/5"><?= $game["frames_data"]["plusfiftin2"] ?></div>
                                       </div>
                                       <?php $i++; endforeach; ?>
                               </div>
                           </div>
                       </div>
                   </div>
               <?php endforeach; ?>
           </div>
       </div>
   </div>


    <!-- Tab panel for بازی ها (dynamic from backend) -->

    <div class=" relative mx-auto md:px-auto !mb-10" x-show="active === 'ranking'">
        <!-- تصویر پشت محتوا -->
        <div class="absolute flex justify-end w-[70%] sm:w-[50%] lg:w-[40%] xl:w-auto left-[0px] sm:-left-[10px] -top-[50px]  sm:-top-[100px] -z-10 lg:z-999">
            <img class="opacity-[50%] lg:opacity-[100%] w-full" src="<?= AS_DIR_VIEW_URL ?>/assets/images/ranking.png" alt="">
        </div>
        <h3 class="!mt-15
        !font-bold
        !text-white
        lg:!text-[40px]
        !text-[38px]
        !leading-[100%]
        !tracking-[0%]
        !text-center">رنکینگ</h3>

        <div class=" sm:!px-10 xl:!px-20 2xl:!px-50 !mt-15 sm:!mt-30 w-[95%]  [@media(max-width:797px)]:!mx-auto  md:w-[80%] lg:w-[70%] relative !z-1000">
            <!-- Tab panel for رنکینگ (using shortcode) -->
            <div id="panel-ranking" role="tabpanel" aria-labelledby="tab-ranking" class=" lg:px-48">
                <?php echo do_shortcode('[ranking_new match_id="' . $match_id . '" max="512" competition_type="all" cssid="rankingTable2"]'); ?>
            </div>
<!---->
<!--            <div class="bg-white h-[80px] sm:h-[100px] w-[100%] rounded-2xl flex   items-center !border-2 !border-[#fffb00] mt-1">-->
<!--               <div class=" !w-[60%] flex h-full gap-6 items-center over">-->
<!--                   <div class="!w-[50px] !bg-[#fffb00] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">1</div>-->
<!--                   <div class=" h-[120%] md:h-[200%]">-->
<!--                       <img class="mt-[-9%] md:mt-[-25%] h-full w-auto" src="--><?php //= AS_DIR_VIEW_URL ?><!--/assets/images/user2.png" alt="">-->
<!--                   </div>-->
<!--               </div>-->
<!--                <div class="!w-[40%] !text-black !text-right !text-[18px] sm:!text-[20px] md:!text-[30px] lg:!text-[35px]  ">حامد ذره دوست</div>-->
<!--            </div>-->
<!---->
<!--            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#939393] mt-1">-->
<!--                <div class="w-[60%] flex h-full gap-9 items-center over">-->
<!--                    <div class="!w-[50px] !bg-[#939393] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">2</div>-->
<!--                    <div class="h-[90%]">-->
<!--                        <img class="mt-[6%] h-full w-auto" src="--><?php //= AS_DIR_VIEW_URL ?><!--/assets/images/user1.png" alt="">-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="w-[40%] !text-right !text-[15px] md:!text-[20px] !text-bold">شاهین سبزی</div>-->
<!--            </div>-->
<!--            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#e06100] mt-1">-->
<!--                <div class="w-[60%] flex h-full gap-9 items-center over">-->
<!--                    <div class="!w-[50px] !bg-[#e06100] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">3</div>-->
<!--                    <div class="h-[90%]">-->
<!--                        <img class="mt-[6%] h-full w-auto" src="--><?php //= AS_DIR_VIEW_URL ?><!--/assets/images/user1.png" alt="">-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="w-[40%] !text-right text-[15px] md:text-[20px] !text-bold">شاهین سبزی</div>-->
<!--            </div>-->
<!--            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#ca0000] mt-1">-->
<!--                <div class="w-[60%] flex h-full gap-9 items-center over">-->
<!--                    <div class="!w-[50px] !bg-[#ca0000] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">4</div>-->
<!--                    <div class="h-[90%]">-->
<!--                        <img class="mt-[6%] h-full w-auto" src="--><?php //= AS_DIR_VIEW_URL ?><!--/assets/images/user1.png" alt="">-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="!text-bold w-[40%] !text-right text-[15px] md:text-[20px]">شاهین سبزی</div>-->
<!--            </div>-->
<!--            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#ca0000] mt-1">-->
<!--                <div class="w-[60%] flex h-full gap-9 items-center over">-->
<!--                    <div class="!w-[50px] !bg-[#ca0000] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">5</div>-->
<!--                    <div class="h-[90%]">-->
<!--                        <img class="mt-[6%] h-full w-auto" src="" alt="">-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="!text-bold w-[40%] !text-right text-[15px] md:text-[20px] !ml-2 md:!ml-[90px]"></div>-->
<!--            </div>-->
<!--            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#ca0000] mt-1">-->
<!--                <div class="w-[60%] flex h-full gap-9 items-center over">-->
<!--                    <div class="!w-[50px] !bg-[#ca0000] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">6</div>-->
<!--                    <div class="h-[90%]">-->
<!--                        <img class="mt-[6%] h-full w-auto" src="" alt="">-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="!text-bold w-[40%] !text-right text-[15px] md:text-[20px]"></div>-->
<!--            </div>-->
<!--            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#ca0000] mt-1">-->
<!--                <div class="w-[60%] flex h-full gap-9 items-center over">-->
<!--                    <div class="!w-[50px] !bg-[#ca0000] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">7</div>-->
<!--                    <div class="h-[90%]">-->
<!--                        <img class="mt-[6%] h-full w-auto" src="" alt="">-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="!text-bold w-[40%] !text-right text-[15px] md:text-[20px] !ml-2 md:!ml-[90px]"></div>-->
<!--            </div>-->
<!--            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#ca0000] mt-1">-->
<!--                <div class="w-[60%] flex h-full gap-9 items-center over">-->
<!--                    <div class="!w-[50px] !bg-[#ca0000] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">8</div>-->
<!--                    <div class="h-[90%]">-->
<!--                        <img class="mt-[6%] h-full w-auto" src="" alt="">-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="!text-bold w-[40%] !text-right text-[15px] md:text-[20px]"></div>-->
<!--            </div>-->
<!--            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#ca0000] mt-1">-->
<!--                <div class="w-[60%] flex h-full gap-9 items-center over">-->
<!--                    <div class="!w-[50px] !bg-[#ca0000] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">9</div>-->
<!--                    <div class="h-[90%]">-->
<!--                        <img class="mt-[6%] h-full w-auto" src="" alt="">-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="!text-bold w-[40%] !text-right text-[15px] md:text-[20px] "></div>-->
<!--            </div>-->
<!--            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#4e9fa0] mt-1">-->
<!--                <div class="w-[60%] flex h-full gap-9 items-center over">-->
<!--                    <div class="!w-[50px] !bg-[#4e9fa0] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">10</div>-->
<!--                    <div class="h-[90%]">-->
<!--                        <img class="mt-[6%] h-full w-auto" src="" alt="">-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="!text-bold w-[40%] !text-right !text-[15px] md:!text-[20px] "></div>-->
<!--            </div>-->

            <div class="flex justify-center items-center gap-4 !mt-10">
                <!-- براکت‌ها به‌صورت استایل شده نمایش داده می‌شوند -->

                <span class="text-4xl !text-[#ca0000]">&#10094;</span>

                <div class="relative">
                    <div class="inline-flex items-center justify-center !text-white from-indigo-100 to-indigo-50 border border-indigo-200">
                        <span class="text-3xl font-bold">1</span>
                    </div>
                </div>
                <span class="text-4xl !text-[#ca0000]">&#10095;</span>
            </div>
        </div>


    </div>

    <div class=" relative mx-auto md:px-auto !mx-20 !mb-10" x-show="active === 'bracket'">
        <h3 class="!mt-15
        !font-bold
        !text-white
        md:!text-[40px]
        !text-[38px]
        !leading-[100%]
        !tracking-[0%]
        !text-center">جدول مسابقات</h3>
        <div id="panel-draw" role="tabpanel"  aria-labelledby="tab-draw" class="!text-white w-[80%] !bg-blue-500">
            <?php $elimination_controller->create_elimination_table_new($data_rounds_real, "single"); ?>
<!--            --><?php //$elimination_controller->create_elimination_loser_table($data_rounds_real, "single"); ?>
        </div>
    </div>

</section>







