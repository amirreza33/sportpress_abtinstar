<?php
$controller = new \App\controller\liveGame();
$games = $controller->getGames();
$data = $games[0] ?? [];
?>
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<link rel="stylesheet" href="<?= AS_URl_assets . '/css/swiper-bundle.min.css' ?>" />
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/general.css?v=' . time() ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/live.css?v=' . time() ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/gallery_live.css?v=' . time() ?>">


<!---->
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
                            <a href="<?= $data['link_player_1'] ?>" id="link_player_1" class="avatar p-avatar">
                                <img src="<?= $data['avatar_player_1'] ?? '' ?>" alt="<?= $data['player_1'] ?? '' ?>" id="avatar_player_1">
                                <svg viewBox="0 0 24 24"><path d="M12 2a5 5 0 100 10 5 5 0 000-10zM4 22c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>
                            </a>
                            <div class="p-name" id="player_1"><?= $data['player_1'] ?></div>
                        </div>
                        <div class="crack"><div class="vs-seal">VS</div></div>
                        <div class="p-fighter">
                            <a href="<?= $data['link_player_2'] ?>" class="avatar p-avatar" id="link_player_2">
                                <img src="<?= $data['avatar_player_2'] ?? '' ?>" alt="<?= $data['player_2'] ?? '' ?>" id="avatar_player_2">
                                <svg viewBox="0 0 24 24"><path d="M12 2a5 5 0 100 10 5 5 0 000-10zM4 22c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>
                            </a>
                            <div class="p-name" id="player_2"><?= $data['player_2'] ?></div>
                        </div>


                    </div>

                    <div class="ar-frame">
                        <?php $isPending = ($data['status'] == 'pending' || $data['start_date_timestamp'] > time()); ?>

                        <div class="ar-empty" id="emptyState" style="<?= $isPending ? '' : 'display:none;' ?>">
                            <div class="ar-countdown" id="countdownDisplay">--:--:--</div>
                            <div class="ar-empty-title">تا شروع پخش زنده</div>
                            <div class="ar-empty-sub">جهت مشاهده پخش زنده، پس از پایان زمان انتظار، بر روی دکمه پخش کلیک نمایید. </div>
                        </div>

                        <div id="liveIframe" style="<?= $isPending ? 'display:none;' : '' ?>">
                            <?php echo $data['iframe_code'] ?? '' ?>
                        </div>

                    </div>
                </div>

            <?php endif; ?>
            <div class="swiper swiperLive !mt-10  w-full h-auto">
                <div class="swiper-wrapper ">
                    <?php foreach ($games as $game): ?>
                        <div class="swiper-slide !w-[400px]">

                            <div class="ticket">
                                <?php if ($game['status'] == 'pending'){
                                    $status        = 'در انتظار';
                                    $class_status  = 'wait';
                                } ?>
                                <?php if ($game['status'] == 'mo_end'){
                                    $status = 'پایان یافته';
                                    $class_status  = 'done';
                                } ?>
                                <div class="ticket-bar <?= $class_status ?>"></div>
                                <div class="ticket-top">
                                    <div class="bout-no flex items-center gap-2">
                                        <?= $game['match_name'] ?>
                                        <div class="flex gap-1.5">
                                            <button type="button" title="اشتراک‌گذاری"
                                                    class="new-icon  game-share-btn flex justify-center items-center p-2 rounded-full  transition-colors"
                                                    data-share-url="<?= $game['link'] ?? '#' ?>"
                                                    data-share-title="<?= ($game['player_1'] ?? '') . ' - ' . ($game['player_2'] ?? '') ?>"
                                                    onclick="gameShareArticle(this)">
                                                <svg class="w-3.5 h-3.5 !text-[var(--primary-white)]" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92 1.61 0 2.92-1.31 2.92-2.92s-1.31-2.92-2.92-2.92z"/>
                                                </svg>
                                            </button>

                                            <button type="button" title="کپی لینک"
                                                    class=" game-copy-btn relative flex justify-center items-center p-2 rounded-full bg-black/40 new-icon transition-colors"
                                                    data-share-url="<?= $game['link'] ?? '#' ?>"
                                                    onclick="gameCopyLink(this)">
                                                <svg class="w-3.5 h-3.5 !text-[var(--primary-white)]" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/>
                                                </svg>
                                                <span class="copy-tooltip absolute -top-2 left-1/2 -translate-x-1/2 bg-black text-white !text-[10px] px-2 py-1 rounded opacity-0 pointer-events-none transition-opacity whitespace-nowrap">کپی شد!</span>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="status <?= $class_status ?>"><span class="dot"></span><?= $status ?></div>
                                </div>
                                <div class="schedule flex justify-center items-center">
                                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>

                                    <?php if (!is_null($game['start_date'])) { ?>
                                        <span><?= $game['start_time'] ?></span>
                                        <span class="sep">·</span>
                                        <span class="date"><?= $game['start_date'] ?></span>
                                        <?php
                                    }else{ ?>
                                        <span id="">تایمی برای بازی مشخص نشده.</span>
                                    <?php } ?>
                                </div>
                                <div class="fighters">
                                    <a href="<?= $game['link_player_1'] ?>" class="fighter">
                                        <div class="avatar">
                                            <img src="<?= $game['avatar_player_1'] ?? '' ?>" alt="<?= $game['player_1'] ?? '' ?>" class="">
                                            <svg viewBox="0 0 24 24"><path d="M12 2a5 5 0 100 10 5 5 0 000-10zM4 22c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>
                                        </div>
                                        <div class="fname"><?= $game['player_1'] ?? 'نامشخص' ?></div>
                                    </a>
                                    <div class="vs-seal">VS</div>
                                    <a href="<?= $game['link_player_2'] ?>" class="fighter">
                                        <div class="avatar">
                                            <img src="<?= $game['avatar_player_2'] ?? '' ?>" alt="<?= $game['player_2'] ?? '' ?>" class="">
                                            <svg viewBox="0 0 24 24"><path d="M12 2a5 5 0 100 10 5 5 0 000-10zM4 22c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg></div>
                                        <div class="fname"><?= $game['player_2'] ?? 'نامشخص' ?></div>
                                    </a>
                                </div>
                                <div class="perforation"></div>
                                <div class="actions">
                                    <button class="btn primary show_game" data-game="<?= htmlspecialchars(json_encode([
                                        'game_id'        => $game['game_id'],
                                        'player_1'       => $game['player_1'] ?? '',
                                        'player_1_avatar' => $game['avatar_player_1'] ?? '',
                                        'player_2_avatar' => $game['avatar_player_2'] ?? '',
                                        'player_2'       => $game['player_2'] ?? '',
                                        'start_date'     => $game['start_date'] ?? '',
                                        'start_time'     => $game['start_time'] ?? '',
                                        'iframe_code'    => $game['iframe_code'] ?? '',
                                        'match_name'     => $game['match_name'] ?? '',
                                        'status'         => $game['status'] ?? '',
                                        'start_date_timestamp' => $game['start_date_timestamp'],
                                        'link_player_1'  => $game['link_player_1'],
                                        'link_player_2'  => $game['link_player_2'],
                                    ]), ENT_QUOTES, 'UTF-8') ?>">نمایش بازی</button>
                                    <a href="<?= $game['link'] ?? '#' ?>" class="btn ghost">اطلاعات بازی</a>

                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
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
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/share.js?v=' . time() ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/live.js?v=' . time() ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/shortcodes/gallery_live.js?v=' . time() ?>"></script>



