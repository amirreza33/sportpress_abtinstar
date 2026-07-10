
<?php
$numberFormatter = new \App\inc\NumberFormatter();
$component       = new \App\inc\Component();

$controllerVideo = new \App\controller\videosController();
$videos     = $controllerVideo->index();
$matchGamesController = new \App\controller\matchGamesController();
$initial_games = $matchGamesController->getUpcomingGames(get_option('future_days', 3),1);

$controllerNews = new \App\controller\newsController();
$news           = $controllerNews->get_news('all',4,'_show_on_home','full');
$news_feature           = $controllerNews->get_news('all',4,'_show_in_featured_news','full');

$controllerRanking = new \App\controller\rankingController();
$count = 8;
$manualRankingSportHibal  = $controllerRanking->manual_ranking('sportHibal',$count,'male');

$rankingSportHibal            = $controllerRanking->ranking_db('sportHibal',$count,'آقایان');


$playerController  = new \App\controller\playerSingleController();
$saved_player1     = get_option('cmp_home_player1', 0);
$cmp_home_player_right  = $playerController->indexForJS($saved_player1);

$saved_player2     = get_option('cmp_home_player2', 0);
$cmp_home_player_left  = $playerController->indexForJS($saved_player2);

$page_id                  = get_option('as_matches_page_id');
$matches_page_url         = get_permalink($page_id);
$page_id_ranking          = get_option('as_ranking_page_id');
$ranking_page_url         = get_permalink($page_id_ranking);

$productController        = new \App\controller\ProductController();
$products                 = $productController->index(1,true)['products'];

$selected_id = get_option('as_products_page_id');
$shop_link = get_permalink($selected_id);

?>
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<!-- با CDN -->
<link rel="stylesheet" href="<?= AS_URl_assets . '/css/swiper-bundle.min.css' ?>" />
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/general.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/main_home.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/banner.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/products.css?v=' . time() ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/gallery_live.css?v=' . time() ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/responsive.css' ?>">

<div class="!bg-[var(--surface-section)] ">
<?php if(!empty($news_feature)) : ?>
    <section class="mb-5 container !w-[92%] mx-auto md:!w-[100%] !max-w-[1560px] !p-0 !mt-10">
        <div class="frame">
            <div class="corner tl"></div>
            <div class="corner tr"></div>
            <div class="corner bl"></div>
            <div class="corner br"></div>

            <div class="content">
                <h1>خبرهای ویژه</h1>
                <p class="sub">اخبار و اعلامیه‌های ویژه مسابقات بیلیارد</p>

                <div class="hr"></div>

            </div>
        <?php echo $component->render_category_features($news_feature,''); ?>
        </div>
    </section>
<?php endif; ?>
<?php echo $component->render_banner(); ?>

<?php include 'components/modal-player.php'; ?>
<?php if(!empty($news)) : ?>
    <div class="container md:pl-0 !max-w-[1560px] !mb-[50px]">
        <div class="frame">
            <div class="corner tl"></div>
            <div class="corner tr"></div>
            <div class="corner bl"></div>
            <div class="corner br"></div>

            <div class="content">
                <h1>خبرهای مهم</h1>
                <p class="sub">تازه‌ترین اخبار و اعلامیه‌های مسابقات بیلیارد</p>

                <div class="hr"></div>

            </div>
        <div class="swiper swiper-top ">
            <div class="swiper-wrapper !text-[var(--primary-white)]">
                <?php foreach ($news as $item){ ?>

                    <div class="swiper-slide !w-full">
                        <!-- کل کارت را به یک لینک تبدیل کردیم برای تجربه کاربری بهتر -->
                        <a href="<?= $item->url ?? '#' ?>" class="flex flex-col-reverse justify-start md:flex-row w-full overflow-hidden rounded-lg h-[500px] md:h-[500px] transition-transform hover:scale-[1.01]
                        lg:min-h-[500px]  md:min-h-[350px] min-h-[390px] w-full rounded-lg gap-6
                        ">

                            <!-- بخش متن -->
                            <div class="w-[100%]  md:bg-[var(--surface-section)]  rounded-2xl md:w-[35%] pb-4 md:p-4 !pt-3 md:!p-6 flex flex-col justify-between">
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
                            <div class="w-[100%] rounded-2xl overflow-hidden h-[274px] flex !justify-start !items-start md:!justify-end md:w-[65%] md:h-full ">
                                <!-- استفاده از object-center و object-cover برای فیکس کردن مرکز تصویر -->
                                <img
                                        class="h-auto !w-full object-cover object-center"
                                        src="<?= $item->thumbnail_url ?? '' ?>"
                                        alt="<?= $item->post_title ?? '' ?>"
                                        loading="lazy"
                                >
                            </div>
                        </a>
                    </div>
                <?php } ?>

            </div>
            <div class="swiper-pagination !text-right md:!pr-6"></div>

            <!-- دایره‌های پایین -->
            <div class="swiper-pagination"></div>
        </div>
        </div>
    </div>
<?php endif; ?>


<?php
if (!empty($initial_games)): ?>

    <section class="bg-[var(--surface-section)]">
        <div class="container !max-w-[1560px] !px-0 !py-2 !pb-4 rounded-none 2xl:rounded-lg
    ">


            <style>

                    :root{
                        --bg:#0c0c0d;
                        --surface:#141416;
                        --red:#ca0000;
                        --red-dim:rgba(202,0,0,0.35);
                        --ivory:#f1efe9;
                        --muted:#8b8b8e;
                        --hairline:rgba(255,255,255,0.08);
                    }

                    .frame{
                        position:relative;
                        width:100%;
                        max-width:600px;
                        padding:52px 48px;
                        background:var(--surface);
                    }
                    .corner{
                        position:absolute;
                        width:22px;
                        height:22px;
                    }
                    .corner.tl{ top:0; right:0; border-top:2px solid var(--red); border-right:2px solid var(--red); }
                    .corner.tr{ top:0; left:0; border-top:2px solid var(--red); border-left:2px solid var(--red); }
                    .corner.bl{ bottom:0; right:0; border-bottom:2px solid var(--red); border-right:2px solid var(--red); }
                    .corner.br{ bottom:0; left:0; border-bottom:2px solid var(--red); border-left:2px solid var(--red); }

                    .content{ text-align:right; }

                    .eyebrow{
                        display:inline-flex;
                        align-items:center;
                        gap:8px;
                        font-size:12px;
                        font-weight:600;
                        letter-spacing:0.08em;
                        color:var(--red);
                        margin-bottom:14px;
                    }
                    .eyebrow::before{
                        content:"";
                        width:14px;
                        height:1.5px;
                        background:var(--red);
                    }

                    h1{
                        margin:0;
                        font-size:28px;
                        font-weight:800;
                        color:var(--ivory);
                        line-height:1.35;
                    }
                    .sub{
                        margin:10px 0 0;
                        font-size:14px;
                        font-weight:400;
                        color:var(--muted);
                        max-width:38ch;
                        /*margin-inline-start:auto;*/
                    }

                    .hr{
                        height:1px;
                        background:var(--hairline);
                        margin:34px 0;
                        position:relative;
                    }
                    .hr::after{
                        content:"";
                        position:absolute;
                        top:-1.5px;
                        right:0;
                        width:34px;
                        height:4px;
                        background:var(--red);
                    }

                    .footer{
                        display:flex;
                        justify-content:flex-start;
                    }

                    .btn{
                        display:inline-flex;
                        align-items:center;
                        gap:10px;
                        padding:14px 30px;
                        border-radius:6px;
                        border:1px solid var(--red);
                        background:transparent;
                        color:var(--ivory);
                        font-family:inherit;
                        font-size:14.5px;
                        font-weight:600;
                        letter-spacing:0.02em;
                        cursor:pointer;
                        transition:background .2s ease, box-shadow .2s ease, transform .12s ease;
                    }
                    .btn:hover{
                        background:var(--red);
                        box-shadow:0 8px 22px -6px var(--red-dim);
                    }
                    .btn:active{ transform:scale(0.98); }
                    .btn svg{
                        width:15px;height:15px;
                        transition:transform .2s ease;
                    }
                    .btn:hover svg{ transform:translateX(-4px); }
                </style>

            <div class="frame">
                <div class="corner tl"></div>
                <div class="corner tr"></div>
                <div class="corner bl"></div>
                <div class="corner br"></div>

                <div class="content">
                    <h1>بازی‌های پیش‌رو</h1>
                    <p class="sub">مسابقات زنده‌ی پیش‌ رو با بازیکنان آماده‌ی رقابت</p>

                    <div class="hr"></div>

                </div>



            <!-- اسلایدر Swiper -->

            <div class="swiper mySwiper w-full h-auto">
                <div class="swiper-wrapper" id="matches-wrapper">
                    <?php
                    if (!empty($initial_games)):
                        echo $component->render_games_with_slider($initial_games,true);
                    endif;
                    ?>
                </div>
                <!-- دکمه‌های قبلی و بعدی -->
                <div class="swiper-button-next bg-[var(--surface-section)] rounded-full text-[var(--primary-red)] !w-10 !h-10 after:text-lg"></div>
                <div class="swiper-button-prev bg-[var(--surface-btn)] rounded-full text-[var(--primary-red)] !w-10 !h-10 after:text-lg"></div>


            </div>




            <!-- Match Cards Container -->


            <!-- View All Button -->
<!--            <div class="flex justify-center my-3 !text-[var(--primary-white)]">-->
<!--                <a  href="--><?php //= $matches_page_url ?><!--" class="view-competitions-btn button !bg-[var(--primary-red)] p-2 !pr-4 !rounded-md" >-->
<!--                    <div class="flex relative items-center">-->
<!--                        مشاهده ی مسابقات-->
<!--                        <svg viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg" class="mr-2 button__icon w-3 h-3 rotate-180">-->
<!--                            <path d="M8.9374 0.316031L15.7175 7.26868C15.8202 7.37402 15.8932 7.48814 15.9363 7.61104C15.9788 7.73394 16 7.86562 16 8.00608C16 8.14653 15.9788 8.27821 15.9363 8.40111C15.8932 8.52401 15.8202 8.63814 15.7175 8.74348L8.9374 15.6961C8.74906 15.8893 8.51381 15.9904 8.23165 15.9995C7.94881 16.0079 7.70466 15.9068 7.4992 15.6961C7.29374 15.503 7.18656 15.2618 7.17766 14.9724C7.16944 14.6824 7.26806 14.432 7.47352 14.2213L12.5072 9.05951L1.02729 9.05951C0.736223 9.05951 0.492072 8.95873 0.294832 8.75718C0.0982774 8.55492 -6.56061e-07 8.30455 -6.81507e-07 8.00608C-7.06953e-07 7.70761 0.0982773 7.45759 0.294831 7.25604C0.492071 7.05378 0.736222 6.95265 1.02729 6.95265L12.5072 6.95265L7.47351 1.79083C7.28518 1.59771 7.18656 1.3519 7.17766 1.05343C7.16944 0.75496 7.26806 0.50916 7.47351 0.316031C7.66185 0.105345 7.90155 7.26007e-07 8.19262 6.99914e-07C8.48368 6.7382e-07 8.73194 0.105344 8.9374 0.316031Z" fill="currentColor"></path>-->
<!--                        </svg>-->
<!--                    </div>-->
<!--                </a>-->
<!--            </div>-->

            <div class="footer !mt-10 flex !justify-center">
                <button class="btn">
                    مشاهده مسابقات
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                </button>
            </div>
            </div>
        </div>
    </section>

<?php endif; ?>

<?php //echo $component->render_category_features($news)?>

<section class="bg-[var(--surface-section)]">
    <div class="!mt-10 container  !max-w-[1560px] !px-0 !py-2 !pb-4 rounded-none 2xl:rounded-lg
    ">
        <div class="frame">
            <div class="corner tl"></div>
            <div class="corner tr"></div>
            <div class="corner bl"></div>
            <div class="corner br"></div>

            <div class="content">
                <h1>فروشگاه بیلیارد</h1>
                <p class="sub">تجهیزات اصل بیلیارد، انتخاب بازیکنان حرفه‌ای</p>

                <div class="hr"></div>

            </div>
        <!-- Section Title -->

        <div class="swiper swiperShop w-full h-auto" >
           <?= $component->render_products_with_slider($products) ?>
        </div>

        <!-- Match Cards Container -->


        <!-- View All Button -->
            <div class="footer !mt-10 flex !justify-center">
                <a href="<?php echo $shop_link ?>" class="btn">
                    مشاهده محصولات
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>


<?php if(!empty($videos)): ?>
    <div class="!max-w-[1560px] container !px-0 !mt-10 !py-2 score-play">
        <div class="frame">
            <div class="corner tl"></div>
            <div class="corner tr"></div>
            <div class="corner bl"></div>
            <div class="corner br"></div>

            <div class="content">
                <h1>بیلیارد اسکور پلی</h1>
                <p class="sub">رقابت، امتیازدهی و پخش ویدیوی مسابقات بیلیارد</p>

                <div class="hr"></div>

            </div>

        <div class="swiper swiper-video" >
            <div class="swiper-wrapper">
                <?php foreach ($videos as $video){ ?>
                    <div class="swiper-slide md:!w-[400px] md:!h-[400px] !pl-4">
                        <style>
                            :root{
                                --bg:#0a0a0b;
                                --surface:#141416;
                                --red:#ca0000;
                                --red-soft:rgba(202,0,0,0.14);
                                --red-dim:rgba(202,0,0,0.35);
                                --ivory:#f2f0ec;
                                --muted:#8f8f92;
                                --hairline:rgba(255,255,255,0.08);
                            }
                            *{box-sizing:border-box;}
                            body{
                                margin:0;
                                padding:56px 24px;
                                background:var(--bg);
                                font-family:'Vazirmatn',Tahoma,sans-serif;
                            }
                            .wrap{ max-width:1220px; margin:0 auto; }

                            .head{ padding-bottom:22px; border-bottom:1px solid var(--hairline); margin-bottom:32px; position:relative; }
                            .head h1{ margin:0; text-align:right; font-size:26px; font-weight:800; color:var(--ivory); }
                            .head .sub{ margin:8px 0 0; text-align:right; font-size:14px; color:var(--muted); font-weight:400; }
                            .head::after{ content:""; position:absolute; bottom:-1px; right:0; width:40px; height:2px; background:var(--red); }

                            .grid{ display:grid; grid-template-columns:repeat(4,1fr); gap:18px; }

                            .video-card{
                                background:var(--surface);
                                border:1px solid var(--hairline);
                                border-top:2px solid var(--hairline);
                                border-radius:10px;
                                overflow:hidden;
                                cursor:pointer;
                                transition:border-color .2s ease, transform .15s ease;
                            }
                            .video-card:hover{ border-color:rgba(255,255,255,0.16); transform:translateY(-2px); }

                            .thumb{
                                position:relative;
                                aspect-ratio:16/9;
                                background:#1e1e21;
                                background-size:cover;
                                background-position:center;
                            }
                            .duration{
                                position:absolute;
                                bottom:8px;
                                left:8px;
                                background:rgba(10,10,11,0.75);
                                border:1px solid var(--hairline);
                                color:var(--ivory);
                                font-size:11px;
                                padding:3px 7px;
                                border-radius:6px;
                            }
                            .play{
                                position:absolute;
                                inset:0;
                                display:flex;
                                align-items:center;
                                justify-content:center;
                            }
                            .play span{
                                width:46px;
                                height:46px;
                                border-radius:50%;
                                background:var(--red);
                                display:flex;
                                align-items:center;
                                justify-content:center;
                                box-shadow:0 8px 20px -6px var(--red-dim);
                                transition:transform .2s ease;
                            }
                            .video-card:hover .play span{ transform:scale(1.08); }
                            .play svg{ width:16px; height:16px; margin-right:-2px; }

                            .video-info{ padding:14px 14px 16px; }
                            .video-info p{ margin:0; text-align:right; font-size:13.5px; font-weight:600; color:var(--ivory); }
                            .video-info span{ display:block; text-align:right; margin-top:6px; font-size:12px; color:var(--muted); }

                            @media (max-width:980px){ .grid{ grid-template-columns:repeat(2,1fr); } }
                            @media (max-width:560px){ .grid{ grid-template-columns:1fr; } }
                        </style>
                        <div class="video-card">
                            <div class="thumb" style="background-image:linear-gradient(135deg,#3a1418,#141416);">
                                <?php echo html_entity_decode($video->post_content); ?>
                            </div>
                            <div class="video-info"><p><?php echo $video->post_title ?></p><span>۱۹ تیر</span></div>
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
    </div>
<?php endif; ?>

<?php if (!is_null($cmp_home_player_right) and !is_null($cmp_home_player_left)) : ?>
    <div class="bg-[var(--surface-section)]">
        <section class="!max-w-[1560px] container mx-auto !px-0 !mt-20 !py-10">
            <div class="">
                <div class="frame">
                    <div class="corner tl"></div>
                    <div class="corner tr"></div>
                    <div class="corner bl"></div>
                    <div class="corner br"></div>

                    <div class="content">
                        <h1>مقایسه بازیکنان</h1>
                        <p class="sub">انتخاب کن و نتیجه رو در لحظه ببین</p>

                        <div class="hr"></div>

                    </div>
                <?php  $component->render_season_stats(); ?>
                <div id="compare-players" class=" !w-full  grid grid-cols-2 justify-content-center !mt-15 md:mt-auto  md:flex items-center justify-center md:w-full content-wrapper md:flex-row">

                    <div class="order-1 md:!order-1  change-player-right cursor-pointer light change-player-container-parent" data-dir="right" data-id="1">
                        <div class="items-center justify-center md:items-start md:justify-between md:text-left player-container flex flex-col gap-2">
                            <?php $component->render_player($cmp_home_player_right['player_info']) ?>
                            <div class=" cursor-pointer flex items-center justify-right gap-1 mt-2 text-xs change-player-container change-player">
                                <div class=" lg:text-base !text-[var(--primary-white)]">تغییر بازیکن</div>
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" class=" icon">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.19023 2C10.0001 2 11.7266 2.77661 12.9285 4.13117C13.1725 4.40715 13.1479 4.82845 12.8725 5.07243C12.5972 5.31574 12.1759 5.29241 11.9313 5.01643C10.982 3.94652 9.61879 3.33323 8.19023 3.33323C5.49444 3.33323 3.29661 5.4784 3.19929 8.15086L4.14921 7.01361C4.38586 6.7303 4.80583 6.69297 5.08781 6.92895C5.37045 7.1656 5.40845 7.58557 5.17247 7.86755L2.9953 10.4707C2.73466 10.7307 2.31269 10.7307 2.05271 10.4707L0.112858 7.60357C-0.0917928 7.29759 -0.0104657 6.88362 0.294844 6.67831C0.600154 6.47165 1.01546 6.55498 1.22011 6.86029L1.88205 7.84621C2.13204 4.5818 4.86182 2 8.19023 2ZM13.9475 6.19594L15.8866 9.06305C16.092 9.36903 16.0106 9.783 15.7053 9.98832C15.4 10.195 14.9847 10.1116 14.7801 9.80633L14.1181 8.82041C13.8681 12.0848 11.1377 14.6666 7.80993 14.6666C6.00007 14.6666 4.27287 13.89 3.07096 12.5355C2.82698 12.2595 2.85165 11.8382 3.12696 11.5942C3.40227 11.3495 3.82424 11.3742 4.06889 11.6502C5.01748 12.7201 6.38071 13.3334 7.80993 13.3334C10.5057 13.3334 12.7036 11.1882 12.8002 8.51576L11.8503 9.65301C11.6143 9.93699 11.1943 9.97365 10.9117 9.73767C10.629 9.50102 10.5917 9.08105 10.827 8.79907L13.0049 6.19594C13.2648 5.93596 13.6868 5.93596 13.9475 6.19594Z" fill="var(--primary-white)"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <table class="mt-5 md:!m-9 col-span-2 order-3 md:!order-2 comparison-table text-center !border-none !border-collapse !w-[90%] !mx-auto  md:mx-20 !text-[var(--primary-white)]">

                        <!--            <table class="order-3  md:!order-2 comparison-table text-center !border-none !border-collapse mx-2 !bg-red-500 w-full md:mx-20 !text-[var(--primary-white)]">-->
                        <tbody>
                        <tr class="border-b border-subtle total-score">
                            <td class="  font-bold " data-dir="right"><?= $numberFormatter->formatNumber($cmp_home_player_right['total_score']) ?></td>
                            <td class=" font-normal  !text-[var(--primary-white)]  ">امتیاز کل </td>
                            <td class="  font-bold" data-dir="left"><?= $numberFormatter->formatNumber($cmp_home_player_left['total_score']) ?></td>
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
                                <div class=" lg:text-base !text-[var(--primary-white)]">تغییر بازیکن</div>
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" class=" icon">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M8.19023 2C10.0001 2 11.7266 2.77661 12.9285 4.13117C13.1725 4.40715 13.1479 4.82845 12.8725 5.07243C12.5972 5.31574 12.1759 5.29241 11.9313 5.01643C10.982 3.94652 9.61879 3.33323 8.19023 3.33323C5.49444 3.33323 3.29661 5.4784 3.19929 8.15086L4.14921 7.01361C4.38586 6.7303 4.80583 6.69297 5.08781 6.92895C5.37045 7.1656 5.40845 7.58557 5.17247 7.86755L2.9953 10.4707C2.73466 10.7307 2.31269 10.7307 2.05271 10.4707L0.112858 7.60357C-0.0917928 7.29759 -0.0104657 6.88362 0.294844 6.67831C0.600154 6.47165 1.01546 6.55498 1.22011 6.86029L1.88205 7.84621C2.13204 4.5818 4.86182 2 8.19023 2ZM13.9475 6.19594L15.8866 9.06305C16.092 9.36903 16.0106 9.783 15.7053 9.98832C15.4 10.195 14.9847 10.1116 14.7801 9.80633L14.1181 8.82041C13.8681 12.0848 11.1377 14.6666 7.80993 14.6666C6.00007 14.6666 4.27287 13.89 3.07096 12.5355C2.82698 12.2595 2.85165 11.8382 3.12696 11.5942C3.40227 11.3495 3.82424 11.3742 4.06889 11.6502C5.01748 12.7201 6.38071 13.3334 7.80993 13.3334C10.5057 13.3334 12.7036 11.1882 12.8002 8.51576L11.8503 9.65301C11.6143 9.93699 11.1943 9.97365 10.9117 9.73767C10.629 9.50102 10.5917 9.08105 10.827 8.79907L13.0049 6.19594C13.2648 5.93596 13.6868 5.93596 13.9475 6.19594Z" fill="var(--primary-white)"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            </div>
        </section>
    </div>
<?php endif; ?>

<?php if (!empty($manualRankingSportHibal) || !empty($rankingDB)) : ?>
    <section class=" !max-w-[1560px] container mx-auto !px-0 !pb-10 !mt-[95px]">
        <div class="frame">
            <div class="corner tl"></div>
            <div class="corner tr"></div>
            <div class="corner bl"></div>
            <div class="corner br"></div>

            <div class="content">
                <h1>رتبه‌بندی بازیکنان</h1>
                <p class="sub">برترین بازیکنان بیلیارد بر اساس امتیاز و عملکرد</p>

                <div class="hr"></div>

            </div>

        <?= $component->render_btn_ranking(
            [
                'active' => [
                    'title' => ' آقایان',
                    'id'    => "tab-content-1",
                    'gender' => 'male'
                ],
                'no_active' => [
                    'title' => 'بانوان',
                    'id'    => "tab-content-2",
                    'gender' => 'female'
                ]
            ]
        )?>

        <div  class="!mt-10 flex flex-col md:flex-row gap-10 items-center md:items-start justify-center container md:pl-0 !max-w-[1560px] ">
            <div id="manualRanking" class="w-[100%]" data-gender="male">
                <?= $component->render_player_ranking_card($manualRankingSportHibal ,'رتبه بندی هی بال کشوری آقایان',"tab-content-1") ?>
            </div>
            <div id="DBRanking" class="w-[100%]" data-gender="male">
                <?= $component->render_player_ranking_card($rankingSportHibal,' رتبه بندی هی بال آقایان',"tab-content-1" ) ?>
            </div>
        </div>
        <div id="RankingSection" class="mb-5"></div>
        <div class="flex items-center justify-center w-full p-8 ">



                <div class="footer !mt-10 flex !justify-center">
                    <a href="<?= $ranking_page_url ?>" class="btn">
                        مشاهده رتبه بندی ها
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        <svg  width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg" class="absolute top-[10px] left-[-34px] ml-[.5em]"><path data-v-bce00166="" fill-rule="evenodd" clip-rule="evenodd" d="M7.55113 1.58363L8.00016 0.20166L8.44919 1.58363H9.90227L8.7267 2.43773L9.17573 3.81969L8.00016 2.96559L6.82459 3.81969L7.27362 2.43773L6.09805 1.58363H7.55113ZM5.8335 5.53499C5.8335 5.44295 5.90812 5.36833 6.00016 5.36833H10.0002C10.0922 5.36833 10.1668 5.44295 10.1668 5.53499V14.8683H11.1668V11.3683H14.0002C14.0922 11.3683 14.1668 11.4429 14.1668 11.535V14.8683H15.1668V11.535C15.1668 10.8907 14.6445 10.3683 14.0002 10.3683H11.1668V5.53499C11.1668 4.89066 10.6445 4.36833 10.0002 4.36833H6.00016C5.35583 4.36833 4.8335 4.89066 4.8335 5.53499V7.70166H2.00016C1.35583 7.70166 0.833496 8.224 0.833496 8.86833V14.8683H1.8335V8.86833C1.8335 8.77628 1.90812 8.70166 2.00016 8.70166H4.8335V14.8683H5.8335V5.53499Z" fill="var(--primary-white)"></path></svg>

                    </a>
                
        </div>
        </div>
    </section>
<?php endif; ?>

</div>
<script>
    // این شیء آدرس‌های مورد نیاز PHP را در اختیار جاوااسکریپت قرار می‌دهد-->
    let news_config = {
        ajax_url: '<?php echo admin_url("admin-ajax.php"); ?>',
        loading_url : '<?php echo AS_DIR_VIEW_URL."assets/images/loading.svg" ?>'
    }
    let config = {
        ajax_url: '<?php echo admin_url("admin-ajax.php"); ?>',
        is_home : 1,
        count    : '<?php echo $count ?>'
    }
</script>
<script src="<?= AS_URl_assets . '/js/jquery.min.js' ?>"></script>
<script src="<?= AS_URl_assets . '/js/swiper-bundle.min.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/general.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/share.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/player.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/main_home.js?v=1' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/modal.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/get_games_in_home.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/btn_ranking.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/loading.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/shortcodes/ranking.js' ?>"></script>