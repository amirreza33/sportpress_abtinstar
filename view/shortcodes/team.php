<?php

$controller = new \App\controller\TeamController();
$team_id = intval($_GET['team_id'] ?? 0);
$data = $controller->get_team_details($team_id); // آرایه داده‌ها
// اگر داده‌ها وجود ندارد، پیام خطا نمایش بده
if (!$data) {
    echo '<p>داده‌های تیم یافت نشد.</p>';
    return;
}

?>
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<style>
    :root{
        --bg:#0c0c0e;
        --surface:#141416;
        --surface-2:#1b1b1e;
        --line:#26262a;
        --red:#e6273c;
        --muted:#8b8b93;
    }
    *{ font-family:'Vazirmatn', sans-serif; }
    body{ background:var(--bg); }

    .avatar{
        width:44px; height:44px; border-radius:9999px;
        display:flex; align-items:center; justify-content:center;
        font-weight:700; font-size:14px; color:#fff;
        background: linear-gradient(155deg, #2a2a2e, #17171a);
        border:1px solid var(--line);
        position:relative; overflow:hidden;
    }
    .avatar::after{
        content:''; position:absolute; inset:0;
        background: linear-gradient(180deg, transparent 55%, rgba(230,39,60,.25) 100%);
    }
    .avatar img{
        position:absolute; inset:0; width:100%; height:100%;
        object-fit:cover; border-radius:9999px;
    }

    .row{
        position:relative;
        transition: background-color .25s ease;
    }
    .row:hover{ background: var(--surface-2); }
    .row .stripe{
        position:absolute; inset-inline-start:0; top:0; bottom:0;
        width:3px; background:var(--red);
        transform: scaleY(0); transform-origin: center;
        transition: transform .28s cubic-bezier(.3,.9,.4,1);
    }
    .row:hover .stripe{ transform: scaleY(1); }

    .badge{
        display:inline-flex; align-items:center; gap:6px;
        padding:5px 12px; border-radius:6px;
        font-size:12.5px; font-weight:600;
        background: rgba(230,39,60,.10);
        color:#ff6b78;
        border:1px solid rgba(230,39,60,.25);
    }
    .badge-dot{ width:5px; height:5px; border-radius:9999px; background:#ff3b4e; }

    .col-head{ font-size:12px; letter-spacing:.03em; color:var(--muted); font-weight:600; }
    ::-webkit-scrollbar{ height:6px; width:6px; }
    ::-webkit-scrollbar-thumb{ background:#333; border-radius:9999px; }
</style>

<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/general.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/responsive.css' ?>">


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
                    <img decoding="async" class=" bottom-0  h-[100%] min-h-[90%] object-cover " src="<?php echo $data['image_url'] ?>" alt="<?php echo $data['title'] ?>">
                </div>

            </div>
            <div class="w-[100%] left-1/2  -translate-x-1/2  flex flex-col  items-center justify-center absolute top-[320px] md:top-[350px] mx-auto [text-shadow:6px_9px_4px_#000000CC!important] !text-white !text-[25px] md:!text-[25px] lg:!text-[34px] !text-center !flex !items-center !justify-center"><?php echo $data['title'] ?></div>
        </div>
    </div>
    <div class="w-[97%] mx-auto relative z-[2] !mt-30 xl:!mt-15 " style="min-height: 230px" x-data="{ showTab: 'bio' }">
        <div class="flex items-center  justify-start gap-3 z-[30]">
            <div class="!border-[#ca0000] !border-1 rounded-[67px] rounded-[67px] !text-white !w-[101px] !h-[35px] flex items-center justify-center cursor-pointer"
                 :class="showTab === 'bio' ? 'bg-[#ca0000] text-white' : 'bg-black'"
                 @click="showTab = 'bio'">بایو </div>
            <div class="!border-[#ca0000] !border-1 rounded-[67px]  !text-white !px-4 !h-[35px] flex items-center justify-center cursor-pointer"
                 :class="showTab === 'players' ? 'bg-[#ca0000] text-white' : 'bg-black'"
                 @click="showTab = 'players'">بازیکنان شرکت کننده </div>

        </div>



        <div class="relative  !text-white mx-auto  sm:!mx-1 !text-[16px] md:!text-[24px] !font-bold !indent-0 !my-10 text-justify leading-relaxed w-[95%]"
             x-show="showTab === 'bio'">
            <div class="text-sm flex items-center justify-start !p-6 mb-8 mx-auto !mb-10 rounded-2xl overflow-hidden mx-auto !max-w-7xl" style="color:var(--muted);background:var(--surface); border:1px solid var(--line); box-shadow: 0 20px 50px -20px rgba(0,0,0,.6);">
                <?= $data['body'] ?>
            </div>
        </div>

        <div class="relative !my-6 !mb-10" x-data="playersComponent(<?= $team_id ?>)">
        <div class="relative !my-6" x-show="showTab === 'players';fetchPlayers()">
                <div class="max-w-5xl mx-auto" id="players-container">

                    <div class="flex items-center gap-4 justify-center mb-8 mx-auto !mb-10">
                        <div>
                            <h3 class="!text-lg font-extrabold text-white mb-1">بازیکنان شرکت‌کننده</h3>
                            <p class="!text-sm" style="color:var(--muted)">فهرست کامل بازیکنان ثبت‌شده در مسابقات</p>
                        </div>
                        <div class="hidden md:flex items-center gap-2 !px-4 py-2 rounded-lg" style="background:var(--surface); border:1px solid var(--line);">
                            <span class="badge-dot" style="background:#ff3b4e"></span>
                            <span class="!text-sm font-semibold text-white" x-text="totalPlayersLabel">۰ بازیکن</span>
                        </div>
                    </div>

                    <div class="rounded-2xl overflow-hidden mx-auto !max-w-7xl" style="background:var(--surface); border:1px solid var(--line); box-shadow: 0 20px 50px -20px rgba(0,0,0,.6);">

                        <div class="grid grid-cols-12 justify-around !px-6 !py-4" style="background:var(--surface-2); border-bottom:1px solid var(--line);">
                            <div class="col-span-4 xl:col-span-2 col-head">تصویر</div>
                            <div class="col-span-4 xl:col-span-6 col-head">نام بازیکن</div>
                            <div class="col-span-4 xl:col-span-4 col-head">مسابقه</div>
                        </div>

                        <div id="players-body">
                            <!-- حالت لودینگ -->
                            <template x-if="loading">
                                <div>
                                    <template x-for="i in 3" :key="i">
                                        <div class="row grid grid-cols-12 items-center px-6 py-4" style="border-bottom:1px solid var(--line);">
                                            <div class="col-span-2">
                                                <div class="w-[44px] h-[44px] rounded-full bg-white/10 animate-pulse"></div>
                                            </div>
                                            <div class="col-span-6">
                                                <div class="h-[14px] w-[110px] rounded bg-white/10 animate-pulse mb-2"></div>
                                                <div class="h-[10px] w-[70px] rounded bg-white/10 animate-pulse"></div>
                                            </div>
                                            <div class="col-span-4 flex justify-start">
                                                <div class="h-[24px] w-[60px] rounded bg-white/10 animate-pulse"></div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            <!-- حالت خالی -->
                            <template x-if="!loading && players.length === 0">
                                <div class="flex flex-col justify-around items-center gap-3 !py-16 opacity-60">
                                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5">
                                        <circle cx="12" cy="8" r="4"/>
                                        <path d="M4 21c0-4 3.5-7 8-7s8 3 8 7"/>
                                    </svg>
                                    <span class="!text-white !text-[14px]">این تیم هنوز در مسابقه‌ای شرکت نکرده</span>
                                </div>
                            </template>

                            <!-- لیست بازیکنان -->
                            <template x-for="match in players" :key="match.match_title">
                                <template x-for="(player, idx) in match.players" :key="player.id || idx">
                                    <div class="grid grid-cols-12 justify-around items-center !px-6 !py-4" style="border-bottom:1px solid var(--line);">
                                        <div class="col-span-4 xl:col-span-2 col-head">
                                            <a :href="player.link" class="avatar p-avatar !w-[50px] lg:!w-[85px] !h-[50px] lg:!h-[85px]" >
                                                <template x-if="player.avatar_url">
                                                    <svg class="!w-[24px] !h-[24px] lg:!w-[40px] lg:!h-[40px]" viewBox="0 0 24 24"><path d="M12 2a5 5 0 100 10 5 5 0 000-10zM4 22c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>
                                                    <img :src="player.avatar_url" :alt="player.display_name" />
                                                </template>
                                                <template x-if="!player.avatar_url">
<!--                                                    <span x-text="getInitials(player.display_name)"></span>-->
                                                    <svg class="!w-[24px] !h-[24px] lg:!w-[40px] lg:!h-[40px]" viewBox="0 0 24 24"><path d="M12 2a5 5 0 100 10 5 5 0 000-10zM4 22c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>

                                                </template>
                                            </a>
                                        </div>
                                        <div class="col-span-4 xl:col-span-6 col-head">
                                            <a :href="player.link" class="font-semibold text-white text-[15px]" x-text="player.display_name"></a>
                                        </div>
                                        <a :href="match.match_permalink" class="col-span-4 xl:col-span-4 col-head ">
                                            <span class="badge"><span class="badge-dot"></span><span x-text="match.match_title"></span></span>
                                        </a>
                                    </div>
                                </template>
                            </template>
                        </div>
                    </div>

                </div>
            </div>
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

<script src="<?= AS_URl_assets . '/js/jquery.min.js' ?>"></script>

<script>
    let config = {
        ajax_url: '<?php echo admin_url("admin-ajax.php"); ?>',
    }
</script>
<script src="<?= AS_DIR_VIEW_URL.'assets/js/shortcodes/team.js' ?>">

</script>
