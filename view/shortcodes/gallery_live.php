<?php
$controller = new \App\controller\liveGame();
$games = $controller->getGames();
$data = $games[0] ?? [];
?>
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<link rel="stylesheet" href="<?= AS_URl_assets . '/css/swiper-bundle.min.css' ?>" />
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/general.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/live.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/general.css' ?>">

<!---->
<div class="ar-page w-full !max-w-[1560px] mx-auto">
    <div class="ar-wrap">
        <?php if (empty($games)) : ?>
            <div class="ar-eyebrow ">مسابقه ای برای پخش وجود ندارد</div>
        <?php else: ?>

        <?php if (1) : ?>

            <div class="ar-eyebrow">پخش زنده اختصاصی</div>

            <div class="ar-matchup">
                <div class="ar-side left">
                    <div class="ar-name" id="player_1"><?= $data['player_1'] ?? '' ?></div>
                </div>
                <div class="ar-vs">VS</div>
                <div class="ar-side right">
                    <div class="ar-name" id="player_2"><?= $data['player_2'] ?? '' ?></div>
                </div>
            </div>

            <div class="ar-event-line" id="match_name"><?= $data['match_name'] ?? '' ?></div>


            <div class="ar-frame-outer">
                <div class="ar-frame">
                    <?php if ($data['status'] != 'mo_end') : ?>
                        <div class="ar-live-badge flex justify-between" id="liveBadge" style="display: none">
                            <span class="dot"></span>زنده
                        </div>
                    <?php endif; ?>

                    <?php $isPending = ($data['status'] == 'pending' || $data['start_date_timestamp'] < time()); ?>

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

            <?php if(isset($data['start_date']) && !empty($data['start_date'])) : ?>
                <div class="ar-ticket">
                    <div class="ar-ticket-item" id="time_date">
                        <div class="k">تاریخ و ساعت برگزاری </div>
                        <div class="v" id="start_date"><?= $data['start_date'] ?? '' ?></div>
                    </div>
                </div>
            <?php endif; ?>

        <?php endif; ?>
            <div class="swiper swiperLive !mt-10  w-full h-auto">
                <div class="swiper-wrapper ">
                    <?php foreach ($games as $game): ?>
                            <div class="swiper-slide !w-[400px]">
                                <div class="flex px-6 pb-4 scrollbar-hide !text-[var(--primary-white)] gap-4">
                                    <div class="flex-shrink-0 bg-[var(--surface-box)] rounded-lg py-4 px-3 shadow-xl w-[96%] h-[340px] flex flex-col">
                                        <div class="flex justify-between items-center mb-3 flex-shrink-0">
                                            <span class="text-sm truncate max-w-[120px] !text-[15px]"><?= $game['match_name'] ?></span>
                                            <?php if (!empty($game['start_date'])) : ?>
                                                <span class="text-sm font-semibold flex-shrink-0 !text-[15px]"><?= $game['start_date'] ?></span>
                                            <?php endif; ?>
                                            <div class="flex gap-1.5">
                                                <button type="button" title="اشتراک‌گذاری"
                                                        class="!text-[var(--primary-white)] game-share-btn flex justify-center items-center p-2 rounded-full !bg-[var(--primary-red)] transition-colors"
                                                        data-share-url="<?= $game['link'] ?? '#' ?>"
                                                        data-share-title="<?= ($game['player_1'] ?? '') . ' - ' . ($game['player_2'] ?? '') ?>"
                                                        onclick="gameShareArticle(this)">
                                                    <svg class="w-3.5 h-3.5 !text-[var(--primary-white)]" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92 1.61 0 2.92-1.31 2.92-2.92s-1.31-2.92-2.92-2.92z"/>
                                                    </svg>
                                                </button>

                                                <button type="button" title="کپی لینک"
                                                        class="!text-[var(--primary-white)] game-copy-btn relative flex justify-center items-center p-2 rounded-full bg-black/40 !bg-[var(--primary-red)] transition-colors"
                                                        data-share-url="<?= $game['link'] ?? '#' ?>"
                                                        onclick="gameCopyLink(this)">
                                                    <svg class="w-3.5 h-3.5 !text-[var(--primary-white)]" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/>
                                                    </svg>
                                                    <span class="copy-tooltip absolute -top-2 left-1/2 -translate-x-1/2 bg-black text-white !text-[10px] px-2 py-1 rounded opacity-0 pointer-events-none transition-opacity whitespace-nowrap">کپی شد!</span>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="flex justify-between items-center flex-1 min-h-0">
                                            <div class="flex flex-col items-center w-[33%]">
                                                <img src="<?= $game['avatar_player_1'] ?? '' ?>" alt="<?= $game['player_1'] ?? '' ?>" class="w-[100%] h-auto rounded-md border border-[var(--primary-white)] object-cover flex-shrink-0">
                                                <div dir="rtl" class="text-center mt-2 w-full">
                                                    <p class="font-semibold  truncate w-full !text-[15px]" title="<?= $game['player_1'] ?? '' ?>"><?= $game['player_1'] ?? '' ?></p>
                                                </div>
                                            </div>

                                            <div class="!border-1 !border-[var(--primary-red)] p-1 rounded-sm">
                                                <?php if ($game['status'] == 'mo_end') { ?>
                                                تمام شد
                                                <?php } else { ?>
                                                در انتظار
                                                <?php } ?>
                                            </div>

                                            <div class="flex flex-col items-center w-[33%]">
                                                <img src="<?= $game['avatar_player_2'] ?? '' ?>" alt="<?= $game['player_2'] ?? '' ?>" class="w-[100%] h-auto rounded-md border border-[var(--primary-white)] object-cover flex-shrink-0">
                                                <div dir="ltr" class="text-center mt-2 w-full">
                                                    <p class="font-semibold  truncate w-full !text-[15px]" title="<?= $game['player_2'] ?? '' ?>"><?= $game['player_2'] ?? '' ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div  data-game="<?= htmlspecialchars(json_encode([
                                            'game_id'        => $game['game_id'],
                                            'player_1'       => $game['player_1'] ?? '',
                                            'player_2'       => $game['player_2'] ?? '',
                                            'start_date'     => $game['start_date'] ?? '',
                                            'iframe_code'    => $game['iframe_code'] ?? '',
                                            'match_name'     => $game['match_name'] ?? '',
                                            'status'         => $game['status'] ?? '',
                                            'start_date_timestamp' => $game['start_date_timestamp']
                                        ]), ENT_QUOTES, 'UTF-8') ?>" class="cursor-pointer show_game flex relative items-center justify-center button !bg-[var(--primary-red)] p-2 !pr-4 !rounded-md" >
                                            <div  class=" flex relative items-center justify-center !text-[15px] ">
                                                نمایش  بازی
                                            </div>
                                        </div>
                                        <a href="<?= $game['link'] ?? '#' ?>" class="cursor-pointer button-border py-2 px-4 rounded-md text-gray-300 font-semibold flex items-center justify-center space-x-2 border-2 border-[var(--primary-red)] bg-[var(--primary-red)] transition-all duration-500 mt-3 flex-shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span class="!text-[15px]">اطلاعات بازی</span>
                                        </a>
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
<script src="<?= AS_URl_assets . '/js/swiper-bundle.min.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/share.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/live.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/shortcodes/gallery_live.js' ?>"></script>

