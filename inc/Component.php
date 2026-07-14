<?php

namespace App\inc;

class Component
{
    /**
     * Escape کردن متن قبل از چاپ در HTML (جلوگیری از XSS)
     */
    public static function escape( string $text ): string {
        return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
    }
    public function category_and_time( string $category, string $time , string $categoryColor = 'var(--primary-red)', string $color='var(--primary-white)',$opacity = 50,$flex = 'flex-col'): void {
        ?>
        <!--        <p class="text-sm flex --><?php //= $flex ?><!-- md:flex-row items-start  md:items-center !mb-3">-->
        <p class="text-sm  flex !items-center !mb-3">
            <span class="m-0 md:mr-2 px-2 !text-[12px] text-[<?= $categoryColor ?>] font-normal"><?php echo self::escape( $category ); ?></span>
            <!--            <span class="--><?php //if ($flex != 'flex'){ ?><!-- hidden --><?php //} else{ ?><!-- inline-block --><?php //}  ?><!-- md:inline-block w-[2px] h-3 bg-[--><?php //= $color ?><!--] opacity---><?php //= $opacity ?><!--"></span>-->
            <span class="inline-block w-[2px] h-3 bg-[<?= $color ?>] opacity-<?= $opacity ?>"></span>
            <span class="!font-bold p-0 !text-[12px] text-[<?= $color ?>] font-bold font-light opacity-<?= $opacity ?> px-2"><?php echo self::escape( $time ); ?></span>
        </p>
        <?php
    }

    public function category_and_time_news(
        string $category,
        string $time,
        string $categoryColor = 'var(--primary-red)',
        string $color = 'var(--primary-white)',
               $opacity = 50
    ): void {
        $opacityDecimal = $opacity / 100;
        ?>
        <div class="text-sm flex flex-row md:items-center !mb-3 w-full">

            <!-- بخش دسته‌بندی: اجازه دو خط شدن با line-clamp-2 -->
            <span class="block md:inline-block line-clamp-2 leading-tight mb-1 md:mb-0 md:mr-2 px-2 text-[<?= $categoryColor ?>] font-normal"
                  style="max-width: 80%;">
            <?php echo self::escape($category); ?>
        </span>

            <!-- جداکننده: فقط در حالت دسکتاپ که همه در یک خط هستند نمایش داده می‌شود -->
            <span class="inline-block w-[2px] h-3 mx-1"
                  style="background-color: <?= $color ?>; opacity: <?= $opacityDecimal ?>;">
        </span>

            <!-- بخش زمان: همیشه در یک خط باقی می‌ماند تا چیدمان حفظ شود -->
            <span class="whitespace-nowrap text-[<?= $color ?>] font-light"
                  style="opacity: <?= $opacityDecimal ?>;">
            <?php echo self::escape($time); ?>
        </span>

        </div>
        <?php
    }


    public function render_category_features($news,$class='container !w-[92%] mx-auto md:!w-[100%]  md:!h-[507px] !max-w-[1560px] !p-0 rounded-none md:rounded-lg !mt-10')
    { ?>

        <div class="md:!h-[507px] <?= $class ?>">
            <div class="flex flex-col-reverse !h-full md:flex-row w-[100%] gap-4 md:gap-1 mt-4">

                <!-- بخش کناری (3 خبر کوچک) -->
                <!-- flex-1 باعث می‌شود این بخش تمام فضای خالی را پر کند -->
                <div class="!w-[100%] md:!w-[35%] flex flex-col gap-4 md:gap-3 rounded-lg overflow-hidden h-full">
                    <?php
                    // اصلاح حلقه: از 0 تا تعداد کل اخبار (به جز اولی که بزرگ است)
                    // اگر می‌خواهید دقیقاً 3 تا باشد، min(3, count($news) - 1) را چک کنید
                    $limit = min(3, count($news) - 1);
                    for($i = 1; $i <= $limit; $i++){
                        ?>
                        <a href="<?= $news[$i]->url ?>" class="flex w-full !h-[110px]  md:!h-[32%] !rounded-lg !overflow-hidden">
                            <!-- هدر: flex-1 باعث می‌شود متن‌ها ارتفاع را پر کنند -->
                            <div class="w-[60%] md:w-[50%] !bg-[var(--surface-box)] flex flex-col !text-black justify-between !text-4 !px-[12px] h-full">
                                <h4 class="!text-[var(--primary-white)] !mt-[14px] md:!mt-auto !text-[13px] md:!text-[16px] line-clamp-2"><?= $news[$i]->post_title ?? '' ?></h4>
                                <div class="text-xs mt-auto">
                                    <?= $this->category_and_time($news[$i]->categoryName ?? '', $news[$i]->time_ago ?? '','var(--primary-red)', 'var(--primary-white)', 50,'flex') ?>
                                </div>
                            </div>

                            <!-- عکس: object-cover باعث می‌شود عکس دفرمه نشود و کادر را پر کند -->
                            <div class="w-[40%] md:w-[50%] !h-[192px] md:!h-full ">
                                <img class="w-auto !h-full object-cover !rounded-lg !rounded-r-none"
                                     src="<?= $news[$i]->thumbnail_url ?? '' ?>"
                                     alt="<?= $news[$i]->post_title ?? '' ?>">
                            </div>
                        </a>

                    <?php } ?>
                </div>

                <!-- بخش اصلی (عکس بزرگ) -->
                <?php if (!empty($news)) : ?>
                    <a href="<?= $news[0]->url ?>" class="!h-[192px] md:!h-full  relative !w-[100%] md:!w-[65%] mb-2 rounded-lg overflow-hidden">
                        <img src="<?= $news[0]->thumbnail_url ?? '' ?>"
                             alt="<?= $news[0]->post_title ?? '' ?>"
                             class="w-full h-full object-cover block">

                        <!-- متن روی عکس -->
                        <div class="absolute bottom-0 md:bottom-1 right-[5%] md:left-[5%] !text-[var(--primary-white)] z-10 pb-0 md:p-2 ">
                            <h3 class="text-lg md:text-xl font-bold line-clamp-2"><?= $news[0]->post_title ?? '' ?></h3>
                            <div class="text-xs mt-1">
                                <?= $this->category_and_time($news[0]->categoryName ?? '', $news[0]->time_ago ?? '', 'var(--primary-white)', 'var(--primary-white)') ?>
                            </div>
                        </div>
                    </a>
                <?php endif; ?>
            </div>
        </div>

    <?php }

    public function render_banner()
    {
        $shopLink = esc_url(get_option('shop_link'));
        ?>
        <div class=" container !mb-15 !w-[92%] !p-0 mx-auto md:!w-[100%] !max-w-[1560px] !mt-10">
            <div class="bm-banner" >
                <div class="bm-banner__felt"></div>
                <div class="bm-banner__rail"></div>
                <div class="bm-banner__rail !top-0"></div>

                <!-- لنگر ثابت برندینگ: کوچک، ساکت، بدون رقابت با صحنه -->
                <div class="bm-banner__brand-anchor">
                    <img src="<?= AS_DIR_VIEW_URL.'assets/images/logo-market.png' ?>" alt="بیلیارد مارکت" />
                </div>

                <div class="bm-banner__inner">

                    <div class="bm-banner__text">
                        <span class="bm-banner__eyebrow">فروشگاه تخصصی تجهیزات بیلیارد</span>
                        <h3 class="bm-banner__title">بیلیارد <span>مارکت</span></h3>
                        <div class="bm-banner__rule"></div>
                        <p class="bm-banner__tagline">خرید با آرامش، از اولین ضربه تا آخرین برک</p>
                        <a class="bm-banner__cta" href="<?= $shopLink ?>" aria-label="ورود به سایت بیلیارد مارکت">
                            <div class="flex relative items-center">
                                مشاهده فروشگاه
                                <svg viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8.9374 0.316031L15.7175 7.26868C15.8202 7.37402 15.8932 7.48814 15.9363 7.61104C15.9788 7.73394 16 7.86562 16 8.00608C16 8.14653 15.9788 8.27821 15.9363 8.40111C15.8932 8.52401 15.8202 8.63814 15.7175 8.74348L8.9374 15.6961C8.74906 15.8893 8.51381 15.9904 8.23165 15.9995C7.94881 16.0079 7.70466 15.9068 7.4992 15.6961C7.29374 15.503 7.18656 15.2618 7.17766 14.9724C7.16944 14.6824 7.26806 14.432 7.47352 14.2213L12.5072 9.05951L1.02729 9.05951C0.736223 9.05951 0.492072 8.95873 0.294832 8.75718C0.0982774 8.55492 -6.56061e-07 8.30455 -6.81507e-07 8.00608C-7.06953e-07 7.70761 0.0982773 7.45759 0.294831 7.25604C0.492071 7.05378 0.736222 6.95265 1.02729 6.95265L12.5072 6.95265L7.47351 1.79083C7.28518 1.59771 7.18656 1.3519 7.17766 1.05343C7.16944 0.75496 7.26806 0.50916 7.47351 0.316031C7.66185 0.105345 7.90155 7.26007e-07 8.19262 6.99914e-07C8.48368 6.7382e-07 8.73194 0.105344 8.9374 0.316031Z" fill="currentColor"></path>
                                </svg>
                            </div>
                        </a>
                    </div>

                    <div class="bm-banner__scene hidden md:block">
                        <svg viewBox="0 0 640 236" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
                            <defs>
                                <clipPath id="bm-cueball-clip">
                                    <circle cx="120" cy="150" r="40"/>
                                </clipPath>
                                <radialGradient id="bm-cue-grad" cx="35%" cy="30%" r="75%">
                                    <stop offset="0%" stop-color="#ffffff"/>
                                    <stop offset="55%" stop-color="#e4e4e4"/>
                                    <stop offset="100%" stop-color="#a9a9a9"/>
                                </radialGradient>
                                <radialGradient id="bm-red-grad" cx="35%" cy="30%" r="75%">
                                    <stop offset="0%" stop-color="#ff4d4d"/>
                                    <stop offset="55%" stop-color="#d40000"/>
                                    <stop offset="100%" stop-color="#7a0000"/>
                                </radialGradient>
                                <linearGradient id="bm-cue-stick" x1="0%" y1="100%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="#4a2b12"/>
                                    <stop offset="45%" stop-color="#a9702f"/>
                                    <stop offset="80%" stop-color="#e9c48a"/>
                                    <stop offset="100%" stop-color="#f6e6c9"/>
                                </linearGradient>
                                <filter id="bm-soft-shadow" x="-50%" y="-50%" width="200%" height="200%">
                                    <feGaussianBlur stdDeviation="4"/>
                                </filter>
                            </defs>

                            <rect x="-40" y="150" width="330" height="12" rx="6"
                                  fill="url(#bm-cue-stick)"
                                  transform="rotate(-18 -40 150)"/>

                            <ellipse cx="120" cy="180" rx="46" ry="10" fill="#000" opacity="0.45" filter="url(#bm-soft-shadow)"/>
                            <ellipse cx="330" cy="150" rx="28" ry="7" fill="#000" opacity="0.4" filter="url(#bm-soft-shadow)"/>

                            <g stroke="#ffffff" stroke-opacity="0.25" stroke-width="3" stroke-linecap="round" fill="none">
                                <path d="M175 158 L 240 152"/>
                                <path d="M180 168 L 235 163" stroke-opacity="0.15"/>
                            </g>
                            <g stroke="var(--primary-red)" stroke-opacity="0.35" stroke-width="3" stroke-linecap="round" fill="none">
                                <path d="M365 148 L 420 143"/>
                                <path d="M368 158 L 415 154" stroke-opacity="0.2"/>
                            </g>

                            <!-- توپ سفید = خودِ لوگوی برند -->
                            <g class="bm-banner__cueball">
                                <circle cx="120" cy="150" r="46" fill="url(#bm-cue-grad)" />
                                <image href="<?= AS_DIR_VIEW_URL.'assets/images/logo-market.png' ?>"
                                       x="80" y="110" width="80" height="80"
                                       clip-path="url(#bm-cueball-clip)"
                                       preserveAspectRatio="xMidYMid slice"/>
                                <circle cx="120" cy="150" r="46" fill="none" stroke="#fff" stroke-opacity="0.5" stroke-width="1.5"/>
                                <ellipse cx="104" cy="132" rx="13" ry="8" fill="#ffffff" opacity="0.55"/>
                            </g>

                            <g class="bm-banner__redball">
                                <circle cx="330" cy="150" r="30" fill="url(#bm-red-grad)"/>
                                <circle cx="330" cy="150" r="30" fill="none" stroke="#fff" stroke-opacity="0.15" stroke-width="1"/>
                                <ellipse cx="319" cy="138" rx="9" ry="6" fill="#ffffff" opacity="0.7"/>
                            </g>
                        </svg>
                    </div>

                </div>
            </div>
        </div>

        <style>
            .match-name{ text-align:right; font-size:12.5px; color:var(--muted); margin-bottom:10px; }
            .bm-banner__brand-anchor{
                position: absolute;
                top: 18px;
                right: 18px;
                z-index: 6;
                width: 34px;
                height: 34px;
                border-radius: 50%;
                overflow: hidden;
                opacity: 0.85;
                border: 1px solid rgba(255,255,255,0.15);
                box-shadow: 0 4px 10px -4px rgba(0,0,0,0.6);
            }
            .bm-banner__brand-anchor img{
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }
        </style>



        <style>
            :root{
                --primary-red:#d40000;
                --primary-white:#f4f4f2;
                --surface-box:#161616;
                --surface-section:#0a0a0a;
                --page-bg:#242422;
            }
            *{box-sizing:border-box;}
            body{
                background:var(--page-bg);
                font-family:'Vazirmatn','Segoe UI',Tahoma,sans-serif;
                padding:40px 20px;
                margin:0;
                color:var(--primary-white);
            }
            h2.variant-label{
                color:var(--primary-white);
                opacity:0.8;
                font-size:15px;
                font-weight:600;
                margin:0 0 14px 0;
                padding-right:6px;
                border-right:3px solid var(--primary-red);
            }
            .wrapper{max-width:1180px;margin:0 auto;}
            .block{margin-bottom:56px;}

            /* ===================== بنر پایه ===================== */
            .bm-banner{
                position: relative;
                display: block;
                overflow: hidden;
                width: 100%;
                border-radius: 14px;
                background:
                        radial-gradient(60% 140% at 8% 20%, rgba(255,255,255,0.05) 0%, transparent 55%),
                        radial-gradient(50% 120% at 96% 85%, rgba(202,0,0,0.16) 0%, transparent 60%),
                        linear-gradient(120deg, #0a0a0a 0%, var(--surface-box) 45%, var(--surface-section) 100%);
                border: 1px solid rgba(255,255,255,0.06);
                box-shadow: 0 20px 50px -20px rgba(0,0,0,0.6);
                text-decoration: none;
                isolation: isolate;
            }

            .bm-banner__felt{
                position: absolute;
                inset: 0;
                background: repeating-linear-gradient(115deg, rgba(255,255,255,0.012) 0 2px, transparent 2px 6px);
                pointer-events: none;
            }

            .bm-banner__rail{
                position: absolute;
                right: 0; left: 0; bottom: 0;
                height: 6px;
                background: linear-gradient(90deg, transparent, rgba(202,0,0,0.55), transparent);
                opacity: 0.8;
            }

            .bm-banner__inner{
                position: relative;
                display: flex;
                align-items: center;
                min-height: 236px;
                z-index: 2;
                padding: 0 44px 0 0;
                gap: 12px;
            }

            .bm-banner__text{
                flex: 0 0 auto;
                width: 40%;
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
                min-width: 0;
            }

            .bm-banner__eyebrow{
                display: inline-flex;
                align-items: center;
                gap: 8px;
                font-size: 13px;
                letter-spacing: 0.3px;
                color: var(--primary-white);
                opacity: 0.6;
            }

            .bm-banner__eyebrow::before{
                content: "";
                width: 7px;
                height: 7px;
                border-radius: 50%;
                background: var(--primary-red);
                box-shadow: 0 0 8px var(--primary-red);
                flex-shrink: 0;
            }

            .bm-banner__title{
                font-weight: 800;
                font-size: clamp(22px, 3vw, 40px);
                line-height: 1.25;
                color: var(--primary-white);
                margin: 0;
            }

            .bm-banner__title span{ color: var(--primary-red); }

            .bm-banner__rule{
                width: 46px;
                height: 3px;
                border-radius: 3px;
                background: var(--primary-red);
                margin: 2px 0 4px;
            }

            .bm-banner__tagline{
                font-size: clamp(13px, 1.3vw, 16px);
                color: var(--primary-white);
                opacity: 0.65;
                margin: 0;
            }

            .bm-banner__cta{
                margin-top: 10px;
                display: inline-flex;
                align-items: center;
                padding: 8px 8px 8px 16px;
                border-radius: 6px;
                background: var(--primary-red);
                color: var(--primary-white);
                font-weight: 600;
                font-size: 15px;
                transition: transform 0.35s ease, box-shadow 0.35s ease;
                white-space: nowrap;
            }

            .bm-banner:hover .bm-banner__cta{
                transform: translateX(-4px);
                box-shadow: 0 10px 25px -8px var(--primary-red);
            }

            .bm-banner__cta svg{
                width: 12px;
                height: 12px;
                margin-right: 8px;
                transform: rotate(180deg);
                flex-shrink: 0;
            }

            .bm-banner__scene{
                flex: 1 1 auto;
                position: relative;
                height: 236px;
                min-width: 0;
                -webkit-mask-image: linear-gradient(to left, transparent 0%, black 18%);
                mask-image: linear-gradient(to left, transparent 0%, black 18%);
            }

            .bm-banner__scene svg{
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
            }

            .bm-banner__cueball{ transition: transform 0.6s ease; }
            .bm-banner:hover .bm-banner__cueball{ transform: translateX(6px); }

            .bm-banner__redball{
                animation: bm-roll 2.6s ease-in-out infinite;
                transform-origin: center;
            }

            @keyframes bm-roll{
                0%, 100%{ transform: translateX(0) rotate(0deg); }
                50%{ transform: translateX(10px) rotate(25deg); }
            }

            @media (prefers-reduced-motion: reduce){
                .bm-banner__redball{ animation: none; }
            }

            /* ===================== لوگوی نمونه ===================== */
            .sample-logo{
                width:64px; height:64px; border-radius:50%;
                background:radial-gradient(circle at 35% 30%, #2a2a2a, #0d0d0d 70%);
                border:2px solid var(--primary-red);
                display:flex; align-items:center; justify-content:center;
                flex-shrink:0;
            }
            .sample-logo svg{width:36px;height:36px;}

            /* Variant 1: badge کنج بالا-راست */
            .v1 .logo-slot{
                position:absolute; top:16px; right:16px; z-index:5;
                transform:rotate(-6deg);
            }
            .v1 .logo-slot .sample-logo{ box-shadow:0 8px 20px -6px rgba(0,0,0,0.7); }

            /* Variant 2: لوگو کنار متن */
            .v2 .logo-lockup{
                display:flex; align-items:center; gap:12px; margin-bottom:4px;
            }
            .v2 .logo-lockup .sample-logo{ width:48px; height:48px; }
            .v2 .logo-lockup .sample-logo svg{ width:26px; height:26px; }
            .v2 .logo-lockup span{ font-size:13px; font-weight:600; opacity:0.55; letter-spacing:0.5px; }

            /* Variant 3: مدال روی خط اتصال */
            .v3 .logo-slot{
                position:absolute; top:50%; left:41%; transform:translate(-50%,-50%);
                z-index:6;
            }
            .v3 .logo-slot .bm-banner__logo{
                width:84px; height:84px;
                border-radius:50%;
                border:3px solid var(--primary-red);
                box-shadow:0 0 0 6px var(--surface-section), 0 10px 30px -8px rgba(0,0,0,0.8);
                object-fit: cover;
            }

            /* Variant 4: واترمارک کم‌رنگ */
            .v4 .logo-slot{
                position:absolute; bottom:10px; left:16px; z-index:4; opacity:0.5;
            }
            .v4 .logo-slot .sample-logo{ width:52px; height:52px; border-color:rgba(212,0,0,0.5); }

            /* لنگر برندینگ ثابت */
            .bm-banner__brand-anchor{
                position: absolute;
                top: 18px;
                right: 18px;
                z-index: 6;
                width: 34px;
                height: 34px;
                border-radius: 50%;
                overflow: hidden;
                opacity: 0.85;
                border: 1px solid rgba(255,255,255,0.15);
                box-shadow: 0 4px 10px -4px rgba(0,0,0,0.6);
            }
            .bm-banner__brand-anchor img{
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }

            /* ===================== ریسپانسیو: تبلت ===================== */
            @media (max-width: 860px){
                .bm-banner__inner{
                    flex-direction: column-reverse;
                    min-height: unset;
                    padding: 28px 20px 22px;
                    gap: 18px;
                }
                .bm-banner__text{
                    width: 100%;
                    align-items: center;
                    text-align: center;
                }
                .bm-banner__scene{
                    width: 100%;
                    height: 170px;
                    -webkit-mask-image: none;
                    mask-image: none;
                }

                /* روی موبایل، مدال وسط (v3) خیلی وسط صحنه بماند نه بین متن/صحنه */
                .v3 .logo-slot{
                    top: 14px;
                    left: 50%;
                    transform: translateX(-50%);
                }
                .v3 .logo-slot .bm-banner__logo{
                    width: 64px;
                    height: 64px;
                }

                .v1 .logo-slot{ top: 12px; right: 12px; }
                .v1 .logo-slot .sample-logo{ width: 52px; height: 52px; }
                .v1 .logo-slot .sample-logo svg{ width: 30px; height: 30px; }

                .v4 .logo-slot{ bottom: 8px; left: 12px; }
                .v4 .logo-slot .sample-logo{ width: 44px; height: 44px; }

                .bm-banner__brand-anchor{
                    top: 12px;
                    right: 12px;
                    width: 30px;
                    height: 30px;
                }
            }

            /* ===================== ریسپانسیو: موبایل کوچک ===================== */
            @media (max-width: 480px){
                body{ padding: 24px 12px; }

                .bm-banner__inner{
                    padding: 22px 14px 18px;
                    gap: 14px;
                }
                .bm-banner__scene{ height: 130px; }

                .bm-banner__title{ font-size: 22px; }
                .bm-banner__tagline{ font-size: 13px; }
                .bm-banner__cta{
                    font-size: 13px;
                    padding: 7px 7px 7px 12px;
                }

                .v2 .logo-lockup{ justify-content: center; }
                .v2 .logo-lockup .sample-logo{ width: 40px; height: 40px; }

                .v3 .logo-slot .bm-banner__logo{ width: 52px; height: 52px; }

                .bm-banner__logo{
                    width: 90px !important;
                    height: 90px !important;
                }
            }
        </style>

    <?php }

    public function render_btn_ranking($data ,$class='')
    { ?>

        <div id="tab-container" class="<?= $class ?> flex items-center justify-around w-fit mx-auto !gap-1 rounded-md !p-2 !border !border-[var(--primary-red)]">

            <!-- المان اول: اضافه کردن کلاس tab-item برای مدیریت آسان -->
            <span data-target="<?= $data['active']['id'] ?>" data-gender="<?= $data['active']['gender'] ?? '' ?>" class="tab-item cursor-pointer !bg-[var(--primary-red)] !text-[var(--primary-white)] transition-all duration-300 font-bold !px-15 py-3 rounded-md whitespace-nowrap">
                <?= $data['active']['title'] ?>
            </span>

            <!-- المان دوم: اضافه کردن کلاس tab-item -->
            <span data-target="<?= $data['no_active']['id'] ?>" data-gender="<?= $data['no_active']['gender'] ?? '' ?>" class="tab-item cursor-pointer !text-[var(--primary-text)] !text-[var(--primary-white)] transition-all duration-300 font-bold !px-15 py-3 rounded-md whitespace-nowrap">
                <?= $data['no_active']['title'] ?>
            </span>

        </div>

    <?php }

    public function render_player_ranking_card($rankingDB , $title , $id , $class = '')
    {
        if (empty($rankingDB)) {
            return;
        }
        ob_start();
        ?>
        <section id="<?= $id.'_'.$class ?>" class="<?= $class ?> tab-content flex flex-col items-center justify-center w-full px-2 md:p-8 group dark  !text-[var(--primary-white)]">
            <div class="!w-[98%] md:!w-[100%] mx-auto max-w-[1560px] w-full flex flex-col">
                <div class="flex flex-col-reverse md:flex-row !justify-center gap-8">
                    <div class="w-[100%] flex flex-col wrapper xl:grid grid-cols-[repeat(auto-fit,minmax(250px,1fr))] xl:gap-4">
                        <div class="table-wrapper">
                            <div  id="world_rankings" class="flex flex-col items-center scroll-m-14 table w-full">
                                <div class="flex flex-col items-center justify-between w-full mb-[38px] heading-wrapper">
                                    <!--                                        <div class="h-[62px] w-full !mb-4 flex justify-center">-->
                                    <!---->
                                    <!--                                        </div>-->
                                    <div class="flex items-center  !mb-5 justify-between w-full h-[32px]">
                                        <h3  class="!font-bold">
                                            <?= $title ?>
                                        </h3>

                                        <span  class="p-2 border rounded" aria-label="button" >
                                    <img width="16" class="" src="<?= AS_DIR_VIEW_URL.'/assets/images/mainHome/i-ffffff.svg' ?>" alt="icon">
                                </span>
                                    </div>
                                </div>
                                <div class="relative flex flex-col w-full !mt-9">
                                    <?php foreach($rankingDB as $i => $result){ ?>
                                        <?php foreach ($result as $item) :  ?>
                                            <a href="<?php echo $item['page_url'] ?? '#' ?>" class="mb-2">
                                                <section  class="flex h-[56px] w-full items-center rounded-[8px]  group relative player-rankings-card <?php if ($i===1){ ?> h-[80px] <?php } ?> dark bg-surface/elevation-high-dark">
                                                    <div  class="position-container overflow-hidden flex bg-gradient-to-t h-full w-[40px] rounded-tr-[8px] rounded-br-[8px] items-center justify-center relative bg-[var(--primary-pink)] <?php if ($i === 1){ ?> bg-black <?php } ?> ">
                                                        <p class="font-bold text-[var(--primary-white)] text-3xs">
                                                            <?= $i ?>
                                                        </p>
                                                    </div>
                                                    <div class="flex !items-center !justify-between w-full h-full bg-[var(--surface-section)] rounded-tl-[8px] rounded-bl-[8px] !pl-6">
                                                        <div class="flex w-1/2 items-center h-full gap-2 pl-2 player-details-wrapper">
                                                            <div  class=" !overflow-hidden !w-[100px] h-full <?php if ($i === 1){ ?> !h-[126.5%] md:!h-[142.5%]  md:!w-[114px] <?php } ?> self-end">
                                                                <img  src="<?= $item['avatar_url'] ?>" alt="<?= $item['name'] ?? '' ?>" class="object-contain w-full h-full m-auto" ></div>
                                                        </div>
                                                        <div  class="flex flex-col gap-0 text-center w-1/2">
                                                            <p class=" !font-bold tracking-wide  text-clear font-primary <?php if ($i === 1){ ?> !text-[16px] md:!text-[20px] <?php } ?>">
                                                                <?= $item['name'] ?? '' ?>
                                                            </p>
                                                        </div>

                                                    </div>
                                                </section>
                                            </a>
                                        <?php endforeach; ?>
                                    <?php } ?>
                                </div>
                                <div  class="flex items-center justify-center gap-5 pt-4 mt-4"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function render_season_stats()
    { ?>
        <div  class="flex flex-col items-center justify-center gap-4 mb-8 ">
            <svg  width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path data-v-501d6328="" fill-rule="evenodd" clip-rule="evenodd" d="M14.32 11.9L23.74 1.66002C24.1 1.27002 24.09 0.660017 23.71 0.290017C23.34 -0.0899828 22.73 -0.0999829 22.34 0.260017L12 9.77002L1.67002 0.260017C1.28002 -0.0999829 0.670017 -0.0899828 0.290017 0.290017C-0.0899828 0.670017 -0.0999829 1.27002 0.260017 1.66002L9.68002 11.9L0.720017 20.15C-0.209983 21 -0.239983 22.46 0.650017 23.35C1.54002 24.24 3.00002 24.21 3.85002 23.28L12 14.42L20.16 23.28C21.01 24.21 22.46 24.24 23.35 23.35C24.24 22.46 24.21 21 23.29 20.15L14.32 11.9ZM22.78 0.740017C22.91 0.610017 23.12 0.620017 23.25 0.740017C23.38 0.870017 23.38 1.07002 23.26 1.21002L13.84 11.45L12.48 10.2L22.78 0.740017ZM3.37002 22.84C2.77002 23.49 1.74002 23.51 1.11002 22.89C0.480017 22.26 0.510017 21.23 1.16002 20.63L5.00002 17.09L6.91002 18.99L3.37002 22.84ZM7.35002 18.51L5.48002 16.65L8.85002 13.56L10.44 15.15L7.35002 18.51ZM10.88 14.67L9.33002 13.11L10.13 12.38L11.56 13.94L10.88 14.67ZM12.45 13.94L12 13.46L10.61 11.94L10.16 11.46L0.740017 1.22002C0.620017 1.08002 0.630017 0.880017 0.750017 0.750017C0.880017 0.620017 1.09002 0.610017 1.23002 0.750017L11.52 10.22L12 10.66L13.4 11.95L13.88 12.39L14.68 13.12L13.12 14.68L12.45 13.95V13.94ZM13.56 15.15L15.16 13.56L18.52 16.65L16.66 18.51L13.56 15.15ZM22.89 22.89C22.26 23.51 21.24 23.49 20.64 22.84L17.1 18.99L19 17.09L22.85 20.63C23.5 21.23 23.52 22.26 22.89 22.89Z" fill="var(--primary-white)"></path>
                <circle  cx="12.5" cy="1.5" r="1.5" fill="var(--primary-white)"></circle></svg>
            <h3 class="pb-12 !font-bold text-center font-primary !text-[var(--primary-white)] lg:pb-0">
                آمار فصل
            </h3>
        </div>
    <?php }

    public function render_player($player,$dir='right')
    { ?>
        <div class="image-container h-[86px] flex items-end justify-center relative rounded-2xl duration-300 border  lg:border-none bg-transparent !bg-[var(--surface-box)] w-[120px] h-[84px] md:w-[292px] md:h-[200px] rounded-lg w-[128px] image-container-left scale-x-[-1]  hover:!bg-[var(--primary-red)] ">
            <img decoding="async" src="<?= $player['avatar'] ?? '' ?>" alt="<?= $player['name'] ?? '' ?>" class="object-contain object-bottom image w-[160px] h-[160px] md:h-[250px] md:w-[250px] image-left">
        </div>

        <div class="!my-3 !font-bold lg:leading10 font-primary text-clear !text-[var(--primary-white)] name-player !text-<?= $dir ?> md:!text-right"><?= $player['name'] ?? '' ?></div>
    <?php }

    public function render_notification_options($errors,$success,$show_notice = true)
    {
        if ($show_notice) {
            ?>
            <div class="cmp-instruction-box">
                <span class="cmp-icon">📌</span>
                <p class="cmp-text">
                    برای مشاهده نتیجه عملیات بعد از زدن دکمه ذخیره، به همین باکس مراجعه کنید.
                </p>
            </div>
        <?php } ?>

        <!-- نمایش خطاها -->
        <?php if (!empty($errors)): ?>
        <div class="ranking-errors">
            <?php foreach ($errors as $error): ?>
                <p class="error-item">⚠️ <?= esc_html($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

        <!-- نمایش پیام موفقیت -->
        <?php if ($success): ?>
        <div class="notice-success is-dismissible">
            <span>✅</span>
            <p>تنظیمات با موفقیت ذخیره شد.</p>
        </div>
    <?php endif; ?>
    <?php }

    public function render_paginate($pagination)
    { ?>
        <div class="flex justify-center items-center">
            <div id="pagination" class="!mt-6">
                <?php if ($pagination['total_pages'] > 1): ?>
                    <div  class=" flex justify-center items-center space-x-2 flex-wrap gap-2">
                        <?php
                        // دریافت کلمه جستجو شده برای حفظ در لینک‌ها
                        $category = $data['category'] ?? 'all';
                        ?>
                        <!-- دکمه قبلی -->
                        <?php if ($pagination['current_page'] > 1): ?>
                            <a href="<?= add_query_arg('page_num', $pagination['current_page'] - 1) ?>"
                               class="cursor-pointer !text-white w-[80px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-[#CA0000] hover:bg-[#CA0000]">
                                قبلی
                            </a>
                        <?php else: ?>
                            <span class="cursor-not-allowed !text-white w-[80px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-gray-700 bg-gray-800">
                    قبلی
                </span>
                        <?php endif; ?>

                        <!-- شماره صفحات -->
                        <?php
                        $total = $pagination['total_pages'];
                        $current = $pagination['current_page'];
                        $range = 2; // تعداد صفحات قبل و بعد از صفحه فعلی
                        $pages = [];

                        for ($i = 1; $i <= $total; $i++) {
                            if ($i == 1 || $i == $total || ($i >= $current - $range && $i <= $current + $range)) {
                                $pages[] = $i;
                            }
                        }

                        $last = 0;
                        foreach ($pages as $i):
                            if ($last && $i - $last > 1) {
                                echo '<span class="cursor-default !text-white w-[40px] flex justify-center items-center h-[35px]">…</span>';
                            }
                            $last = $i;
                            if ($i == $current): ?>
                                <span class="cursor-pointer !text-white w-[40px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-[#CA0000] bg-[#CA0000] font-bold"><?= $i ?></span>
                            <?php else: ?>

                                <span type="submit" href="<?= add_query_arg('page_num', $i) ?>"
                                      class="page-number page-btn cursor-pointer !text-white w-[40px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-[#CA0000] hover:bg-[#CA0000]" data-page="<?= $i ?>">
                                    <?= $i ?>
                                </span>

                            <?php endif;
                        endforeach;
                        ?>

                        <!-- دکمه بعدی -->
                        <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                            <span href="<?= add_query_arg('page_num', $pagination['current_page'] + 1) ?>"
                                  class="cursor-pointer !text-white w-[80px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-[#CA0000] hover:bg-[#CA0000]">
                                بعدی
                            </span>
                        <?php else: ?>
                            <span class="cursor-not-allowed !text-white w-[80px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-gray-700 bg-gray-800">
                    بعدی
                </span>
                        <?php endif; ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php }

    public function render_ranking_manager($rankingData,$players,$title,$class)
    { ?>
        <div class="ranking-manager" data-ranking="<?= $class ?>">
            <h2 class="ranking-title">🏆 مدیریت رنکینگ‌ها</h2>
            <h4 class="ranking-title"><?= $title ?></h4>


            <?= $this->render_notification_options($rankingData['errors'] ?? [],$rankingData['success'] ?? false)  ?>

            <form method="post">
                <div id="rankings-container-<?= $class ?>">
                    <?php for ($i = 1; $i <= $rankingData['max_rank']; $i++): ?>
                        <div class="ranking-row" data-rank="<?= $i ?>">
                            <div class="rank-label">رنکینگ <?= $i ?></div>
                            <div class="players-container">
                                <?php
                                $rank_players = isset($rankingData['saved_rankings'][$i]) ? $rankingData['saved_rankings'][$i] : array(0);

                                foreach ($rank_players as $index => $player_id):
                                    $is_last = ($index === count($rank_players) - 1);
                                    ?>
                                    <div class="player-select-wrapper">

                                        <select class="player-select" name="<?= $class ?>[<?= $i ?>][]" style="max-width: 100%">
                                            <option value="">انتخاب بازیکن...</option>
                                            <?php foreach ($players as $player): ?>
                                                <option value="<?= esc_attr($player->ID) ?>" <?= selected($player->ID, $player_id, false) ?>>
                                                    <?= esc_html($player->display_name) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>

                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>

                <button type="button" class="add-ranking-btn" data-btn="<?= $class ?>">➕ افزودن رنکینگ جدید</button>
                <button type="submit" name="save-ranking-btn-<?= $class ?>" class="save-ranking-btn">💾 ذخیره رنکینگ‌ها</button>
            </form>
        </div>
    <?php }

    public function products_cart($products)
    {
        ob_start();
        ?>
        <?php foreach($products as $product) {
        echo $this->render_single_product($product);
    }
        return ob_get_clean();
    }

    public function products_cart_slider($products)
    {
        ob_start();
        ?>
        <?php foreach($products as $product) { ?>
        <div class="swiper-slide ">
            <?php echo $this->render_single_product($product); ?>
        </div>
        <?php
    }
        return ob_get_clean();
    }

    public function render_single_product($product)
    {
        ob_start();
        ?>
        <div class="product-card product-card-custom !max-w-[380px]">

            <div class="card-image">
                <!-- جایگزین تصویر واقعی -->
                <svg viewBox="0 0 24 24" width="64" height="64" fill="none" stroke="currentColor" stroke-width="1"><path d="M21 8l-9-5-9 5 9 5 9-5z"/><path d="M3 8v8l9 5 9-5V8"/><path d="M12 13v8"/></svg>
                <?php if ($product['image_url']) { ?>
                    <img src="<?= $product['image_url'] ?>" alt="<?= $product['title'] ?>">
                <?php } ?>
                <span class="discount-tag"><?= $product['discount_percent'] ?? 0 ?>٪ تخفیف</span>


            </div>

            <div class="card-body">
                <h3 class="product-title line-clamp-2 !h-[2rem]"><?= $product['title'] ?></h3>
                <p class="product-desc line-clamp-3 !h-[3rem]"><?= $product['short_description'] ?></p>

                <div class="price-row">
                    <div class="flex flex-row justify-around items-center">
                        <div class="old-price new-price"><?= $product['price_formatted'] ?>  <span>تومان</span></div>
                        <div class="new-price"><?= $product['discounted_price'] ?> <span>تومان</span></div>
                    </div>
                </div>

                <a href="<?= $product['url'] ?>" class="btn-solid">
                    مشاهده محصول
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 12H5m7 7-7-7 7-7"/></svg>
                </a>




            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    public function render_products_with_slider($products)
    {
        ob_start(); ?>
        <div class="swiper-wrapper !text-[var(--primary-white)]" id="products-wrapper">
            <?php
            foreach ($products as $product) { ?>
                <div class="swiper-slide ">
                    <?= $this->render_single_product($product) ?>
                </div>
            <?php } ?>
        </div>
        <div class="swiper-button-next bg-[var(--surface-btn)] !shadow-lg rounded-full text-[var(--primary-red)] !w-10 !h-10 after:text-lg"></div>
        <div class="swiper-button-prev bg-[var(--surface-btn)] !shadow-lg rounded-full text-[var(--primary-red)] !w-10 !h-10 after:text-lg"></div>
        <?php
        return ob_get_clean();
    }

    public function share_text($game)
    {
        ob_start();
        $share_text = sprintf(
        "%s\n%s مقابل %s\n📅 %s | ⏰ %s\nپخش زنده این مسابقه رو از دست ندید!",
        $game['match_name'] ?? '',
        $game['player_one']['display_name'] ?? 'نامشخص',
        $game['player_two']['display_name'] ?? 'نامشخص',
        $game['start_date'] ?? '',
        $game['start_time'] ?? ''

        );

        ?>
        <button type="button" title="اشتراک‌گذاری"
                class="cursor-pointer new-icon  game-share-btn flex justify-center items-center p-2 rounded-full  transition-colors"
                data-share-url="<?= $game['live'] ?? '#' ?>"
                data-share-title="<?= htmlspecialchars($share_text) ?>"
                data-share-image="<?= $game['image_game'] ?? '' ?>"
                onclick="gameShareArticleNew(this)">
            <svg class="w-3.5 h-3.5 !text-[var(--primary-white)]" fill="currentColor" viewBox="0 0 24 24">
                <path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92 1.61 0 2.92-1.31 2.92-2.92s-1.31-2.92-2.92-2.92z"/>
            </svg>
        </button>
        <?php

        return ob_get_clean();
    }

    public function render_games_with_slider($games,$is_home = false)
    { ?>
        <?php ob_start();
        foreach ($games as $game): ?>
            <?php

//                sprintf(
//                "%s\n%s مقابل %s\n📅 %s | ⏰ %s\nپخش زنده این مسابقه رو از دست ندید!",
//                $game['match_name'] ?? '',
//                $game['player_one']['display_name'] ?? 'نامشخص',
//                $game['player_two']['display_name'] ?? 'نامشخص',
//                $game['start_date'] ?? '',
//                $game['start_time'] ?? ''
//
//            );
            ?>
            <div class="swiper-slide ">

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
                            <div class="flex gap-1.5">
<!--                                <button type="button" title="اشتراک‌گذاری"-->
<!--                                        class="cursor-pointer new-icon  game-share-btn flex justify-center items-center p-2 rounded-full  transition-colors"-->
<!--                                        data-share-url="--><?php //= $game['live'] ?? '#' ?><!--"-->
<!--                                        data-share-title="--><?php //= htmlspecialchars($share_text) ?><!--"-->
<!--                                        data-share-image="--><?php //= $game['image_game'] ?? '' ?><!--"-->
<!--                                        onclick="gameShareArticleNew(this)">-->
<!--                                    <svg class="w-3.5 h-3.5 !text-[var(--primary-white)]" fill="currentColor" viewBox="0 0 24 24">-->
<!--                                        <path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92 1.61 0 2.92-1.31 2.92-2.92s-1.31-2.92-2.92-2.92z"/>-->
<!--                                    </svg>-->
<!--                                </button>-->
                                <?= $this->share_text($game); ?>

                                <button type="button" title="کپی لینک"
                                        class="cursor-pointer game-copy-btn relative flex justify-center items-center p-2 rounded-full bg-black/40 new-icon transition-colors"
                                        data-share-url="<?= $game['live'] ?? '#' ?>"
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
                    <div class="ticket-top match-name"><?= $game['match_name'] ?></div>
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
                        <a href="<?= $game['player_one']['link'] ?? '#' ?>" class="fighter">
                            <div class="avatar">
                                <img src="<?= $game['player_one']['avatar'] ?? '' ?>" alt="<?= $game['player_one']['display_name'] ?? '' ?>" class="">
                                <svg viewBox="0 0 24 24"><path d="M12 2a5 5 0 100 10 5 5 0 000-10zM4 22c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>
                            </div>
                            <div class="fname"><?= $game['player_one']['display_name'] ?? 'نامشخص' ?></div>
                        </a>
                        <div class="vs-seal">VS</div>
                        <a href="<?= $game['player_two']['link'] ?>" class="fighter">
                            <div class="avatar">
                                <img src="<?= $game['player_two']['avatar'] ?? '' ?>" alt="<?= $game['player_two']['display_name'] ?? '' ?>" class="">
                                <svg viewBox="0 0 24 24"><path d="M12 2a5 5 0 100 10 5 5 0 000-10zM4 22c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg></div>
                            <div class="fname"><?= $game['player_two']['display_name'] ?? 'نامشخص' ?></div>
                        </a>
                    </div>
                    <div class="perforation"></div>
                    <div class="actions !h-[149px] flex flex-col justify-end align-end">
                        <?php
                        if ($is_home){
                            if ($game['iframe']) {
                                ?>
                                <a class="btn-solid" href="<?= $game['live'] ?? '#' ?>">نمایش بازی</a>
                            <?php }} else{
                            ?>
                            <button class=" btn-solid show_game"
                                    data-game="<?= htmlspecialchars(json_encode([
                                        'game_id'        => $game['game_id'],
                                        'player_1'       => $game['player_one']['display_name'] ?? '',
                                        'player_1_avatar' => $game['player_one']['avatar'] ?? '',
                                        'player_2_avatar' => $game['player_two']['avatar'] ?? '',
                                        'player_2'       => $game['player_two']['display_name'] ?? '',
                                        'start_date'     => $game['start_date'] ?? '',
                                        'start_time'     => $game['start_time'] ?? '',
                                        'iframe_code'    => $game['iframe_code'] ?? '',
                                        'match_name'     => $game['match_name'] ?? '',
                                        'status'         => $game['status'] ?? '',
                                        'start_date_timestamp' => $game['start_date_timestamp'] ?? '',
                                        'link_player_1'  => $game['player_one']['link'] ?? '',
                                        'link_player_2'  => $game['player_two']['link'] ?? '',
                                    ]), ENT_QUOTES, 'UTF-8') ?>"
                            >نمایش بازی</button>
                        <?php } ?>
                        <a href="<?= $game['link'] ?? '#' ?>" class="btn-ghost">اطلاعات بازی</a>
                    </div>
                </div>
            </div>
        <?php endforeach;
        return ob_get_clean();
    }

    public function render_single_video_slider($video)
    { ob_start();
        ?>
        <div class="swiper-slide md:!w-[400px] md:!h-[400px] !pl-4">
            <div class="video-card">
                <div class="thumb" style="background-image:linear-gradient(135deg,#3a1418,#141416);">
                    <?php echo html_entity_decode($video->post_content); ?>
                </div>
                <div class="video-info"><p><?php echo $video->post_title ?></p><span>۱۹ تیر</span></div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    public function render_videos_slider($videos)
    {  ob_start();
        foreach ($videos as $video) {
            echo $this->render_single_video_slider($video);
        }
        return ob_get_clean();
    }

    public function render_result_online($game_id)
    { ?>

            <style>
                :root{
                    --void:#0A0A0C;
                    --void-2:#111114;
                    --iron:#19181C;
                    --iron-line:#2E2C31;
                    --blood:#B0202B;
                    --blood-light:#D9394A;
                    --ember:#E8963C;
                    --bone:#EDE7DC;
                    --bone-dim:#8C8880;
                    --primary-red:#B0202B;
                }
                *{box-sizing:border-box; margin:0; padding:0;}
                body{
                    background:var(--void);
                    font-family:'Vazirmatn', sans-serif;
                    color:var(--bone);
                    padding:48px 24px 96px;
                }
                .wrap{max-width:640px; margin:0 auto;}

                /* ===== VS poster (از طرح خودت) ===== */
                .poster{
                    background:var(--iron);
                    border:1px solid var(--iron-line);
                    border-radius:18px;
                    padding:44px 32px 40px;
                    text-align:center;
                    position:relative;
                    overflow:hidden;
                }
                .poster-eyebrow{font-size:12px; color:var(--bone-dim); margin-bottom:10px; letter-spacing:.05em;}
                .schedule{
                    display:flex; align-items:center; justify-content:center; gap:7px;
                    margin:14px auto 0; padding:9px 12px; background:#111114;
                    border:1px solid #2C2A2F; border-radius:9px;
                    font-size:13px; font-weight:700; color:#F1EBE0;
                    width:fit-content;
                }
                .schedule svg{width:15px; height:15px; stroke:#8F8A82; flex-shrink:0;}
                .schedule .date{color:#8F8A82; font-weight:500;}
                .schedule .sep{color:#3D3A41;}

                .poster-fighters{
                    display:flex; align-items:stretch; justify-content:center;
                    position:relative; margin:36px 0;
                }
                .p-fighter{
                    width:230px; display:flex; flex-direction:column; align-items:center; gap:14px;
                    padding:20px 10px;
                }
                .p-avatar{
                    width:120px; height:120px; border-radius:50%;
                    background:radial-gradient(circle at 40% 30%, #333136, #19181c);
                    border:3px solid var(--iron-line);
                    display:flex; align-items:center; justify-content:center;
                }
                .p-avatar svg{width:56px; height:56px; fill:var(--bone-dim);}
                .p-name{font-size:16px; font-weight:800;}
                .crack{
                    width:2px; align-self:stretch;
                    background:linear-gradient(180deg, transparent, var(--blood), transparent);
                    position:relative;
                }
                .crack .vs-seal{
                    position:absolute; top:50%; left:50%; transform:translate(-50%,-50%);
                    width:54px; height:54px; border-radius:50%;
                    background:var(--primary-red);
                    display:flex; align-items:center; justify-content:center;
                    font-weight:900; font-style:italic; font-size:14px;
                    box-shadow:0 0 0 4px var(--iron), 0 0 0 5px var(--iron-line);
                    z-index:2;
                }

                /* ===== Result Board (بخش جدید) ===== */
                .result-board{
                    background:var(--void-2);
                    border:1px solid var(--iron-line);
                    border-radius:14px;
                    padding:20px 24px;
                }

                .result-total{
                    display:flex; align-items:center; justify-content:center; gap:14px;
                    margin-bottom:4px;
                }
                .rt-num{
                    font-size:40px; font-weight:900;
                    color:var(--bone-dim); font-variant-numeric:tabular-nums;
                }
                .rt-num.win{color:var(--blood-light);}
                .rt-sep{font-size:22px; color:var(--iron-line); font-weight:700;}
                .result-label{
                    display:block; text-align:center; font-size:12px;
                    color:var(--bone-dim); font-weight:700; letter-spacing:.04em;
                    margin-bottom:18px;
                }

                .frame-breakdown{display:flex; flex-direction:column; gap:8px;}
                .frame-row{
                    display:grid; grid-template-columns:56px 1fr auto 1fr;
                    align-items:center; gap:8px;
                    background:var(--iron);
                    border:1px solid var(--iron-line);
                    border-radius:9px;
                    padding:9px 14px;
                    font-size:13px;
                }
                .fr-num{font-size:11px; color:var(--bone-dim); font-weight:700;}
                .fr-pts{font-weight:800; font-variant-numeric:tabular-nums; color:var(--bone);}
                .fr-pts.p1{text-align:right;}
                .fr-pts.p2{text-align:left;}
                .fr-pts.win{color:var(--ember);}
                .fr-sep{text-align:center; color:var(--bone-dim); font-size:11px;}
            </style>


                <!-- ===== Result Board ===== -->
        <?php
        $frames = get_posts([
            'post_type'   => 'mo_frame',
            'meta_query'  => [
                'relation' => 'AND',
                [
                    'key'     => 'game_id',
                    'value'   => $game_id,
                    'compare' => '=',
                ],
                [
                    'key'     => 'mo_frame_status', // اسم فیلد استتوس رو با اسم واقعیش چک کن
                    'value'   => 'end_frame',
                    'compare' => '=',
                ],
            ],
            'orderby'     => 'date',
            'order'       => 'ASC',
            'numberposts' => -1,
        ]);

        $p1_total_wins = 0;
        $p2_total_wins = 0;

        foreach ($frames as $f) {
            $p1s = get_post_meta($f->ID, 'player1_score', true);
            $p2s = get_post_meta($f->ID, 'player2_score', true);
            if ($p1s > $p2s) $p1_total_wins++;
            if ($p2s > $p1s) $p2_total_wins++;
        }

        function fa_num($n) {
            $persian = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
            return str_replace(range(0,9), $persian, $n);
        }
        ?>

        <div class="result-board" id="result-board" data-game-id="<?= esc_attr($game_id) ?>">
            <div class="result-total">
        <span class="rt-num <?= $p1_total_wins > $p2_total_wins ? 'win' : '' ?>">
            <?= fa_num($p1_total_wins) ?>
        </span>
                <span class="rt-sep">-</span>
                <span class="rt-num <?= $p2_total_wins > $p1_total_wins ? 'win' : '' ?>">
            <?= fa_num($p2_total_wins) ?>
        </span>
            </div>
            <span class="result-label">نتیجه نهایی فریم‌ها</span>

            <div class="frame-breakdown">
                <?php if (empty($frames)): ?>

                <?php else: ?>
                    <?php foreach ($frames as $index => $f):
                        $p1s = get_post_meta($f->ID, 'player1_score', true);
                        $p2s = get_post_meta($f->ID, 'player2_score', true);
                        $p1_win = $p1s > $p2s;
                        $p2_win = $p2s > $p1s;
                        ?>
                        <div class="frame-row">
                            <span class="fr-num">فریم <?= fa_num($index + 1) ?></span>
                            <span class="fr-pts p1 <?= $p1_win ? 'win' : '' ?>"><?= fa_num($p1s) ?></span>
                            <span class="fr-sep">-</span>
                            <span class="fr-pts p2 <?= $p2_win ? 'win' : '' ?>"><?= fa_num($p2s) ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>



    <?php }

    public function render_result_game_obs($data)
    { ?>

    <?php }


    public function render_result_game_1($data)
    { ?>
            <style>
                :root{
                    --brand:#CA0000;
                    --brand-dark:#8E0000;
                    --bg:#0B0B0C;
                    --ivory:#EDE7DA;
                }
                body{ background:var(--bg); font-family:'Vazirmatn',sans-serif; color:var(--ivory); }
                .font-score{ font-family:'Oswald',sans-serif; }
                .font-mono{ font-family:'JetBrains Mono',monospace; }

                .name-bar{
                    background: linear-gradient(180deg, var(--brand) 0%, var(--brand-dark) 100%);
                    box-shadow: 0 1px 0 rgba(255,255,255,.15) inset;
                }
                .score-box{
                    background:#111214;
                    border:1px solid rgba(255,255,255,.08);
                }
                .score-box.center{
                    background: linear-gradient(180deg, var(--brand) 0%, var(--brand-dark) 100%);
                }
                .live-dot{
                    display:inline-block; width:.5rem; height:.5rem; border-radius:9999px;
                    background:var(--brand);
                    animation: pulse 1.6s ease-in-out infinite;
                }
                @keyframes pulse{
                    0%,100%{ box-shadow:0 0 0 0 rgba(202,0,0,.6); }
                    50%{ box-shadow:0 0 0 6px rgba(202,0,0,0); }
                }
            </style>


        <div class=" mx-auto md:px-4 py-10 !w-full md:!w-[60%]" id="my-custom-box-competition">

            <!-- ============ LIVE SCORE BAR (overlay under the video) ============ -->
            <div class="rounded-xl overflow-hidden border border-white/10 bg-[#0D0E0F]">

                <!-- top row: names + scores -->
                <div class="flex justify-between align-center " >

                    <!-- player 1 name -->
                    <div class="name-bar flex items-center justify-center gap-2.5 px-1 md:p-1">
                        <div class="avatar p-avatar !w-9 !h-9 !border-2" id="active_player_avatar_<?= $data['player_one']['player_id'] ?>">
                            <img src="<?= $data['player_one']['avatar'] ?? '' ?>" alt="">
                            <svg viewBox="0 0 24 24"><path d="M12 2a5 5 0 100 10 5 5 0 000-10zM4 22c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>
                        </div>
                        <span class="font-semibold text-[8px] md:text-sm md:text-base text-white"><?= $data['player_one']['display_name'] ?? '' ?></span>
                    </div>

                    <!-- center scores -->
                    <div class="flex items-center !justify-center">
                        <div class="score-box flex items-center justify-center px-1 md:px-6 font-score text-xl md:text-2xl" id="active_player_id_<?= $data['player_one']['player_id'] ?>"><?= $data['player_one']['current_score'] ?? '0' ?></div>
                        <div class="score-box center flex items-center justify-center px-1 md:px-6 font-score text-xl md:text-2xl text-white gap-1">
                            <span id="frames_won_<?= $data['player_one']['player_id'] ?>"><?= $data['player_one']['frames_won'] ?? '0' ?></span>
                            (<span class="text-white/80 text-sm md:text-base" id="number_frame"><?= $data['end_frame'] ?? '0' ?></span>)
                            <span id="frames_won_<?= $data['player_two']['player_id'] ?>"><?= $data['player_two']['frames_won'] ?? '0' ?></span>
                        </div>
                        <div class="score-box flex items-center justify-center px-1 md:px-6 font-score text-xl md:text-2xl" id="active_player_id_<?= $data['player_two']['player_id'] ?>"><?= $data['player_two']['current_score'] ?? '0' ?></div>
                    </div>

                    <!-- player 2 name -->
                    <div class="name-bar flex items-center justify-center gap-2.5 px-1 md:p-1">
                        <span class="font-semibold text-[8px] md:text-sm md:text-base text-white"><?= $data['player_two']['display_name'] ?? '' ?></span>
                        <div class="avatar p-avatar !w-9 !h-9 !border-2" id="active_player_avatar_<?= $data['player_two']['player_id'] ?>">
                            <img src="<?= $data['player_two']['avatar'] ?? '' ?>" alt="">
                            <svg viewBox="0 0 24 24"><path d="M12 2a5 5 0 100 10 5 5 0 000-10zM4 22c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>

                        </div>
                    </div>
                </div>

                <!-- bottom row: break pills + timer + live -->
            </div>
            <div class="flex  items-center justify-between  px-4 py-2.5 gap-2 !mb-1">
                <div class="flex justify-center">
                    <span class="name-bar rounded-md px-4 py-1 text-xs md:text-sm font-medium text-white">0</span>
                </div>
                <div class="flex items-center justify-center gap-3">
                    <span class="bg-black/40 rounded-md px-3 py-1 text-[10px] md:text-xs font-score tracking-widest uppercase text-[var(--ivory)]/70">Break</span>

                </div>
                <div class="flex justify-center">
                    <span class="name-bar rounded-md px-4 py-1 text-xs md:text-sm font-medium text-white">0</span>
                </div>
            </div>

        </div>


    <?php }
    public function render_video($game_id,$data)
    { ?>

        <div id="video-container" class="relative w-full mx-auto overflow-hidden rounded-2xl shadow-2xl bg-black">
            <!-- کد آپارات شما -->
            <div class="aspect-video">
                <?php echo $data['iframe_code'] ?? '' ?>
            </div>


            <div id="my-custom-box" class="absolute !top-2 md:!top-4 left-1/2 -translate-x-1/2 w-[100%] px-2">

<!--                --><?php //= $this->render_result_game() ?>
<!--                --><?php //= $this->render_result_game_1($data) ?>
<!--                <div id="my-custom-box-competition" class="overflow-hidden rounded-2xl border border-white/10 bg-black/50 backdrop-blur-lg shadow-2xl">-->
<!--                    <div class="flex !items-center justify-between text-white p-1">-->
<!---->
<!--                        --><?php //if ($data['competition_type'] == 'sportSnooker') { ?>
<!--                            <!-- Player One -->
<!--                            <div class="flex flex-col md:flex-row flex-1 items-center gap-1 md:gap-3 md:px-4">-->
<!--                                <div class="relative shrink-0">-->
<!--                                    <div class="avatar p-avatar !w-4 !h-4 md:!w-12 md:!h-12 !border-2" id="active_player_avatar_--><?php //= $data['player_one']['player_id'] ?><!--">-->
<!--                                        <img src="--><?php //= $data['player_one']['avatar'] ?? '' ?><!--" alt="">-->
<!--                                        <svg viewBox="0 0 24 24"><path d="M12 2a5 5 0 100 10 5 5 0 000-10zM4 22c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                                <div class="min-w-0">-->
<!--                                    <div class="truncate text-[8px] md:text-sm font-bold leading-tight">--><?php //= $data['player_one']['display_name'] ?? 'Player 1' ?><!--</div>-->
<!--                                </div>-->
<!--                            </div>-->
<!---->
<!--                            <!-- Center Score Section (The Core) -->
<!--                            <div class="flex flex-col items-center md:px-4 border-x border-white/10">-->
<!---->
<!---->
<!--                                <div class="flex gap-6">-->
<!--                                <!-- بازیکن یک -->
<!--                                    <div class="flex flex-col items-center">-->
<!--                                        <span class="md:text-2xl font-black" id="active_player_id_--><?php //= $data['player_one']['player_id'] ?><!--">--><?php //= $data['player_one']['current_score'] ?? '0' ?><!--</span>-->
<!--                                    </div>-->
<!---->
<!--                                    <div class="flex flex-col items-center">-->
<!--                                        <span class="text-lg font-bold" id="frames_won_--><?php //= $data['player_one']['player_id'] ?><!--">--><?php //= $data['player_one']['frames_won'] ?? '0' ?><!--</span>-->
<!--                                    </div>-->
<!---->
<!--                                    <!-- کل فریم‌ها -->
<!--                                    <div class="flex flex-col items-center px-2">-->
<!--                                        <span class="md:text-lg font-bold text-[#ca0000]" id="number_frame">--><?php //= $data['end_frame'] ?? '0' ?><!--</span>-->
<!--                                    </div>-->
<!---->
<!--                                    <div class="flex flex-col items-center">-->
<!--                                        <span class="md:text-lg font-bold" id="frames_won_--><?php //= $data['player_two']['player_id'] ?><!--">--><?php //= $data['player_two']['frames_won'] ?? '0' ?><!--</span>-->
<!--                                    </div>-->
<!---->
<!--                                    <!-- بازیکن دو -->
<!--                                    <div class="flex flex-col items-center">-->
<!--                                    <span class="md:text-2xl font-black" id="active_player_id_--><?php //= $data['player_two']['player_id'] ?><!--">--><?php //= $data['player_two']['current_score'] ?? '0' ?><!--</span>-->
<!--                                </div>-->
<!--                                </div>-->
<!--                            </div>-->
<!---->
<!--                            <!-- Player Two -->
<!--                            <div class="flex flex-col-reverse md:flex-row  flex-1 items-center justify-end gap-1 md:gap-3 md:px-4">-->
<!--                            <div class="min-w-0">-->
<!--                                <div class="truncate text-[8px] md:text-sm font-bold leading-tight">--><?php //= $data['player_two']['display_name'] ?? 'Player 2' ?><!--</div>-->
<!--                            </div>-->
<!--                            <div class="relative shrink-0">-->
<!--                                <div class="avatar p-avatar !w-6 !h-6 md:!w-12 md:!h-12 !border-2" id="active_player_avatar_--><?php //= $data['player_two']['player_id'] ?><!--">-->
<!--                                    <img src="--><?php //= $data['player_two']['avatar'] ?? '' ?><!--" alt="">-->
<!--                                    <svg viewBox="0 0 24 24"><path d="M12 2a5 5 0 100 10 5 5 0 000-10zM4 22c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>-->
<!---->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                        --><?php //}elseif ($data['competition_type'] == 'sportHibal'){ ?>
<!--                        --><?php //}elseif($data['competition_type'] == 'pocket'){ ?>
<!--                        --><?php //} ?>
<!--                    </div>-->
<!---->
<!--                </div>-->
<!--            -->
            </div>

            <!-- دکمه بزرگ‌نمایی -->
<!--            <button id="btn-expand"-->
<!--                    class="absolute bottom-1 md:bottom-2.5 flex right-16 md:right-19 z-100 !bg-[var(--primary-red)] !text-white p-1 rounded-lg transition"-->
<!--                    title="تمام صفحه">-->
<!--                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">-->
<!--                    <path d="M8 3H5a2 2 0 00-2 2v3m18 0V5a2 2 0 00-2-2h-3m0 18h3a2 2 0 002-2v-3M3 16v3a2 2 0 002 2h3"/>-->
<!--                </svg>-->
<!--            </button>-->
<!---->
<!--            <!-- دکمه کوچک‌نمایی -->-->
<!--            <button id="btn-shrink"-->
<!--                    class="absolute bottom-0 right-19 z-100 !bg-[var(--primary-red)] !text-white p-1 rounded-lg transition hidden"-->
<!--                    title="خروج از تمام صفحه">-->
<!--                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">-->
<!--                    <path d="M9 3v3a2 2 0 01-2 2H4M20 8h-3a2 2 0 01-2-2V3M3 16h3a2 2 0 012 2v3M16 21v-3a2 2 0 012-2h3"/>-->
<!--                </svg>-->
<!--            </button>-->
        </div>

<!--        <script>-->
<!--            (function () {-->
<!--                const container = document.getElementById('video-container');-->
<!--                const btnExpand = document.getElementById('btn-expand');-->
<!--                const btnShrink = document.getElementById('btn-shrink');-->
<!--                if (!container || !btnExpand || !btnShrink) return;-->
<!---->
<!--                function isCurrentlyFullscreen() {-->
<!--                    return !!(document.fullscreenElement-->
<!--                        || document.webkitFullscreenElement-->
<!--                        || document.mozFullScreenElement-->
<!--                        || document.msFullscreenElement);-->
<!--                }-->
<!---->
<!--                function updateButtons() {-->
<!--                    if (isCurrentlyFullscreen()) {-->
<!--                        btnExpand.classList.add('hidden');-->
<!--                        btnShrink.classList.remove('hidden');-->
<!--                        btnShrink.classList.add('flex');-->
<!--                        const mediaQuery = window.matchMedia('(max-width: 787px)');-->
<!--                        applyMobileStyle(mediaQuery); // اجرای اولیه هنگام لود-->
<!--                        mediaQuery.addEventListener('change', applyMobileStyle);-->
<!--                        function applyMobileStyle(e) {-->
<!--                        }-->
<!--                    } else {-->
<!--                        btnExpand.classList.remove('hidden');-->
<!--                        btnShrink.classList.add('hidden');-->
<!--                    }-->
<!--                }-->
<!---->
<!--                btnExpand.addEventListener('click', function () {-->
<!--                    const requestFs = container.requestFullscreen-->
<!--                        || container.webkitRequestFullscreen-->
<!--                        || container.mozRequestFullScreen-->
<!--                        || container.msRequestFullscreen;-->
<!--                    if (!requestFs) return;-->
<!--                    // if (requestFs) requestFs.call(container);-->
<!--                    // اگه Promise برگردوند (مرورگرهای مدرن)-->
<!--                    const fsResult = requestFs.call(container);-->
<!--                    if (fsResult && typeof fsResult.then === 'function') {-->
<!--                        fsResult.then(lockLandscape).catch(function (err) {-->
<!--                            console.log('Fullscreen error:', err);-->
<!--                        });-->
<!--                    } else {-->
<!--                        // مرورگرهای قدیمی‌تر که Promise برنمی‌گردونن-->
<!--                        lockLandscape();-->
<!--                    }-->
<!--                });-->
<!---->
<!--                function lockLandscape() {-->
<!--                    if (screen.orientation && screen.orientation.lock) {-->
<!--                        screen.orientation.lock('landscape').catch(function (err) {-->
<!--                            console.log('Orientation lock not supported/failed:', err);-->
<!--                            // فالبک برای دستگاه‌هایی که API رو ساپورت نمی‌کنن (مثل iOS)-->
<!--                            applyCssRotationFallback();-->
<!--                        });-->
<!--                    } else {-->
<!--                        // خود API اصلاً وجود نداره (اکثر مرورگرهای iOS)-->
<!--                        applyCssRotationFallback();-->
<!--                    }-->
<!--                }-->
<!---->
<!--                function applyCssRotationFallback() {-->
<!--                    function checkOrientation() {-->
<!--                        if (window.matchMedia('(orientation: portrait)').matches && isCurrentlyFullscreen()) {-->
<!--                            container.classList.add('force-landscape');-->
<!--                        } else {-->
<!--                            container.classList.remove('force-landscape');-->
<!--                        }-->
<!--                    }-->
<!--                    checkOrientation();-->
<!--                    window.addEventListener('resize', checkOrientation);-->
<!--                }-->
<!--                btnShrink.addEventListener('click', function () {-->
<!--                    const exitFs = document.exitFullscreen-->
<!--                        || document.webkitExitFullscreen-->
<!--                        || document.mozCancelFullScreen-->
<!--                        || document.msExitFullscreen;-->
<!--                    if (exitFs) exitFs.call(document);-->
<!--                });-->
<!--                // این هندلر رو هم به بخش fullscreenchange اضافه کنید-->
<!--                document.addEventListener('fullscreenchange', function () {-->
<!--                    if (!isCurrentlyFullscreen() && screen.orientation && screen.orientation.unlock) {-->
<!--                        screen.orientation.unlock();-->
<!--                    }-->
<!--                });-->
<!---->
<!--                // هر تغییری در وضعیت fullscreen (چه با دکمه، چه با Esc) دکمه‌ها رو آپدیت کن-->
<!--                document.addEventListener('fullscreenchange', updateButtons);-->
<!--                document.addEventListener('webkitfullscreenchange', updateButtons);-->
<!--                document.addEventListener('mozfullscreenchange', updateButtons);-->
<!--                document.addEventListener('MSFullscreenChange', updateButtons);-->
<!--            })();-->
<!--        </script>-->
        <style>
            #video-container:fullscreen,
            #video-container:-webkit-full-screen {
                width: 100vw;
                height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            #video-container:fullscreen .aspect-video,
            #video-container:-webkit-full-screen .aspect-video {
                height: 100%;
            }

            #video-container:fullscreen iframe,
            #video-container:-webkit-full-screen iframe {
                width: 100%;
                height: 100%;
            }
            #btn-expand,
            #btn-shrink {
                align-items: center;
                justify-content: center;
                width: 32px;
                height: 32px;
                border-radius: 50%;
                background: linear-gradient(145deg, rgba(20, 20, 22, 0.9), rgba(10, 10, 11, 0.9));
                border: 1px solid rgba(202,0,0,0.25); /* لبه طلایی ظریف */
                color: rgba(255, 255, 255, 0.9);
                cursor: pointer;
                transition: all 0.25s ease;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
            }

            #btn-expand:hover,
            #btn-shrink:hover {
                border-color: var(--primary-red); /* طلایی — حس توپ شماره ۱ / لبه میز */
                background: linear-gradient(145deg, rgba(30, 30, 32, 0.95), rgba(15, 15, 16, 0.95));
                box-shadow: 0 0 12px rgba(202,0,0,0.35);
            }

            #btn-expand:active,
            #btn-shrink:active {
                transform: scale(0.92);
            }

            #btn-expand svg,
            #btn-shrink svg {
                width: 15px;
                height: 15px;
                stroke: currentColor;
            }

            #video-container:fullscreen,
            #video-container:-webkit-full-screen,
            #video-container:-moz-full-screen,
            #video-container:-ms-fullscreen {
                width: 100vw;
                height: 100vh;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center; /* وسط‌چین عمودی */
                background: #000; /* تا فضای خالی بالا/پایین مشکی بمونه نه سفید */
            }

            #video-container:fullscreen .aspect-video,
            #video-container:-webkit-full-screen .aspect-video,
            #video-container:-moz-full-screen .aspect-video,
            #video-container:-ms-fullscreen .aspect-video {
                width: 100%;
                max-height: 100vh;
            }

            #video-container:fullscreen iframe,
            #video-container:-webkit-full-screen iframe,
            #video-container:-moz-full-screen iframe,
            #video-container:-ms-fullscreen iframe {
                width: 100%;
                height: 100%;
            }

            /* باکس اسکور رو هم در حالت fullscreen درست جا بدید */
            #video-container:fullscreen #my-custom-box,
            #video-container:-webkit-full-screen #my-custom-box {
                position: absolute;
                bottom: 1rem;
            }

            #video-container.force-landscape {
                position: fixed !important;
                top: 0; left: 0;
                width: 100vh !important;
                height: 100vw !important;
                transform: rotate(90deg) translateY(-100%);
                transform-origin: top left;
                z-index: 9999;
            }

            @media (max-width: 768px) {
                .h_iframe-aparat_embed_frame {
                    top: 50% !important;
                    transform: translateY(-50%) !important;
                }
            }
        </style>
    <?php }
}