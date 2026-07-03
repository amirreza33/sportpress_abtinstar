
<?php
$numberFormatter = new \App\inc\NumberFormatter();
$component       = new \App\inc\Component();

$controllerVideo = new \App\controller\videosController();
$videos     = $controllerVideo->index();
$matchGamesController = new \App\controller\matchGamesController();
$initial_games = $matchGamesController->getUpcomingGames(get_option('future_days', 3),1);

$controllerNews = new \App\controller\newsController();
$news           = $controllerNews->get_news('all',4,1,'full');

$controllerRanking = new \App\controller\rankingController();
$ranking           = $controllerRanking->ranking();

$playerController  = new \App\controller\playerSingleController();
$saved_player1     = get_option('cmp_home_player1', 0);
$cmp_home_player_right  = $playerController->indexForJS($saved_player1);

$saved_player2     = get_option('cmp_home_player2', 0);
$cmp_home_player_left  = $playerController->indexForJS($saved_player2);

$page_id                  = get_option('as_matches_page_id');
$matches_page_url         = get_permalink($page_id);

?>
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<!-- با CDN -->
<link rel="stylesheet" href="<?= AS_URl_assets . '/css/swiper-bundle.min.css' ?>" />
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/general.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/main_home.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/responsive.css' ?>">

<?php include 'components/modal-player.php'; ?>
<?php if(!empty($news)) : ?>
    <div class="container bg-[var(--surface-section)] md:pl-0 !max-w-[1560px] !mb-[50px]">
        <div class="swiper swiper-top ">
            <div class="swiper-wrapper !text-[var(--primary-white)]">
                <?php foreach ($news as $item){ ?>

                    <div class="swiper-slide !w-full">
                        <!-- کل کارت را به یک لینک تبدیل کردیم برای تجربه کاربری بهتر -->
                        <a href="<?= $item->url ?? '#' ?>" class="flex flex-col-reverse md:flex-row w-full overflow-hidden rounded-lg h-[500px] md:h-[500px] transition-transform hover:scale-[1.01]
lg:min-h-[500px] md:min-h-[350px] min-h-[625px] w-full rounded-lg
">

                            <!-- بخش متن -->
                            <div class="w-[100%] md:w-[35%] p-4 !pt-3 md:!p-6 flex flex-col justify-between">
                                <div>
                                    <h3 class="text-[var(--primary-white)]">
                                        <?= $item->post_title ?? '' ?>
                                    </h3>

                                    <div class="mt-4">
                                        <span class="text-[var(--primary-white)]">مشاهده جزئیات</span>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <?= $component->category_and_time($item->categoryName ?? '',$item->time_ago ?? '','var(--primary-red)','var(--primary-white)',100) ?>
                                </div>
                            </div>

                            <!-- بخش تصویر -->
                            <div class="w-[100%] flex justify-center md:justify-end md:w-[65%] h-full !mb-10 md:mb-auto ">
                                <!-- استفاده از object-center و object-cover برای فیکس کردن مرکز تصویر -->
                                <img
                                    class="h-full w-auto object-cover object-center"
                                    src="<?= $item->thumbnail_url ?? '' ?>"
                                    alt="<?= $item->post_title ?? '' ?>"
                                    loading="lazy"
                                >
                            </div>
                        </a>
                    </div>

                    <!--            <div class="swiper-slide !w-full">-->
                    <!-- تغییر تگ بیرونی از a به div برای جلوگیری از تداخل -->
                    <!--    <div class="flex flex-col-reverse md:flex-row w-full overflow-hidden rounded-lg h-[350px] md:h-[570px]">-->

                    <!-- بخش متن -->
                    <!--        <div class="w-[100%] md:w-[35%] p-4 !pt-3 md:!p-4 flex flex-col justify-between">-->
                    <!--            <div>-->
                    <!--                <h3 class="text-[16px] font-bold"><?= $item->post_title ?? '' ?></h3>-->

                    <!-- بخش مشاهده بیشتر -->
                    <!--                <a href="<?= $item->url ?>" class="inline-block items-center gap-1 mt-2 group">-->
                    <!--                    <p class="font-extrabold text-sm pb-3 md:pb-0">مشاهده بیشتر</p>-->
                    <!--                </a>-->
                    <!--            </div>-->

                    <!--            <?= $component->category_and_time('بازیکن','3 روز قبل','var(--primary-red)','var(--primary-white)',100) ?>-->
                    <!--        </div>-->

                    <!-- بخش تصویر -->
                    <!--        <div class="w-[100%] md:w-[65%] h-full">-->
                    <!--            <img class="w-full h-full object-cover" src="<?php echo $item->thumbnail_url ?? '' ?>" alt="<?= $item->post_title ?? '' ?>">-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->

                    <!--<div class="swiper-slide !w-full">-->
                    <!-- تغییر تگ بیرونی از a به div برای جلوگیری از تداخل -->
                    <!--    <div class="flex flex-col-reverse md:flex-row w-full overflow-hidden rounded-lg">-->

                    <!-- بخش متن -->
                    <!--        <div class="w-[100%] md:w-[35%] p-4 !pt-3 md:!p-4 flex flex-col justify-between">-->
                    <!--            <div>-->
                    <!--                <h3 class="text-[16px] font-bold"><?= $item->post_title ?? '' ?></h3>-->

                    <!-- بخش مشاهده بیشتر: استفاده از inline-flex برای تراز شدن متن و آیکون -->
                    <!--                <a href="<?= $item->url ?>" class="inline-block items-center gap-1 mt-2 group">-->
                    <!--                    <p class="font-extrabold text-sm pb-3 md:pb-0">مشاهده بیشتر</p>-->

                    <!--                </a>-->
                    <!--            </div>-->


                    <!--            <?= $component->category_and_time('بازیکن','3 روز قبل','var(--primary-red)','var(--primary-white)',100) ?>-->
                    <!--                        <div class="mb-2"></div>-->
                    <!--        </div>-->

                    <!-- بخش تصویر -->
                    <!--        <div class="w-[100%] md:w-[65%]">-->
                    <!--            <img class="w-full h-full object-cover" src="<?php echo $item->thumbnail_url ?? '' ?>" alt="<?= $item->post_title ?? '' ?>">-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->
                <?php } ?>

            </div>
            <div class="swiper-pagination !text-right !pr-6"></div>

            <!-- دایره‌های پایین -->
            <div class="swiper-pagination"></div>
        </div>
    </div>
<?php endif; ?>
<?php
if (!empty($initial_games)): ?>

    <section class="bg-[var(--surface-section)]">
        <div class="container !max-w-[1560px] !px-0 !py-2 !pb-4 rounded-none 2xl:rounded-lg
    ">
            <!-- Section Title -->
            <h2 class="font-bolder text-[var(--primary-white)] !m-6">بازی های آتی</h2>

            <!-- اسلایدر Swiper -->

            <div class="swiper mySwiper w-full h-auto">
                <div class="swiper-wrapper" id="matches-wrapper">
                    <?php
                    if (!empty($initial_games)):
                        foreach ($initial_games as $game): ?>
                            <div class="swiper-slide !w-[320px]">
                                <div class="flex overflow-x-auto px-6 pb-4 scrollbar-hide !text-[var(--primary-white)] gap-4">
                                    <!-- Match Card -->
                                    <div class="flex-shrink-0 bg-[var(--surface-box)] rounded-lg py-4 px-3 shadow-xl w-[96%] h-[320px] flex flex-col">

                                        <!-- Header: Match Name & Date -->
                                        <div class="flex justify-between items-center mb-3 flex-shrink-0">
                                            <span class="text-sm truncate max-w-[120px]"><?= $game['match_name'] ?></span>
                                            <span class="text-sm font-semibold flex-shrink-0"><?= $game['date'] ?></span>
                                        </div>

                                        <!-- Players Section -->
                                        <div class="flex justify-between items-center flex-1 min-h-0">
                                            <!-- Player 1 -->
                                            <div class="flex flex-col items-center w-[33%]">
                                                <img src="<?= $game['player_one']['avatar'] ?? '' ?>" alt="<?= $game['player_one']['display_name'] ?? '' ?>" class="w-[100%] h-auto rounded-md border border-[var(--primary-white)] object-cover flex-shrink-0">
                                                <div dir="rtl" class="text-center mt-2 w-full">
                                                    <p class="font-semibold  truncate w-full" title="<?= $game['player_one']['display_name'] ?? '' ?>"><?= $game['player_one']['display_name'] ?? '' ?></p>
                                                </div>
                                            </div>

                                            <!-- Time Badge -->
                                            <div class="flex-shrink-0 w-[33%] flex justify-center">
                    <span class="p-2 rounded-md border border-[var(--primary-white)] text-xs font-bold">
                        <?= $game['time'] ?>
                    </span>
                                            </div>

                                            <!-- Player 2 -->
                                            <div class="flex flex-col items-center w-[33%]">
                                                <img src="<?= $game['player_two']['avatar'] ?? '' ?>" alt="<?= $game['player_two']['display_name'] ?? '' ?>" class="w-[100%] h-auto rounded-md border border-[var(--primary-white)] object-cover flex-shrink-0">
                                                <div dir="ltr" class="text-center mt-2 w-full">
                                                    <p class="font-semibold  truncate w-full" title="<?= $game['player_two']['display_name'] ?? '' ?>"><?= $game['player_two']['display_name'] ?? '' ?></p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Button -->
                                        <a href="<?= $game['link'] ?? '#' ?>" class="cursor-pointer button-border py-2 px-4 rounded-md text-gray-300 font-semibold flex items-center justify-center space-x-2 border-2 border-[var(--primary-red)] hover:bg-[var(--primary-red)] transition-all duration-500 mt-3 flex-shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span>اطلاعات بازی</span>
                                        </a>
                                    </div>

                                    <!-- Copy this block for more match cards -->

                                </div>
                            </div>

                            <!--<div class="swiper-slide !w-[320px]">-->
                            <!--    <div class="flex overflow-x-auto px-6 pb-4 scrollbar-hide !text-[var(--primary-white)]">-->
                            <!-- Match Card 1 -->
                            <!--        <div class="flex-shrink-0 bg-[var(--surface-box)] rounded-lg py-4 px-3 shadow-xl">-->
                            <!--            <div class="flex justify-between items-center mb-3">-->
                            <!--                <span class="text-sm "><?= $game['match_name'] ?></span>-->
                            <!--                <span class="text-sm font-semibold "><?= $game['date'] ?></span>-->
                            <!--            </div>-->

                            <!--            <div class="flex justify-between items-center">-->
                            <!--                <div class="mb-3 ">-->
                            <!--                    <img src="<?= $game['player_one']['avatar'] ?? '' ?>" alt="<?= $game['player_one']['display_name'] ?? '' ?>" class="w-[68px] h-[68px] !border-1 rounded-md !border-[var(--primary-white)]">-->
                            <!--                    <div dir="rtl">-->
                            <!--                        <p class="font-semibold !my-[5px]"><?= $game['player_one']['display_name'] ?? '' ?></p>-->
                            <!--                    </div>-->
                            <!--                </div>-->
                            <!--                <div class="mx-4">-->
                            <!--                <span class="p-1 rounded-md border !border-[var(--primary-white)]">-->
                            <!--                    <?= $game['time'] ?>-->
                            <!--                </span>-->

                            <!--                </div>-->

                            <!--                <div class="mb-4 ">-->
                            <!--                    <img src="<?= $game['player_two']['avatar'] ?? '' ?>" alt="<?= $game['player_two']['display_name'] ?? '' ?>" class="w-[68px] h-[68px] !border-1 rounded-md !border-[var(--primary-white)]">-->
                            <!--                    <div dir="ltr">-->
                            <!--                        <p class="font-semibold !my-[5px]"><?= $game['player_two']['display_name'] ?? '' ?></p>-->
                            <!--                    </div>-->
                            <!--                </div>-->
                            <!--            </div>-->

                            <!--            <a href="<?= $game['link'] ?? '#' ?>" class="cursor-pointer button-border  py-2 px-4  !rounded-md text-gray-300 font-semibold flex items-center justify-center space-x-2 !border-2 !border-[var(--primary-red)] hover:!border-[var(--primary-red)] hover:bg-[var(--primary-red)] transition-all duration-500">-->

                            <!--                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>-->
                            <!--                <span>اطلاعات بازی </span>-->
                            <!--            </a>-->
                            <!--        </div>-->



                            <!-- Add more match cards here following the same structure -->

                            <!--    </div>-->
                            <!--</div>-->
                        <?php
                        endforeach;
                    endif;
                    ?>
                </div>
                <!-- دکمه‌های قبلی و بعدی -->
                <div class="swiper-button-next bg-[var(--surface-section)] rounded-full text-[var(--primary-red)] !w-10 !h-10 after:text-lg"></div>
                <div class="swiper-button-prev bg-[var(--surface-btn)] rounded-full text-[var(--primary-red)] !w-10 !h-10 after:text-lg"></div>


            </div>




            <!-- Match Cards Container -->


            <!-- View All Button -->
            <div class="flex justify-center my-3 !text-[var(--primary-white)]">
                <a  href="<?= $matches_page_url ?>" class="button !bg-[var(--primary-red)] p-2 !pr-4 !rounded-md" >
                    <div class="flex relative items-center">
                        مشاهده ی مسابقات
                        <svg viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg" class="mr-2 button__icon w-3 h-3 rotate-180">
                            <path d="M8.9374 0.316031L15.7175 7.26868C15.8202 7.37402 15.8932 7.48814 15.9363 7.61104C15.9788 7.73394 16 7.86562 16 8.00608C16 8.14653 15.9788 8.27821 15.9363 8.40111C15.8932 8.52401 15.8202 8.63814 15.7175 8.74348L8.9374 15.6961C8.74906 15.8893 8.51381 15.9904 8.23165 15.9995C7.94881 16.0079 7.70466 15.9068 7.4992 15.6961C7.29374 15.503 7.18656 15.2618 7.17766 14.9724C7.16944 14.6824 7.26806 14.432 7.47352 14.2213L12.5072 9.05951L1.02729 9.05951C0.736223 9.05951 0.492072 8.95873 0.294832 8.75718C0.0982774 8.55492 -6.56061e-07 8.30455 -6.81507e-07 8.00608C-7.06953e-07 7.70761 0.0982773 7.45759 0.294831 7.25604C0.492071 7.05378 0.736222 6.95265 1.02729 6.95265L12.5072 6.95265L7.47351 1.79083C7.28518 1.59771 7.18656 1.3519 7.17766 1.05343C7.16944 0.75496 7.26806 0.50916 7.47351 0.316031C7.66185 0.105345 7.90155 7.26007e-07 8.19262 6.99914e-07C8.48368 6.7382e-07 8.73194 0.105344 8.9374 0.316031Z" fill="currentColor"></path>
                        </svg>
                    </div>
                </a>
            </div>
        </div>
    </section>

<?php endif; ?>

<?php //echo $component->render_category_features($news)?>

<section class="bg-[var(--surface-section)]">
    <div class="!mt-10 container  !max-w-[1560px] !px-0 !py-2 !pb-4 rounded-none 2xl:rounded-lg
    ">
        <!-- Section Title -->
        <h2 class=" font-bolder text-[var(--primary-white)] !m-6">فروشگاه</h2>

        <div class="swiper swiper-shop" >
            <div class="swiper-wrapper !text-[var(--primary-white)]">
                <?php for ($i=0;$i<12;$i++) { ?>
                    <div class="swiper-slide md:!w-[320px] md:!h-[370px]">
                        <div class=" overflow-x-auto space-x-6 pb-4 scrollbar-hide">
                            <!-- Match Card 1 -->
                            <div class="w-full bg-[var(--surface-box)] rounded-lg pb-4  shadow-xl">

                                <div class="w-full">
                                    <img class="overflow-hidden w-full !h-[180px] object-cover rounded-md" src="data:image/jpeg;base64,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" alt="">
                                </div>
                                <div class="px-3 !mt-3">
                                    <h3 class="">تی شرت و شلوار ورزشی</h3>
                                    <div class="flex justify-between">
                                        <p class="!line-through text-sm !mb-3"><?= $numberFormatter->formatPrice(15000000) ?></p>
                                        <p><?= $numberFormatter->formatPrice(14000000) ?></p>
                                    </div>
                                    <a class="cursor-pointer button-border  py-2 px-4  !rounded-md text-gray-300 font-semibold flex items-center justify-center space-x-2 !border-2 !border-[var(--primary-red)] hover:!border-[var(--primary-red)] hover:bg-[var(--primary-red)] transition-all duration-500">
                                        <span>مشاهده و خرید </span>
                                    </a>
                                </div>
                            </div>
                            <!-- Add more match cards here following the same structure -->

                        </div>
                    </div>
                <?php } ?>
            </div>
            <!-- دکمه‌های قبلی و بعدی -->
            <div class="swiper-button-next bg-[var(--surface-btn)] !shadow-lg rounded-full text-[var(--primary-red)] !w-10 !h-10 after:text-lg"></div>
            <div class="swiper-button-prev bg-[var(--surface-btn)] !shadow-lg rounded-full text-[var(--primary-red)] !w-10 !h-10 after:text-lg"></div>

            <!-- دایره‌های پایین -->
            <div class="swiper-pagination"></div>
        </div>

        <!-- Match Cards Container -->


        <!-- View All Button -->
        <div class="flex justify-center my-3 !text-[var(--primary-white)]">
            <a  href="" class="button !bg-[var(--primary-red)] p-2 !pr-4 !pl-10 !rounded-md" >
                <div class="flex relative items-center">
                    مشاهده ی محصولات
                    <svg viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg" class="mr-2 button__icon w-3 h-3 rotate-180">
                        <path d="M8.9374 0.316031L15.7175 7.26868C15.8202 7.37402 15.8932 7.48814 15.9363 7.61104C15.9788 7.73394 16 7.86562 16 8.00608C16 8.14653 15.9788 8.27821 15.9363 8.40111C15.8932 8.52401 15.8202 8.63814 15.7175 8.74348L8.9374 15.6961C8.74906 15.8893 8.51381 15.9904 8.23165 15.9995C7.94881 16.0079 7.70466 15.9068 7.4992 15.6961C7.29374 15.503 7.18656 15.2618 7.17766 14.9724C7.16944 14.6824 7.26806 14.432 7.47352 14.2213L12.5072 9.05951L1.02729 9.05951C0.736223 9.05951 0.492072 8.95873 0.294832 8.75718C0.0982774 8.55492 -6.56061e-07 8.30455 -6.81507e-07 8.00608C-7.06953e-07 7.70761 0.0982773 7.45759 0.294831 7.25604C0.492071 7.05378 0.736222 6.95265 1.02729 6.95265L12.5072 6.95265L7.47351 1.79083C7.28518 1.59771 7.18656 1.3519 7.17766 1.05343C7.16944 0.75496 7.26806 0.50916 7.47351 0.316031C7.66185 0.105345 7.90155 7.26007e-07 8.19262 6.99914e-07C8.48368 6.7382e-07 8.73194 0.105344 8.9374 0.316031Z" fill="currentColor"></path>
                    </svg>
                </div>
            </a>

        </div>
    </div>
</section>


<?php if(!empty($videos)): ?>
    <div class="!max-w-[1560px] container !mt-10 !py-2 score-play">
        <div class="flex items-center gap-3 mb-6 px-2">
            <div class="w-1.5 h-8 bg-[#CA0000] rounded-full shadow-[0_0_10px_rgba(202,0,0,0.5)]"></div>
            <h2 class="font-bolder text-[var(--primary-white)]">بیلیارد اسکور پلی</h2>
        </div>

        <div class="swiper swiper-video" >
            <div class="swiper-wrapper">
                <?php foreach ($videos as $video){ ?>
                    <div class="swiper-slide md:!w-[299px] md:!h-[288px] !pl-4">
                        <div class="flex overflow-x-auto space-x-6 pb-4 scrollbar-hide !text-[var(--primary-white)]">
                            <div class="w-full bg-[var(--surface-box)] rounded-lg  shadow-xl">

                                <div class="w-full video-hover">
                                    <?php echo html_entity_decode($video->post_content); ?>
                                </div>
                                <div class="p-3">
                                    <h3 class="font-bold"><?= $video->post_title ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>

            </div>
            <!-- دکمه‌های قبلی و بعدی -->
            <div class="swiper-button-next bg-[var(--surface-btn)] rounded-full text-[var(--primary-red)] !w-10 !h-10 after:text-lg"></div>
            <div class="swiper-button-prev bg-[var(--surface-btn)] rounded-full text-text-[var(--primary-red)] !w-10 !h-10 after:text-lg"></div>

            <!-- دایره‌های پایین -->
            <div class="swiper-pagination"></div>
        </div>
    </div>
<?php endif; ?>
<?php  if (!is_null($cmp_home_player_right) and !is_null($cmp_home_player_left)) : ?>
    <div class="bg-[var(--surface-section)]">
        <section class="!max-w-[1560px] container mx-auto !mt-20 !py-10">
            <div class="">
                <?php  $component->render_season_stats(); ?>
                <div id="compare-players" class=" !w-full  grid grid-cols-2 justify-content-center !mt-15 md:mt-auto  md:flex items-center justify-center md:w-full content-wrapper md:flex-row">

                    <div class="order-1 md:!order-1  change-player-right cursor-pointer light change-player-container-parent" data-dir="right" data-id="1">
                        <div class="items-center justify-center md:items-start md:justify-between md:text-left player-container flex flex-col gap-2">
                            <?php $component->render_player($cmp_home_player_right['player_info']) ?>
                            <div class=" cursor-pointer flex items-center justify-right gap-1 mt-2 text-xs change-player-container change-player">
                                <div class=" lg:text-base !text-[var(--primary-white)] !text-[18px]">تغییر بازیکن</div>
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" class=" icon">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.19023 2C10.0001 2 11.7266 2.77661 12.9285 4.13117C13.1725 4.40715 13.1479 4.82845 12.8725 5.07243C12.5972 5.31574 12.1759 5.29241 11.9313 5.01643C10.982 3.94652 9.61879 3.33323 8.19023 3.33323C5.49444 3.33323 3.29661 5.4784 3.19929 8.15086L4.14921 7.01361C4.38586 6.7303 4.80583 6.69297 5.08781 6.92895C5.37045 7.1656 5.40845 7.58557 5.17247 7.86755L2.9953 10.4707C2.73466 10.7307 2.31269 10.7307 2.05271 10.4707L0.112858 7.60357C-0.0917928 7.29759 -0.0104657 6.88362 0.294844 6.67831C0.600154 6.47165 1.01546 6.55498 1.22011 6.86029L1.88205 7.84621C2.13204 4.5818 4.86182 2 8.19023 2ZM13.9475 6.19594L15.8866 9.06305C16.092 9.36903 16.0106 9.783 15.7053 9.98832C15.4 10.195 14.9847 10.1116 14.7801 9.80633L14.1181 8.82041C13.8681 12.0848 11.1377 14.6666 7.80993 14.6666C6.00007 14.6666 4.27287 13.89 3.07096 12.5355C2.82698 12.2595 2.85165 11.8382 3.12696 11.5942C3.40227 11.3495 3.82424 11.3742 4.06889 11.6502C5.01748 12.7201 6.38071 13.3334 7.80993 13.3334C10.5057 13.3334 12.7036 11.1882 12.8002 8.51576L11.8503 9.65301C11.6143 9.93699 11.1943 9.97365 10.9117 9.73767C10.629 9.50102 10.5917 9.08105 10.827 8.79907L13.0049 6.19594C13.2648 5.93596 13.6868 5.93596 13.9475 6.19594Z" fill="var(--primary-white)"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <table class="mt-5 md:!m-9 col-span-2 order-3 md:!order-2 comparison-table text-center !border-none !border-collapse !w-[100%] !mx-auto  md:mx-20 !text-[var(--primary-white)]">

                        <!--            <table class="order-3  md:!order-2 comparison-table text-center !border-none !border-collapse mx-2 !bg-red-500 w-full md:mx-20 !text-[var(--primary-white)]">-->
                        <tbody>
                        <tr class="border-b border-subtle total-score">
                            <td class="  font-bold " data-dir="right">32,930</td>
                            <td class=" font-normal  !text-[var(--primary-white)]  ">امتیاز کسب شده در این فصل </td>
                            <td class="  font-bold" data-dir="left">25,866</td>
                        </tr>

                        <tr class="border-b border-subtle winRate">
                            <td class=" font-bold " data-dir="right"><?= $cmp_home_player_right['total_breaks']['winRate'] ?? 0 ?></td>
                            <td class=" font-normal !text-[var(--primary-white)] ">Match Win Rate</td>
                            <td class=" font-bold " data-dir="left"><?= $cmp_home_player_left['total_breaks']['winRate'] ?? 0 ?></td>
                        </tr>
                        <tr class="border-b border-subtle breaks50">
                            <td class=" font-bold " data-dir="right"><?= $cmp_home_player_right['total_breaks']['total_breaks50'] ?? 0 ?></td>
                            <td class=" font-normal  !text-[var(--primary-white)] ">50+ Breaks</td>
                            <td class=" font-bold " data-dir="left"><?= $cmp_home_player_left['total_breaks']['total_breaks50'] ?? 0 ?></td>
                        </tr>
                        <tr class="border-b border-subtle breaks100">
                            <td class=" font-bold py-2" data-dir="right"><?= $cmp_home_player_right['total_breaks']['total_breaks100'] ?? 0 ?></td>
                            <td class=" font-normal  !text-[var(--primary-white)] py-2">100+ Breaks</td>
                            <td class=" font-bold py-2" data-dir="left"><?= $cmp_home_player_left['total_breaks']['total_breaks100'] ?? 0 ?></td>
                        </tr>
                        <tr class="breaks147">
                            <td class="font-bold" data-dir="right"><?= $cmp_home_player_right['total_breaks']['total_breaks147'] ?? 0 ?></td>
                            <td class=" font-normal  !text-[var(--primary-white)] ">Max 147 Breaks</td>
                            <td class=" font-bold" data-dir="left"><?= $cmp_home_player_left['total_breaks']['total_breaks147'] ?? 0 ?></td>
                        </tr>
                        </tbody>
                    </table>

                    <div class="order-2 md:!order-3  change-player-left cursor-pointer light change-player-container-parent" data-dir="left" data-id="2">
                        <div class="items-center justify-center md:items-start md:justify-between md:text-left player-container flex flex-col gap-2">
                            <?php $component->render_player($cmp_home_player_left['player_info']) ?>
                            <div class=" cursor-pointer flex items-center justify-right gap-1 mt-2 text-xs change-player-container change-player">
                                <div class=" lg:text-base !text-[var(--primary-white)] !text-[18px]">تغییر بازیکن</div>
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" class=" icon">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.19023 2C10.0001 2 11.7266 2.77661 12.9285 4.13117C13.1725 4.40715 13.1479 4.82845 12.8725 5.07243C12.5972 5.31574 12.1759 5.29241 11.9313 5.01643C10.982 3.94652 9.61879 3.33323 8.19023 3.33323C5.49444 3.33323 3.29661 5.4784 3.19929 8.15086L4.14921 7.01361C4.38586 6.7303 4.80583 6.69297 5.08781 6.92895C5.37045 7.1656 5.40845 7.58557 5.17247 7.86755L2.9953 10.4707C2.73466 10.7307 2.31269 10.7307 2.05271 10.4707L0.112858 7.60357C-0.0917928 7.29759 -0.0104657 6.88362 0.294844 6.67831C0.600154 6.47165 1.01546 6.55498 1.22011 6.86029L1.88205 7.84621C2.13204 4.5818 4.86182 2 8.19023 2ZM13.9475 6.19594L15.8866 9.06305C16.092 9.36903 16.0106 9.783 15.7053 9.98832C15.4 10.195 14.9847 10.1116 14.7801 9.80633L14.1181 8.82041C13.8681 12.0848 11.1377 14.6666 7.80993 14.6666C6.00007 14.6666 4.27287 13.89 3.07096 12.5355C2.82698 12.2595 2.85165 11.8382 3.12696 11.5942C3.40227 11.3495 3.82424 11.3742 4.06889 11.6502C5.01748 12.7201 6.38071 13.3334 7.80993 13.3334C10.5057 13.3334 12.7036 11.1882 12.8002 8.51576L11.8503 9.65301C11.6143 9.93699 11.1943 9.97365 10.9117 9.73767C10.629 9.50102 10.5917 9.08105 10.827 8.79907L13.0049 6.19594C13.2648 5.93596 13.6868 5.93596 13.9475 6.19594Z" fill="var(--primary-white)"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div>
<?php endif; if(!empty($ranking)) : ?>

    <section class="!mt-10 flex flex-col items-center justify-center w-full px-2 md:p-8 group dark  !text-[var(--primary-white)]">
        <div class="!w-[98%] md:!w-[100%] mx-auto max-w-[1560px] w-full flex flex-col">

            <div class="flex flex-col-reverse md:flex-row !justify-center gap-8">
                <div class="w-[100%] md:!w-[50%] flex flex-col wrapper xl:grid grid-cols-[repeat(auto-fit,minmax(250px,1fr))] xl:gap-4">
                    <div class="table-wrapper">
                        <div  id="world_rankings" class="flex flex-col items-center scroll-m-14 table w-full">
                            <div class="flex flex-col items-center justify-between w-full mb-[38px] heading-wrapper">
                                <div class="h-[62px] w-full !mb-4 flex justify-center">

                                </div>
                                <div class="flex items-center  !mb-5 justify-between w-full h-[32px]">
                                    <h3  class="!font-bold">
                                        رتبه‌بندی
                                    </h3>

                                    <span  class="p-2 border rounded" aria-label="button" >
                                <img width="16" class="" src="<?= AS_DIR_VIEW_URL.'/assets/images/mainHome/i-ffffff.svg' ?>" alt="icon">
                            </span>
                                </div>
                            </div>
                            <div class="relative flex flex-col w-full !mt-9">
                                <?php foreach($ranking as $i => $item){?>
                                    <a href="<?php echo $item['page_url'] ?? '#' ?>" class="mb-2">
                                        <section  class="flex h-[56px] w-full items-center rounded-[8px]  group relative player-rankings-card <?php if ($i===1){ ?> h-[80px] <?php } ?> dark bg-surface/elevation-high-dark">
                                            <div  class="position-container overflow-hidden flex bg-gradient-to-t h-full w-[40px] rounded-tr-[8px] rounded-br-[8px] items-center justify-center relative bg-[var(--primary-pink)] <?php if ($i === 1){ ?> bg-black <?php } ?> ">
                                                <p class="font-bold text-[var(--primary-white)] text-3xs">
                                                    <?= $i ?>
                                                </p>
                                            </div>
                                            <div class="flex !items-center !justify-between w-full h-full bg-[var(--surface-box)] rounded-tl-[8px] rounded-bl-[8px] !pl-6">
                                                <div class="flex w-1/2 items-center h-full gap-2 pl-2 player-details-wrapper">
                                                    <div  class=" !overflow-hidden !w-[100px] h-full <?php if ($i === 1){ ?> !h-[126.5%] md:!h-[142.5%]  md:!w-[114px] <?php } ?> self-end">
                                                        <img  src="<?= $item['avatar'] ?>" alt="<?= $item['display_name'] ?? '' ?>" class="object-contain w-full h-full m-auto" ></div>
                                                </div>
                                                <div  class="flex flex-col gap-0 text-center w-1/2">
                                                    <p class=" !font-bold tracking-wide  text-clear font-primary <?php if ($i === 1){ ?> !text-[20px] <?php } ?>">
                                                        <?= $item['display_name'] ?? '' ?>
                                                    </p>
                                                </div>

                                            </div>
                                        </section>
                                    </a>
                                <?php } ?>
                            </div>
                            <div  class="flex items-center justify-center gap-5 pt-4 mt-4"></div>
                        </div>
                    </div>

                </div>
            </div>
            <!--        <div class="flex items-center justify-center w-full p-8 ">-->
            <!--            <a  href="/rankings" class="button !bg-[var(--primary-red)] p-2 !pr-4 !pl-10 !rounded-md"  data-uw-original-href="/rankings">-->
            <!--                <div  class="fill"></div>-->
            <!--                <div class="flex relative">-->
            <!--                    مشاهده رتبه بندی ها-->
            <!--                    <svg  width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg" class="absolute top-[10px] left-[-34px] ml-[.5em]"><path data-v-bce00166="" fill-rule="evenodd" clip-rule="evenodd" d="M7.55113 1.58363L8.00016 0.20166L8.44919 1.58363H9.90227L8.7267 2.43773L9.17573 3.81969L8.00016 2.96559L6.82459 3.81969L7.27362 2.43773L6.09805 1.58363H7.55113ZM5.8335 5.53499C5.8335 5.44295 5.90812 5.36833 6.00016 5.36833H10.0002C10.0922 5.36833 10.1668 5.44295 10.1668 5.53499V14.8683H11.1668V11.3683H14.0002C14.0922 11.3683 14.1668 11.4429 14.1668 11.535V14.8683H15.1668V11.535C15.1668 10.8907 14.6445 10.3683 14.0002 10.3683H11.1668V5.53499C11.1668 4.89066 10.6445 4.36833 10.0002 4.36833H6.00016C5.35583 4.36833 4.8335 4.89066 4.8335 5.53499V7.70166H2.00016C1.35583 7.70166 0.833496 8.224 0.833496 8.86833V14.8683H1.8335V8.86833C1.8335 8.77628 1.90812 8.70166 2.00016 8.70166H4.8335V14.8683H5.8335V5.53499Z" fill="var(--primary-white)"></path></svg>-->
            <!---->
            <!--                </div>-->
            <!--            </a>-->
            <!--        </div>-->
        </div>
    </section>
<?php endif; ?>

<script>
    // این شیء آدرس‌های مورد نیاز PHP را در اختیار جاوااسکریپت قرار می‌دهد-->
    let news_config = {
        ajax_url: '<?php echo admin_url("admin-ajax.php"); ?>',
        loading_url : '<?php echo AS_DIR_VIEW_URL."assets/images/loading.svg" ?>'
    }
</script>
<script src="<?= AS_URl_assets . '/js/jquery.min.js' ?>"></script>
<script src="<?= AS_URl_assets . '/js/swiper-bundle.min.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/general.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/player.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/main_home.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/modal.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/get_games_in_home.js' ?>"></script>
