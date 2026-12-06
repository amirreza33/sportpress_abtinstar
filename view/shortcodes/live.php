<?php
$game_post_id = $_GET['game_id'] ?? 0;
$controller = new \App\controller\liveGame();
$data = $controller->index($game_post_id);
?>
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/live.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/general.css' ?>">

<div class="ar-page">
    <div class="ar-wrap">

        <?php if (!$game_post_id) : ?>
            <div class="ar-eyebrow ">مسابقه ای برای پخش وجود ندارد</div>
        <?php else: ?>
            <?php if ($data['status'] != 'mo_end') : ?>

            <div class="ar-eyebrow">پخش زنده اختصاصی</div>

            <div class="ar-matchup">
                <div class="ar-side left">
                    <div class="ar-name"><?= $data['player_1'] ?? '' ?></div>
                </div>
                <div class="ar-vs">VS</div>
                <div class="ar-side right">
                    <div class="ar-name"><?= $data['player_2'] ?? '' ?></div>
                </div>
            </div>

            <div class="ar-event-line"><?= $data['match_name'] ?? '' ?></div>


            <div class="ar-frame-outer">
                <div class="ar-frame">
                    <?php if ($data['status'] != 'mo_end') : ?>
                        <div class="ar-live-badge flex justify-between" id="liveBadge" style="display: none">
                            <span class="dot"></span>زنده
                        </div>
                    <?php endif; ?>
                    <div id="liveIframe" style="display: none">
                        <?php echo $data['iframe_code'] ?? '' ?>
                    </div>

                    <?php if ($data['status'] != 'mo_end') : ?>
                        <div class="ar-empty" id="emptyState">
                            <div class="ar-countdown" id="countdownDisplay">--:--:--</div>
                            <div class="ar-empty-title">تا شروع پخش زنده</div>
                            <div class="ar-empty-sub">جهت مشاهده پخش زنده، پس از پایان زمان انتظار، بر روی دکمه پخش کلیک نمایید. </div>
                            <button type="button" id="startLiveButton" class="ar-start-live" style="display:none">▶ پخش زنده</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="ar-ticket">
                <div class="ar-ticket-item"><div class="k">تاریخ و ساعت برگزاری </div><div class="v"><?= $data['start_date'] ?? '' ?></div></div>
            </div>

        <?php else: ?>
            <div class="ar-eyebrow ">پخش زنده به پایان رسیده</div>
        <?php endif;  ?>
        <?php endif; ?>


    </div>
</div>

<script>
    // این شیء آدرس‌های مورد نیاز PHP را در اختیار جاوااسکریپت قرار می‌دهد-->
    let live_config = {
        start_date: '<?php echo $data["start_date_timestamp"] ?>',
    }
</script>
<script src="<?= AS_DIR_VIEW_URL . '/assets/js/custom/live.js?v=' . time() ?>"></script>
