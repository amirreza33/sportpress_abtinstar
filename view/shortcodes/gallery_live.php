<?php

use App\model\mo_Setting;

$game_id = isset($_GET['game_id']) ? intval($_GET['game_id']) : 0;
$controller = new \App\controller\liveGame();
$games = $controller->getGames();
$index = $controller->get_initial_game($games,$game_id) ?? 0;
$data = $games[$index] ?? [];
$component = new \App\inc\Component();
?>
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<link rel="stylesheet" href="<?= AS_URl_assets . '/css/swiper-bundle.min.css' ?>" />
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/general.css?v=' . time() ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/live.css?v=' . time() ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/gallery_live.css?v=' . time() ?>">

<div class="ar-page w-full !max-w-[1560px] mx-auto !bg-none">
    <div class="ar-wrap">
        <?php if (empty($games)) : ?>
            <div class="ar-eyebrow ">مسابقه ای برای پخش وجود ندارد</div>
        <?php else: ?>

            <?php if (1) : ?>


                <div class="poster">
                    <div class="poster-eyebrow flex flex-col justify-center items-center">
                        <?= $data['match_name'] ?>
                        <div class=" schedule w-[300px]">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>


                            <span id="start_time" <?php  if (empty($data['start_date'])) { ?> style="display: none" <?php } ?>><?= $data['start_time'] ?></span>
                            <span class="sep" id="sep" <?php  if (empty($data['start_date'])) { ?> style="display: none" <?php } ?>>·</span>
                            <span class="date" <?php  if (empty($data['start_date'])) { ?> style="display: none" <?php } ?> id="start_date"><?= $data['start_date'] ?></span>
                            <span id="no_time" <?php  if (!empty($data['start_date'])) { ?> style="display: none" <?php } ?>>تایمی برای بازی مشخص نشده.</span>
                        </div>
                    </div>
                    <div class="poster-fighters">
                        <div class="p-fighter">
                            <a href="<?= $data['player_one']['link'] ?? '#' ?>" id="link_player_1" class="avatar p-avatar">
                                <img src="<?= $data['player_one']['avatar'] ?? '' ?>" alt="<?= $data['player_one']['display_name'] ?? '' ?>" id="avatar_player_1">
                                <svg viewBox="0 0 24 24"><path d="M12 2a5 5 0 100 10 5 5 0 000-10zM4 22c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>

                            </a>
                            <div class="p-name" id="player_1"><?= $data['player_one']['display_name'] ?? 'نامشخص' ?></div>
                        </div>
                        <div class="crack"><div class="vs-seal">VS</div></div>
                        <div class="p-fighter">
                            <a href="<?= $data['player_two']['link'] ?? '' ?>" class="avatar p-avatar" id="link_player_2">
                                <img src="<?= $data['player_two']['avatar'] ?? '' ?>" alt="<?= $data['player_two']['display_name'] ?? '' ?>" id="avatar_player_2">
                                <svg viewBox="0 0 24 24"><path d="M12 2a5 5 0 100 10 5 5 0 000-10zM4 22c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>
                            </a>
                            <div class="p-name" id="player_2"><?= $data['player_two']['display_name'] ?? 'نامشخص' ?></div>
                        </div>
                        <!-- کانتینر اصلی -->

                    </div>
<!--                        --><?php //= $component->render_result_online($game_id) ?>

                    <div class="ar-frame">
                        <?php  $isPending = ($data['status'] == 'pending' || $data['start_date_timestamp'] > time()); ?>

                        <div class="ar-empty" id="emptyState" style="<?= $isPending ? '' : 'display:none;' ?>">
                            <div class="ar-countdown" id="countdownDisplay">--:--:--</div>
                            <div class="ar-empty-title">تا شروع پخش زنده</div>
                            <div class="ar-empty-sub">جهت مشاهده پخش زنده، پس از پایان زمان انتظار، بر روی دکمه پخش کلیک نمایید. </div>
                        </div>

                       <?= $component->render_video($game_id,$data) ?>

<!--                        <div id="liveIframe" style="--><?php //= $isPending ? 'display:none;' : '' ?><!--">-->
<!--                            --><?php //echo $data['iframe_code'] ?? '' ?>
<!--                        </div>-->

                    </div>
                </div>

            <?php endif; ?>
            <div class="swiper swiperLive !mt-10  w-full h-auto">
                <div class="swiper-wrapper " id="matches-wrapper">
                   <?= $component->render_games_with_slider($games) ?>
                </div>
                <!-- دکمه‌های قبلی و بعدی -->
                <div class="swiper-button-next bg-[var(--surface-section)] rounded-full text-[var(--primary-red)] !w-10 !h-10 after:text-lg"></div>
                <div class="swiper-button-prev bg-[var(--surface-btn)] rounded-full text-[var(--primary-red)] !w-10 !h-10 after:text-lg"></div>
            </div>
        <?php endif; ?>

    </div>
</div>

<script>
    // این شیء آدرس‌های مورد نیاز PHP را در اختیار جاوااسکریپت قرار می‌دهد-->
    let live_config = {
        start_date: '<?php echo $data["start_date_timestamp"] ?>',
    }
</script>

<script src="<?= AS_URl_assets . '/js/jquery.min.js' ?>"></script>
<script src="<?= AS_URl_assets . '/js/swiper-bundle.min.js'?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/share.js?v=' . time() ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/live.js?v=' . time() ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/shortcodes/gallery_live.js?v=' . time() ?>"></script>




<script>

    document.querySelectorAll('.share-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const box = btn.closest('.box-item');

            // مخفی کردن موقت خود دکمه در عکس (اختیاری)
            btn.style.visibility = 'hidden';

            html2canvas(box, {
                backgroundColor: '#ffffff',
                scale: 2 // کیفیت بالاتر
            }).then(function (canvas) {
                btn.style.visibility = 'visible';

                canvas.toBlob(async function (blob) {
                    const file = new File([blob], 'box.png', { type: 'image/png' });

                    // اگر مرورگر از Web Share API با فایل پشتیبانی کنه (موبایل و اکثر مرورگرهای جدید)
                    if (navigator.canShare && navigator.canShare({ files: [file] })) {
                        try {
                            await navigator.share({
                                files: [file],
                                title: 'اشتراک‌گذاری',
                                text: 'این رو ببین!'
                            });
                        } catch (err) {
                            console.log('اشتراک‌گذاری لغو شد یا خطا داد', err);
                        }
                    } else {
                        // fallback: دانلود عکس
                        const link = document.createElement('a');
                        link.href = URL.createObjectURL(blob);
                        link.download = 'box.png';
                        link.click();
                    }
                });
            });
        });
    });


</script>