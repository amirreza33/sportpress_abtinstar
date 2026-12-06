
<?php
$numberFormatter = new \App\inc\NumberFormatter();
$component       = new \App\inc\Frontend\Components\Component();
$news_component  = new \App\inc\Frontend\Components\NewsComponent();
$ranking_component  = new \App\inc\Frontend\Components\RankingComponent();
$banner_component  = new \App\inc\Frontend\Components\BannerComponent();
$product_component  = new \App\inc\Frontend\Components\ProductComponent();
$video_component  = new \App\inc\Frontend\Components\VideoComponent();
$game_component  = new \App\inc\Frontend\Components\GameComponent(new \App\inc\Status\GameStatus());
$comparison_component  = new \App\inc\Frontend\Components\PlayerComparisonComponent();

$controllerVideo = new \App\controller\videosController();
$videos     = $controllerVideo->index(1)['videos'];

$matchGamesController = new \App\controller\matchGamesController();
$initial_games = $matchGamesController->getUpcomingGames(get_option('future_days', 3),1);

$controllerNews = new \App\controller\newsController();
$news           = $controllerNews->get_news('all',4,'_show_on_home','full');
$news_feature           = $controllerNews->get_news('all',4,'_show_in_featured_news','full');

$controllerRanking = new \App\controller\rankingController();
$count = 8;
$manualRankingSportHibal  = $controllerRanking->manual_ranking('sportHibal',$count,'male');
$manualRankingSportHibalU21  = $controllerRanking->manual_ranking('sportHibal',$count,'male','u21');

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

$homePageController = new \App\controller\HomePage();
$homePageSections = $homePageController->getHomePageSections();
$bannerInfo       = $homePageController->banner();

$matchFilterCards = [
    [
        'title' => 'نتایج مسابقات هیبال آقایان',
        'url'   => home_url('/matches/?page_num=1&category=sportHibal&gender=54&competition_type=70'),
    ],
    [
        'title' => 'نتایج مسابقات هیبال بانوان',
        'url'   => home_url('/matches/?page_num=1&category=sportHibal&gender=55&competition_type=70'),
    ],
    [
        'title' => 'نتایج مسابقات پاکت آقایان',
        'url'   => home_url('/matches/?page_num=1&category=pocket&gender=54&competition_type=70'),
    ],
    [
        'title' => 'نتایج مسابقات پاکت بانوان',
        'url'   => home_url('/matches/?page_num=1&category=pocket&gender=55&competition_type=70'),
    ],
    [
        'title' => 'نتایج مسابقات اسنوکر آقایان',
        'url'   => home_url('/matches/?page_num=1&category=sportSnooker&gender=54&competition_type=70'),
    ],
    [
        'title' => 'نتایج مسابقات اسنوکر بانوان',
        'url'   => home_url('/matches/?page_num=1&category=sportSnooker&gender=55&competition_type=70'),
    ],
];

?>
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<!-- با CDN -->
<link rel="stylesheet" href="<?= AS_URl_assets . '/css/swiper-bundle.min.css' ?>" />
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/general.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/main_home.css?v=' . filemtime(AS_DIR_VIEW . 'assets/css/shortcodes/main_home.css') ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/banner.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/products.css?v=' . time() ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/gallery_live.css?v=' . time() ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/responsive.css' ?>">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/ranking.css' ?>">

<div class=" ">
    <section class="main-match-filter-cards container !w-[92%] md:!w-[100%] !max-w-[1560px] mx-auto mt-6" aria-label="دسته‌بندی نتایج مسابقات">
        <div class="main-match-filter-cards__grid">
            <?php foreach ($matchFilterCards as $card):
            ?>
                <a class="main-match-filter-card" href="<?= esc_url($card['url']) ?>">
                    <div class="main-match-filter-card__image">
                        <img src="https://billiardscore.com/wp-content/uploads/2026/11/%D8%B9%DA%A9%D8%B3-%D8%B1%D8%B3%D9%85%DB%8C-%D9%85%D8%B3%D8%A7%D8%A8%D9%82%D8%A7%D8%AA-scaled.webp" alt="<?= esc_attr($card['title']) ?>" loading="lazy">
                    </div>
                    <div class="main-match-filter-card__body">
                        <h3 style="font-size: 16px !important;"><?= esc_html($card['title']) ?></h3>
                        <span class="main-match-filter-card__button">دیدن نتایج مسابقات</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php if(!empty($news_feature)) : ?>
        <section class="mb-5 container !w-[92%]  md:!w-[100%] !bg-[var(--box)] !max-w-[1560px] !p-0 !mt-10 container !max-w-[1560px] !px-0  !rounded-2xl mx-auto
        !border !pt-0 !border-neutral-700/80 shadow-2xl shadow-black/50 !overflow-hidden">

                <!-- نوار بالای باکس برای مشخص شدن مرزش -->
                <?= $component->render_top_accent_bar() ?>
            <div class="frame">
               <?= $component->render_home_section_header($homePageSections['featured_news'],'خبرهای ویژه','اخبار و اعلامیه‌های ویژه مسابقات بیلیارد') ?>
                <?= $news_component->render_featured_news_section([
                     'news' => $news_feature
               ]) ?>

            </div>
        </section>
    <?php endif; ?>
    <?php echo $banner_component->render($bannerInfo); ?>

    <?php include 'components/modal-player.php'; ?>
    <?php if(!empty($news)) : ?>
    <div class="mb-5 container !w-[92%]  md:!w-[100%] !bg-[var(--box)] !max-w-[1560px] !p-0 !mt-10 container !max-w-[1560px] !px-0  !rounded-2xl mx-auto
        !border !pt-0 !border-neutral-700/80 shadow-2xl shadow-black/50 !overflow-hidden">

        <!-- نوار بالای باکس برای مشخص شدن مرزش -->
        <?= $component->render_top_accent_bar() ?>
            <div class="frame">

                <?= $component->render_home_section_header($homePageSections['important_news'],'خبرهای مهم','تازه‌ترین اخبار و اعلامیه‌های مسابقات بیلیارد') ?>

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
                                            <?= $news_component->render_category_and_time([
                                                'category' => $item->categoryName ?? '',
                                                'time_ago' => $item->time_ago ?? ''
                                            ]) ?>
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

        <section class="">
            <div class="mb-5 container !w-[92%]  md:!w-[100%] !bg-[var(--box)] !max-w-[1560px] !p-0 !mt-10 container !max-w-[1560px] !px-0  !rounded-2xl mx-auto
        !border !pt-0 !border-neutral-700/80 shadow-2xl shadow-black/50 !overflow-hidden">

                <!-- نوار بالای باکس برای مشخص شدن مرزش -->
                <?= $component->render_top_accent_bar() ?>
                <div class="frame">
                    <?= $component->render_home_section_header($homePageSections['upcoming_games'],'بازی‌های پیش‌رو', 'مسابقات زنده‌ی پیش‌ رو با بازیکنان آماده‌ی رقابت') ?>
                    <!-- اسلایدر Swiper -->
                    <div class="swiper mySwiper w-full h-auto">
                        <div class="swiper-wrapper !w-[100%]" id="matches-wrapper">
                            <?php
                            if (!empty($initial_games)):
                                echo $game_component->render_list([
                                    'games'   => $initial_games,
                                    'is_home' => true
                                ]);
                            endif;
                            ?>
                        </div>
                        <!-- دکمه‌های قبلی و بعدی -->
                        <div class="swiper-button-next bg-[var(--surface-section)] rounded-full text-[var(--primary-red)] !w-10 !h-10 after:text-lg"></div>
                        <div class="swiper-button-prev bg-[var(--surface-btn)] rounded-full text-[var(--primary-red)] !w-10 !h-10 after:text-lg"></div>
                    </div>
                    <!-- Match Cards Container -->

                    <div class="footer !mt-10 flex !justify-center">
                        <a href="<?php echo  $matches_page_url ?>" class="btn bg-[#CA0000]">
                            مشاهده مسابقات
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="19" y1="12" x2="5" y2="12"></line>
                                <polyline points="12 19 5 12 12 5"></polyline>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

    <?php endif; ?>

    <?php if (!empty($products)){ ?>

        <div class="!mt-10 container !max-w-[1560px] !px-0  !rounded-2xl mx-auto
        !border !pt-0 !border-neutral-700/80 shadow-2xl shadow-black/50 !overflow-hidden">

            <!-- نوار بالای باکس برای مشخص شدن مرزش -->
                <?= $component->render_top_accent_bar() ?>
                <div class="frame mb-8 pb-6 border-b border-neutral-700/80">
                    <?= $component->render_home_section_header($homePageSections['shop_section'],'فروشگاه بیلیارد','تجهیزات اصل بیلیارد، انتخاب بازیکنان حرفه‌ای') ?>
                    <!-- Section Title -->

                    <div class="swiper swiperShop w-full h-auto" >
                        <?= $product_component->render_products_slider([
                                'products' => $products
                        ]) ?>
                    </div>

                    <!-- Match Cards Container -->


                    <!-- View All Button -->
                    <div class="footer !mt-10 flex !justify-center">
                        <?= $component->render_btn([
                              'link'  => $shop_link,
                              'label' => 'مشاهده محصولات'
                        ]) ?>
                    </div>
                </div>
            </div>

    <?php } ?>

    <?php if(!empty($videos)): ?>
            <div class="!mt-10 score-play container !max-w-[1560px] !px-0  !rounded-2xl mx-auto
        !border !pt-0 !border-neutral-700/80 shadow-2xl shadow-black/50 !overflow-hidden">
                <!-- نوار بالای باکس برای مشخص شدن مرزش -->
                <?= $component->render_top_accent_bar() ?>
            <div class="frame">
                <?= $component->render_home_section_header($homePageSections['videos'],'بیلیارد اسکور پلی','تجهیزات اصل بیلیارد، انتخاب بازیکنان حرفه‌ای') ?>

                <div class="swiper swiper-video" >
                    <div class="swiper-wrapper " id="wrapper-videos">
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
                        <?php echo $video_component->render_slider([
                                'videos' => $videos
                        ])?>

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

            <section class="!max-w-[1560px] container mx-auto !px-0 !mt-20 !py-0 !mt-10 container !max-w-[1560px] !px-0  !rounded-2xl mx-auto
        !border !pt-0 !border-neutral-700/80 shadow-2xl shadow-black/50 !overflow-hidden">
                    <!-- نوار بالای باکس برای مشخص شدن مرزش -->
                    <?= $component->render_top_accent_bar() ?>

                    <div class="frame">
                        <?= $component->render_home_section_header($homePageSections['player_comparison'],'مقایسه بازیکنان','انتخاب کن و نتیجه رو در لحظه ببین') ?>
                        <?php  $comparison_component->render_header(); ?>
                        <div id="compare-players" class=" !w-full  grid grid-cols-2 justify-content-center !mt-15 md:mt-auto  md:flex items-center justify-center md:w-full content-wrapper md:flex-row">

                            <div class="order-1 md:!order-1  change-player-right cursor-pointer light change-player-container-parent" data-dir="right" data-id="1">
                                <div class="items-center justify-center md:items-start md:justify-between md:text-left player-container flex flex-col gap-2">
                                    <?= $comparison_component->render_player_card([
                                        'player' => $cmp_home_player_right['player_info']
                                    ]) ?>
                                </div>
                            </div>

                            <table class="mt-5 md:!m-9 col-span-2 order-3 md:!order-2 comparison-table text-center !border-none !border-collapse !w-[90%] !mx-auto  md:mx-20 !text-[var(--primary-white)]">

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
                                <div class="items-center justify-center md:items-end md:justify-between md:text-left player-container flex flex-col gap-2">
                                    <?= $comparison_component->render_player_card([
                                         'player' => $cmp_home_player_left['player_info']
                                    ]) ?>
                                </div>
                            </div>

                        </div>
                    </div>

            </section>

    <?php endif; ?>

    <?php if (!empty($manualRankingSportHibal) || !empty($rankingDB) || !empty($manualRankingSportHibalU21)) : ?>
        <section class="mb-5 container !w-[92%]  md:!w-[100%] !bg-[var(--box)] !max-w-[1560px] !p-0 !mt-10 container !max-w-[1560px] !px-0  !rounded-2xl mx-auto
        !border !pt-0 !border-neutral-700/80 shadow-2xl shadow-black/50 !overflow-hidden">

            <!-- نوار بالای باکس برای مشخص شدن مرزش -->
            <?= $component->render_top_accent_bar() ?>
            <div class="frame">
                <?= $component->render_home_section_header($homePageSections['player_ranking'],'رتبه‌بندی بازیکنان','برترین بازیکنان بیلیارد بر اساس امتیاز و عملکرد') ?>


<!--                --><?php //= $ranking_component->render_ranking_tabs(
//                    [
//                        'active' => [
//                            'title' => ' آقایان',
//                            'id'    => "tab-content-1",
//                            'gender' => 'male'
//                        ],
//                        'no_active' => [
//                            'title' => 'بانوان',
//                            'id'    => "tab-content-2",
//                            'gender' => 'female'
//                        ]
//                    ]
//                )?>
                <?= $ranking_component->render_tabs( [
                    'active_tab'   => [ 'id' => 'tab-content-1', 'gender' => 'male', 'title' => 'مردان' ],
                    'inactive_tab' => [ 'id' => 'tab-content-2', 'gender' => 'female', 'title' => 'بانوان' ],
                    'class'        => 'my-4',
                ] ); ?>

                <div  class="!mt-10 flex flex-col md:flex-row gap-10 items-center md:items-start justify-center container !px-0 md:pl-0 !max-w-[1560px] ">
                    <div id="manualRanking" class="w-[100%]" data-gender="male">
                        <?= $ranking_component->render_player_ranking_list([
                            'ranking' => $manualRankingSportHibal,
                            'title'   => 'رتبه بندی هی بال کشوری آقایان',
                            'id'      => "tab-content-1"
                        ]) ?>
                    </div>
                    <div id="DBRanking" class="w-[100%]" data-gender="male">
                        <?= $ranking_component->render_player_ranking_list([
                            'ranking' => $rankingSportHibal,
                            'title'   => ' رتبه بندی هی بال آقایان',
                            'id'      => "tab-content-1"
                        ]) ?>

                    </div>
                    <div id="manualRankingU21" class="w-[100%]" data-gender="male">
                        <?= $ranking_component->render_player_ranking_list([
                                'ranking' => $manualRankingSportHibalU21,
                                'title'   => ' رتبه بندی هی بال آقایان زیر 21 سال',
                                'id'      => "tab-content-1"
                        ]) ?>
                    </div>
                </div>
                <div id="RankingSection" class="mb-5"></div>
                <div class="flex items-center justify-center w-full p-8 ">
                    <div class="footer !mt-10 flex !justify-center">
                        <?= $component->render_btn([
                            'link'  => $ranking_page_url,
                            'label' => 'مشاهده رتبه بندی ها'
                        ]) ?>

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
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/get_products_in_home.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/get_videos_in_home.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/btn_ranking.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/custom/loading.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/shortcodes/ranking.js' ?>"></script>
