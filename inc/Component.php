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


    public function render_category_features16($news, $class = 'container !w-[92%] mx-auto md:!w-[100%] !max-w-[1560px] !mt-10')
    { ?>
        <div class="md:!h-[520px]  !rounded-2xl !p-0 md:!p-1.5 <?= $class ?>">
            <div class="flex flex-col-reverse md:flex-row w-full !h-full gap-0">

                <!-- ستون کناری — لیست خبری با خط زمانی -->
                <div class="w-full md:!w-[35%] !bg-[#111] md:!rounded-r-2xl flex flex-col h-full !p-4 md:!p-5">


                    <!-- لیست اخبار با خط زمانی -->
                    <div class="relative flex flex-col justify-start flex-1 gap-10 md:gap-0">
                        <!-- خط راهنمای عمودی — نازک‌تر -->
                        <div class="hidden md:block absolute top-0 bottom-0 right-[7px] w-[1.5px] !bg-gradient-to-b !from-[#CA0000]/40 !via-white/10 !to-white/5"></div>

                        <?php
                        $limit = min(3, count($news) - 1);
                        for ($i = 1; $i <= $limit; $i++) {
                            $isFirst = $i === 1;
                            $isLast = $i === $limit;
                            ?>
                            <a href="<?= $news[$i]->url ?>"
                               class="group relative flex items-center gap-2.5 md:gap-3 py-1.5 md:!py-3 <?= $isFirst ? 'first:pt-0' : '' ?> <?= $isLast ? 'last:pb-0' : '' ?>">

                                <!-- دایره راهنما — با افکت درخشش -->
                                <span class="!mr-[1px] hidden md:flex relative z-10 shrink-0 w-3 h-3 rounded-full
                                <?= $isFirst
                                    ? '!bg-[#CA0000] shadow-[0_0_8px_rgba(202,0,0,0.5)]'
                                    : '!bg-white/10 border border-white/10' ?>
                                    hidden md:flex relative z-10 shrink-0 w-3.5 h-3.5 rounded-full mt-1.5 !bg-[#CA0000] pulse-dot

">
                            </span>

                                <!-- عکس — بزرگتر و با فریم گرد -->
                                <div class="w-[90px] h-[65px] md:w-[130px] md:h-[75px] rounded-xl overflow-hidden shrink-0
                                        ring-1 ring-white/[0.04] group-hover:ring-[#CA0000]/30 transition-all duration-500">
                                    <img class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 ease-out"
                                         src="<?= $news[$i]->thumbnail_url ?? '' ?>"
                                         alt="<?= $news[$i]->post_title ?? '' ?>"
                                         loading="lazy">
                                </div>

                                <!-- محتوا -->
                                <div class="flex-1 !mr-10 min-w-0">
                                    <?= $this->render_category_time($news[$i]->categoryName ?? '',$news[$i]->time_ago ?? '') ?>
                                    <h4 class="!text-[15px] md:text-[15px] font-semibold text-white/85 leading-snug line-clamp-2
                                           group-hover:text-white transition-colors duration-200">
                                        <?= $news[$i]->post_title ?? '' ?>
                                    </h4>
                                </div>

                                <!-- فلش — نرم‌تر -->
                                <svg class="w-3 h-3 text-white/10 group-hover:text-[#CA0000] transition-all duration-300 rotate-180 shrink-0
                                        group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>


                            <?php if (!$isLast) { ?>
                                <div class="block h-px !mb-3 !bg-white/[0.06] mr-[26px]"></div>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </div>

                <!-- خبر اصلی — سینمایی‌تر -->
                <?php if (!empty($news)) : ?>
                    <a href="<?= $news[0]->url ?>"
                       class="group relative w-full md:!w-[65%] h-[230px] md:h-full overflow-hidden">

                        <img src="<?= $news[0]->thumbnail_url ?? '' ?>"
                             alt="<?= $news[0]->post_title ?? '' ?>"
                             class="w-full h-full object-cover transition-all duration-700
                                group-hover:scale-105"
                             loading="lazy">

                        <!-- اوورلی — عمیق‌تر -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/50 via-40% to-transparent"></div>

                        <!-- نوار قرمز بالای عکس -->
                        <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-[#CA0000] via-[#CA0000]/50 to-transparent"></div>


                        <!-- متن اصلی — با فاصله بیشتر -->
                        <div class="absolute bottom-0 left-0 right-0 p-5 md:p-10 z-10 max-w-[92%] md:max-w-[85%]">
                            <h3 class="text-xl md:text-[32px] font-black text-white leading-[1.1] line-clamp-2
                                   drop-shadow-2xl">
                                <?= $news[0]->post_title ?? '' ?>
                            </h3>
                            <div class="flex items-center gap-3 mt-4">
                                <div class="flex items-center gap-2 text-xs md:text-sm text-white/60">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#CA0000]"></span>
                                    <?= $news[0]->categoryName ?? '' ?>
                                    <span class="text-white/20">•</span>
                                    <?= $news[0]->time_ago ?? '' ?>
                                </div>
                                <span class="inline-flex items-center gap-1.5 text-white/40 text-sm font-medium
                                         group-hover:text-white group-hover:gap-3 transition-all duration-300">
                                ادامه
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" class="rotate-180">
                                    <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </span>
                            </div>
                        </div>
                    </a>
                <?php endif; ?>

            </div>
        </div>
    <?php }

    public function render_category_time($categoryName,$time_ago)
    { ?>
        <div class="flex items-center gap-1.5 mb-0.5">
            <span class="!text-[12px] text-[#CA0000] font-semibold tracking-wide"><?= $categoryName ?? '' ?></span>
            <span class="!text-[11px] text-white/15">•</span>
            <span class="!text-[11px] text-white/25"><?= $time_ago ?? '' ?></span>
        </div>
    <?php }

    public function render_category_features5($news, $class = 'container !w-[92%] mx-auto md:!w-full md:max-h-[507px] max-w-[1560px] !p-0 rounded-none md:rounded-lg !mt-10')
    { ?>
        <div class=" <?= $class ?>">
            <div class="flex flex-col-reverse md:flex-row w-full gap-3 md:gap-4 h-full">

                <!-- ========== بخش کناری (3 خبر کوچک) ========== -->
                <div class="w-full md:w-[35%] flex flex-col gap-3 h-full">
                    <?php
                    $limit = min(3, count($news) - 1);
                    for ($i = 1; $i <= $limit; $i++) {
                        ?>
                        <a href="<?= $news[$i]->url ?>"
                           class="group flex w-full h-[110px] md:h-[32%] rounded-xl overflow-hidden
                              bg-[var(--surface-box)] transition-all duration-300
                              hover:shadow-lg hover:-translate-y-0.5">

                            <!-- متن -->
                            <div class="w-[60%] md:w-[55%] flex flex-col justify-between p-3">
                                <h4 class="text-sm md:text-base font-medium text-[var(--primary-white)]
                                       line-clamp-2 group-hover:text-[var(--primary-red)] transition-colors">
                                    <?= $news[$i]->post_title ?? '' ?>
                                </h4>
                                <div class="text-xs mt-2 opacity-70">
                                    <?= $this->category_and_time(
                                        $news[$i]->categoryName ?? '',
                                        $news[$i]->time_ago ?? '',
                                        'var(--primary-red)',
                                        'var(--primary-white)',
                                        50,
                                        'flex'
                                    ) ?>
                                </div>
                            </div>

                            <!-- عکس -->
                            <div class="w-[40%] md:w-[45%] h-full overflow-hidden">
                                <img class="w-full h-full object-cover transition-transform duration-500
                                        group-hover:scale-110"
                                     src="<?= $news[$i]->thumbnail_url ?? '' ?>"
                                     alt="<?= $news[$i]->post_title ?? '' ?>"
                                     loading="lazy">
                            </div>
                        </a>
                    <?php } ?>
                </div>

                <!-- ========== بخش اصلی (خبر بزرگ) ========== -->
                <?php if (!empty($news)) : ?>
                    <a href="<?= $news[0]->url ?>"
                       class="group relative w-full md:w-[65%] h-[192px] md:h-full
                          rounded-xl overflow-hidden">

                        <!-- عکس -->
                        <img src="<?= $news[0]->thumbnail_url ?? '' ?>"
                             alt="<?= $news[0]->post_title ?? '' ?>"
                             class="w-full h-full object-cover transition-transform duration-700
                                group-hover:scale-105"
                             loading="lazy">

                        <!-- گرادینت روی عکس -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent
                                opacity-80 group-hover:opacity-90 transition-opacity"></div>

                        <!-- متن روی عکس -->
                        <div class="absolute bottom-0 left-0 right-0 p-4 md:p-6 z-10">
                            <h3 class="text-lg md:text-2xl font-bold text-white line-clamp-2
                                   group-hover:underline decoration-[var(--primary-red)] underline-offset-4">
                                <?= $news[0]->post_title ?? '' ?>
                            </h3>
                            <div class="text-xs md:text-sm mt-2 text-white/80">
                                <?= $this->category_and_time(
                                    $news[0]->categoryName ?? '',
                                    $news[0]->time_ago ?? '',
                                    'var(--primary-white)',
                                    'var(--primary-white)'
                                ) ?>
                            </div>
                        </div>
                    </a>
                <?php endif; ?>

            </div>
        </div>
    <?php }

    public function render_category_features1($news,$class='container !w-[92%] mx-auto md:!w-[100%]  md:!h-[507px] !max-w-[1560px] !p-0 rounded-none md:rounded-lg !mt-10')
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

    public function render_banner($b)
    {
        ?>
        <div class=" container !mb-15 !w-[92%] !p-0 mx-auto md:!w-[100%] !max-w-[1560px] !mt-10">
            <div class="bm-banner" >
                <div class="bm-banner__felt"></div>
                <div class="bm-banner__rail"></div>
                <div class="bm-banner__rail !top-0"></div>

                <!-- لنگر ثابت برندینگ: کوچک، ساکت، بدون رقابت با صحنه -->
                <div class="bm-banner__brand-anchor">
                    <img src="<?= AS_DIR_VIEW_URL.'assets/images/logo-market.png' ?>" alt="<?= esc_attr($b['titleRaw']) ?>" />
                </div>

                <div class="bm-banner__inner">

                    <div class="bm-banner__text">
                        <span class="bm-banner__eyebrow"><?= esc_html($b['eyebrow']) ?></span>
                        <h3 class="bm-banner__title"><?= esc_html($b['restTitle']) ?> <span><?= esc_html($b['lastWord']) ?></span></h3>
                        <div class="bm-banner__rule"></div>
                        <p class="bm-banner__tagline"><?= esc_html($b['tagline']) ?></p>
                        <?= $this->render_btn($b['shopLink'],esc_html($b['ctaText'])) ?>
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

    public function render_ranking1($rankingDB,$title , $id , $class = '')
    { ?>

            <style>
                :root{
                    --bg-page:#0b0c0e;
                    --bg-sidebar:#101113;
                    --bg-panel:#151619;
                    --bg-row:#17181b;
                    --bg-row-hover:#1d1e22;
                    --line:#232428;
                    --line-strong:#2c2d32;
                    --text-main:#f2f3f5;
                    --text-dim:#9799a1;
                    --text-faint:#57585f;
                    --accent:#ca0000;
                    --accent-light:#ff3b3b;
                    --accent-tint:rgba(202,0,0,.12);
                    --gold:#e8b64c;
                    --silver:#c3c7cd;
                    --bronze:#c9895a;
                    --up:#3aa66b;
                    --down:#c94b4b;
                }





                .sidebar{ width:96px; background:var(--bg-sidebar); border-left:1px solid var(--line); flex-shrink:0; }

                .main{ flex:1; padding:36px 44px 72px; max-width:980px; margin:0 auto; }

                h1{ font-size:24px; font-weight:700; letter-spacing:-.3px; line-height:1.4; }


                /* medal badge used inline on top-3 rows */
                .medal{
                    width:34px; height:34px; border-radius:10px;
                    display:flex; align-items:center; justify-content:center;
                    font-weight:800; font-size:14px; flex-shrink:0;
                }
                .row.rank-1 .medal{ background:linear-gradient(155deg,#ffe3b0,var(--gold)); color:#4a3407; }
                .row.rank-2 .medal{ background:linear-gradient(155deg,#eef0f3,var(--silver)); color:#3b3d42; }
                .row.rank-3 .medal{ background:linear-gradient(155deg,#f0c79a,var(--bronze)); color:#4a2c10; }

                .row.rank-1{ border-color:#4a3b1c; background:linear-gradient(90deg, rgba(232,182,76,.08), var(--bg-row) 65%); }
                .row.rank-2{ border-color:#37383d; background:linear-gradient(90deg, rgba(199,203,209,.06), var(--bg-row) 65%); }
                .row.rank-3{ border-color:#3d2c1d; background:linear-gradient(90deg, rgba(201,137,90,.07), var(--bg-row) 65%); }



                .list{ display:flex; flex-direction:column; gap:8px; }

                .row{
                    position:relative; display:flex; align-items:center;
                    background:var(--bg-row); border:1px solid var(--line); border-radius:12px;
                    padding:12px 18px;
                    transition:background .15s ease, border-color .15s ease;
                }
                .row:hover{ background:var(--bg-row-hover); border-color:var(--line-strong); }

                .rank-num{
                    width:34px; text-align:center; font-weight:700; font-size:14px; color:var(--text-dim); flex-shrink:0;
                }

                .avatar{
                    width:38px; height:38px; border-radius:50%;
                    background:#212225; border:1px solid var(--line);
                    display:flex; align-items:center; justify-content:center;
                    color:var(--text-faint); flex-shrink:0; margin-inline-start:14px;
                }
                .avatar svg{ width:18px; height:18px; opacity:.5; }

                .name-block{ flex:1; margin-inline-start:14px; min-width:0; }
                .name{ font-size:14px; font-weight:600; color:var(--text-main); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
                .handle{ font-size:11px; color:var(--text-faint); direction:ltr; text-align:right; unicode-bidi:isolate; margin-top:1px; }


                @media (max-width:720px){
                    .sidebar{ display:none; }
                    .main{ padding:24px 16px 48px; }
                }
            </style>


        <div class="sidebar"></div>

        <div class="main">

            <div class="list">

                <div class="row rank-1">
                    <div class="medal">۱</div>
                    <div class="avatar">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 4.9-2.2 4.9-4.9S14.7 2.2 12 2.2 7.1 4.4 7.1 7.1 9.3 12 12 12zm0 2.5c-3.3 0-9.8 1.6-9.8 4.9v2.4h19.6v-2.4c0-3.3-6.5-4.9-9.8-4.9z"/></svg>
                    </div>
                    <div class="name-block">
                        <div class="name">testuser</div>
                        <div class="handle">testuser</div>
                    </div>
                    <div class="trend"><span class="trend-pill trend-flat">—</span></div>
                    <div class="score">۲٬۴۸۰</div>
                </div>

                <div class="row rank-2">
                    <div class="medal">۲</div>
                    <div class="avatar">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 4.9-2.2 4.9-4.9S14.7 2.2 12 2.2 7.1 4.4 7.1 7.1 9.3 12 12 12zm0 2.5c-3.3 0-9.8 1.6-9.8 4.9v2.4h19.6v-2.4c0-3.3-6.5-4.9-9.8-4.9z"/></svg>
                    </div>
                    <div class="name-block">
                        <div class="name">user new1</div>
                        <div class="handle">user new1</div>
                    </div>
                    <div class="trend"><span class="trend-pill trend-up"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M12 19V5M5 12l7-7 7 7"/></svg>1</span></div>
                    <div class="score">۲٬۳۱۰</div>
                </div>

                <div class="row rank-3">
                    <div class="medal">۳</div>
                    <div class="avatar">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 4.9-2.2 4.9-4.9S14.7 2.2 12 2.2 7.1 4.4 7.1 7.1 9.3 12 12 12zm0 2.5c-3.3 0-9.8 1.6-9.8 4.9v2.4h19.6v-2.4c0-3.3-6.5-4.9-9.8-4.9z"/></svg>
                    </div>
                    <div class="name-block">
                        <div class="name">leila</div>
                        <div class="handle">leila</div>
                    </div>
                    <div class="trend"><span class="trend-pill trend-down"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M12 5v14M5 12l7 7 7-7"/></svg>1</span></div>
                    <div class="score">۲٬۱۹۰</div>
                </div>

                <div class="row">
                    <div class="rank-num">۴</div>
                    <div class="avatar">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 4.9-2.2 4.9-4.9S14.7 2.2 12 2.2 7.1 4.4 7.1 7.1 9.3 12 12 12zm0 2.5c-3.3 0-9.8 1.6-9.8 4.9v2.4h19.6v-2.4c0-3.3-6.5-4.9-9.8-4.9z"/></svg>
                    </div>
                    <div class="name-block">
                        <div class="name">user test 8</div>
                        <div class="handle">user test 8</div>
                    </div>
                    <div class="trend"><span class="trend-pill trend-up"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M12 19V5M5 12l7-7 7 7"/></svg>2</span></div>
                    <div class="score">۱٬۹۸۰</div>
                </div>

                <div class="row">
                    <div class="rank-num">۵</div>
                    <div class="avatar">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 4.9-2.2 4.9-4.9S14.7 2.2 12 2.2 7.1 4.4 7.1 7.1 9.3 12 12 12zm0 2.5c-3.3 0-9.8 1.6-9.8 4.9v2.4h19.6v-2.4c0-3.3-6.5-4.9-9.8-4.9z"/></svg>
                    </div>
                    <div class="name-block">
                        <div class="name">user test 10</div>
                        <div class="handle">user test 10</div>
                    </div>
                    <div class="trend"><span class="trend-pill trend-down"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M12 5v14M5 12l7 7 7-7"/></svg>1</span></div>
                    <div class="score">۱٬۸۶۰</div>
                </div>

                <div class="row">
                    <div class="rank-num">۶</div>
                    <div class="avatar">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 4.9-2.2 4.9-4.9S14.7 2.2 12 2.2 7.1 4.4 7.1 7.1 9.3 12 12 12zm0 2.5c-3.3 0-9.8 1.6-9.8 4.9v2.4h19.6v-2.4c0-3.3-6.5-4.9-9.8-4.9z"/></svg>
                    </div>
                    <div class="name-block">
                        <div class="name">user 6</div>
                        <div class="handle">user 6</div>
                    </div>
                    <div class="trend"><span class="trend-pill trend-flat">—</span></div>
                    <div class="score">۱٬۷۴۰</div>
                </div>

                <div class="row">
                    <div class="rank-num">۷</div>
                    <div class="avatar">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 4.9-2.2 4.9-4.9S14.7 2.2 12 2.2 7.1 4.4 7.1 7.1 9.3 12 12 12zm0 2.5c-3.3 0-9.8 1.6-9.8 4.9v2.4h19.6v-2.4c0-3.3-6.5-4.9-9.8-4.9z"/></svg>
                    </div>
                    <div class="name-block">
                        <div class="name">user 11</div>
                        <div class="handle">user 11</div>
                    </div>
                    <div class="trend"><span class="trend-pill trend-up"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M12 19V5M5 12l7-7 7 7"/></svg>3</span></div>
                    <div class="score">۱٬۶۲۰</div>
                </div>

                <div class="row">
                    <div class="rank-num">۹</div>
                    <div class="avatar">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.7 0 4.9-2.2 4.9-4.9S14.7 2.2 12 2.2 7.1 4.4 7.1 7.1 9.3 12 12 12zm0 2.5c-3.3 0-9.8 1.6-9.8 4.9v2.4h19.6v-2.4c0-3.3-6.5-4.9-9.8-4.9z"/></svg>
                    </div>
                    <div class="name-block">
                        <div class="name">نیما اکرمی</div>
                        <div class="handle">Nima Akrami</div>
                    </div>
                    <div class="trend"><span class="trend-pill trend-flat">—</span></div>
                    <div class="score">۱٬۳۹۰</div>
                </div>

            </div>

        </div>

    <?php }

    public function render_ranking($rankingDB, $title, $id, $class = '')
    {
        if (empty($rankingDB)) {
            return;
        }
        ob_start();
        ?>
        <section id="<?= $id.'_'.$class ?>" class="<?= $class ?> tab-content ranking-list-wrapper dark !text-[var(--primary-white)]">
            <style>
                :root{
                    --bg-page:#0b0c0e;
                    --bg-panel:#151619;
                    --bg-row:#16171a;
                    --bg-row-hover:#1b1c20;
                    --line:#232428;
                    --line-strong:#303136;
                    --text-main:#f5f5f6;
                    --text-dim:#8b8d96;
                    --text-faint:#54565f;
                    --accent:#ca0000;
                    --accent-light:#ff4d4d;
                    --accent-dim:#7a0000;
                    --accent-tint:rgba(202,0,0,.10);
                    --shadow-color:rgba(0,0,0,.35);
                }

                .ranking-list-wrapper .main{ flex:1; padding:40px 44px 80px; max-width:960px; margin:0 auto; }

                .ranking-list-wrapper .heading-wrapper{ display:flex; align-items:center; justify-content:space-between; margin-bottom:26px; width:100%; }
                .ranking-list-wrapper h3{
                    font-size:20px; font-weight:700; letter-spacing:-.2px; line-height:1.4;
                    position:relative; padding-inline-start:14px; margin:0;
                }
                .ranking-list-wrapper h3::before{
                    content:""; position:absolute; inset-inline-start:0; top:2px; bottom:2px;
                    width:3px; border-radius:2px; background:var(--accent);
                }
                .ranking-list-wrapper .info-btn{
                    width:34px; height:34px; border-radius:9px;
                    background:var(--bg-panel); border:1px solid var(--line); color:var(--text-dim);
                    display:flex; align-items:center; justify-content:center;
                    font-style:italic; font-weight:700; font-size:13px; cursor:pointer;
                    transition:border-color .15s ease, color .15s ease;
                }
                .ranking-list-wrapper .info-btn:hover{ border-color:var(--accent); color:var(--accent-light); }

                .ranking-list-wrapper .list{ display:flex; flex-direction:column; gap:10px; }

                .ranking-list-wrapper .row-link{ text-decoration:none; display:block; }

                .ranking-list-wrapper .row{
                    position:relative; display:flex; align-items:center;
                    background:var(--bg-row); border:1px solid var(--line); border-radius:12px;
                    padding:13px 20px;
                    transition:background .18s ease, border-color .18s ease, transform .18s ease, box-shadow .18s ease;
                }
                .ranking-list-wrapper .row:hover{
                    background:var(--bg-row-hover); border-color:var(--line-strong);
                    transform:translateY(-1px);
                    box-shadow:0 8px 20px -12px var(--shadow-color);
                }

                /* rank number: quiet, tabular, monospace feel for real leaderboard read */
                .ranking-list-wrapper .rank-num{
                    width:30px; text-align:center; flex-shrink:0;
                    font-size:14px; font-weight:600; color:var(--text-dim);
                    font-variant-numeric:tabular-nums;
                }

                /* medal: clean ring badge instead of a heavy gradient blob */
                .ranking-list-wrapper .medal{
                    width:32px; height:32px; border-radius:9px; flex-shrink:0;
                    display:flex; align-items:center; justify-content:center;
                    font-weight:800; font-size:14px; font-variant-numeric:tabular-nums;
                    border:1.5px solid var(--accent);
                    background:var(--accent-tint);
                    color:var(--accent-light);
                }
                .ranking-list-wrapper .row.rank-1 .medal{
                    background:var(--accent); border-color:var(--accent); color:#fff;
                    align-self:flex-end;
                    margin-bottom:24px;
                }
                .ranking-list-wrapper .row.rank-2 .medal{ opacity:.92; }
                .ranking-list-wrapper .row.rank-3 .medal{ opacity:.8; }

                .ranking-list-wrapper .row.rank-1{
                    border-color:var(--accent-dim);
                    background:linear-gradient(90deg, var(--accent-tint), var(--bg-row) 60%);
                }
                .ranking-list-wrapper .row.rank-2{
                    border-color:#3a1414;
                    background:linear-gradient(90deg, rgba(202,0,0,.06), var(--bg-row) 60%);
                }
                .ranking-list-wrapper .row.rank-3{
                    border-color:#2f1414;
                    background:linear-gradient(90deg, rgba(202,0,0,.04), var(--bg-row) 60%);
                }

                .ranking-list-wrapper .avatar{
                    width:52px; height:52px; border-radius:50%;
                    background:#1d1e22; border:1px solid var(--line);
                    display:flex; align-items:center; justify-content:center;
                    color:var(--text-faint); flex-shrink:0; margin-inline-start:16px;
                    overflow:hidden;
                }
                .ranking-list-wrapper .avatar svg{ width:24px; height:24px; opacity:.5; }
                .ranking-list-wrapper .avatar img{ width:100%; height:100%; object-fit:cover; border-radius:50%; }
                .ranking-list-wrapper .avatar-initial{
                    font-size:16px; font-weight:700; color:var(--accent-light);
                    letter-spacing:0; text-transform:uppercase;
                }

                /* --- رتبه ۱: عکس بزرگ‌تر با قاب هایلایت که از بالای کادر بیرون می‌زند --- */
                .ranking-list-wrapper .row.rank-1{
                    margin-top:36px;
                    overflow:visible;
                    z-index:2;
                    padding-inline-start:24px;
                }
                .ranking-list-wrapper .row.rank-1 .avatar{
                    width:84px; height:116px;
                    border-radius:16px 16px 6px 6px;
                    align-self:flex-end;
                    margin-top:-36px;
                    margin-inline-start:16px;
                    background:#1d1e22;
                    border:1.5px solid var(--accent);
                    box-shadow:0 10px 24px -10px rgba(202,0,0,.45);
                    overflow:hidden;
                }
                .ranking-list-wrapper .row.rank-1 .avatar img{
                    border-radius:14.5px 14.5px 4.5px 4.5px;
                    object-fit:cover;
                    object-position:top;
                }
                .ranking-list-wrapper .row.rank-1 .avatar svg{ width:30px; height:30px; opacity:.7; }
                .ranking-list-wrapper .row.rank-1 .avatar-initial{ font-size:30px; }
                /* --- پایان بخش رتبه ۱ --- */

                .ranking-list-wrapper .name-block{ flex:1; margin-inline-start:16px; min-width:0; }
                .ranking-list-wrapper .name{
                    font-size:14.5px; font-weight:600; color:var(--text-main);
                    white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
                    letter-spacing:-.1px;
                }
                .ranking-list-wrapper .row.rank-1 .name{ font-size:16px; }

                @media (max-width:720px){
                    .ranking-list-wrapper .main{ padding:28px 16px 56px; }
                    .ranking-list-wrapper .row{ padding:12px 14px; }
                    .ranking-list-wrapper .avatar{ width:44px; height:44px; margin-inline-start:12px; }
                    .ranking-list-wrapper .row.rank-1 .avatar{ width:68px; height:94px; }
                }
            </style>

            <div class="main">

                <div class="heading-wrapper">
                    <h3><?= $title ?></h3>
                    <span class="info-btn" aria-label="راهنما">i</span>
                </div>

                <div class="list">
                    <?php foreach ($rankingDB as $i => $result) :
                        foreach ($result as $item) :
                            $rankClass = '';
                            if ($i == 1) {
                                $rankClass = 'rank-1';
                            } elseif ($i == 2) {
                                $rankClass = 'rank-2';
                            } elseif ($i == 3) {
                                $rankClass = 'rank-3';
                            }
                            $playerName = $item['name'] ?? '';
                            $initial = $playerName !== '' ? mb_substr(trim($playerName), 0, 1, 'UTF-8') : '?';
                            ?>
                            <a href="<?= $item['page_url'] ?? '#' ?>" class="row-link">
                                <div class="row <?= $rankClass ?>">

                                    <?php if ($rankClass) : ?>
                                        <div class="medal"><?= $i ?></div>
                                    <?php else : ?>
                                        <div class="rank-num"><?= $i ?></div>
                                    <?php endif; ?>

                                    <div class="avatar">
                                        <?php if (!empty($item['avatar_url'])) : ?>
                                            <img src="<?= $item['avatar_url'] ?>" alt="<?= $playerName ?>">
                                        <?php else : ?>
                                            <span class="avatar-initial"><?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="name-block">
                                        <div class="name"><?= $playerName ?></div>
                                    </div>

                                </div>
                            </a>
                        <?php
                        endforeach;
                    endforeach;
                    ?>
                </div>

            </div>
        </section>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function render_player_ranking_card_with_top_accent()
    {
        ob_start();
        ?>
        <div class="h-1.5 rounded-t-2xl bg-gradient-to-l from-red-700 via-red-600 to-red-800"></div>
    <?php
        $output = ob_get_clean();
        return $output;
    }
    public function render_player_ranking_card2($rankingDB, $title, $id, $class = '')
    {
        if (empty($rankingDB)) {
            return;
        }
        ob_start();
        ?>
        <section id="<?= $id.'_'.$class ?>" class="<?= $class ?> tab-content ranking-list-wrapper dark !text-[var(--primary-white)]">
            <style>
                :root{
                    --bg-page:#0b0c0e;
                    --bg-panel:#151619;
                    --bg-row:#16171a;
                    --bg-row-hover:#1b1c20;
                    --line:#232428;
                    --line-strong:#303136;
                    --text-main:#f5f5f6;
                    --text-dim:#8b8d96;
                    --text-faint:#54565f;
                    --accent:#ca0000;
                    --accent-light:#ff4d4d;
                    --accent-dim:#7a0000;
                    --accent-tint:rgba(202,0,0,.10);
                    --shadow-color:rgba(0,0,0,.35);
                }

                .ranking-list-wrapper .rl-main{ flex:1;
                    /*padding:32px 36px 64px;*/
                    padding:32px 5px;
                    max-width:960px; margin:0 auto; }

                .ranking-list-wrapper .rl-heading-wrapper{ display:flex; align-items:center; justify-content:space-between; margin-bottom:26px; width:100%; }
                .ranking-list-wrapper h3{
                    font-size:20px; font-weight:700; letter-spacing:-.2px; line-height:1.4;
                    position:relative; padding-inline-start:14px; margin:0;
                }
                .ranking-list-wrapper h3::before{
                    content:""; position:absolute; inset-inline-start:0; top:2px; bottom:2px;
                    width:3px; border-radius:2px; background:var(--accent);
                }
                .ranking-list-wrapper .rl-info-btn{
                    width:34px; height:34px; border-radius:9px;
                    background:var(--bg-panel); border:1px solid var(--line); color:var(--text-dim);
                    display:flex; align-items:center; justify-content:center;
                    font-style:italic; font-weight:700; font-size:13px; cursor:pointer;
                    transition:border-color .15s ease, color .15s ease;
                }
                .ranking-list-wrapper .rl-info-btn:hover{ border-color:var(--accent); color:var(--accent-light); }

                .ranking-list-wrapper .rl-list{ display:flex; flex-direction:column; gap:5px; }

                .ranking-list-wrapper .rl-row-link{ text-decoration:none; display:block; }

                .ranking-list-wrapper .rl-row{
                    position:relative; display:flex; align-items:center;
                    background:var(--bg-row); border:1px solid var(--line); border-radius:12px;
                    padding:13px 20px;
                    transition:background .18s ease, border-color .18s ease, transform .18s ease, box-shadow .18s ease;
                }
                .ranking-list-wrapper .rl-row:hover{
                    background:var(--bg-row-hover); border-color:var(--line-strong);
                    transform:translateY(-1px);
                    box-shadow:0 8px 20px -12px var(--shadow-color);
                }

                .ranking-list-wrapper .rl-rank-num{
                    width:30px; text-align:center; flex-shrink:0;
                    font-size:14px; font-weight:600; color:var(--text-dim);
                    font-variant-numeric:tabular-nums;
                }

                .ranking-list-wrapper .rl-medal{
                    width:32px; height:32px; border-radius:9px; flex-shrink:0;
                    display:flex; align-items:center; justify-content:center;
                    font-weight:800; font-size:14px; font-variant-numeric:tabular-nums;
                    border:1.5px solid var(--accent);
                    background:var(--accent-tint);
                    color:var(--accent-light);
                }
                .ranking-list-wrapper .rl-row.rank-1 .rl-medal{
                    background:var(--accent); border-color:var(--accent); color:#fff;
                    align-self:flex-end;
                    margin-bottom:24px;
                }
                .ranking-list-wrapper .rl-row.rank-2 .rl-medal{ opacity:.92; }
                .ranking-list-wrapper .rl-row.rank-3 .rl-medal{ opacity:.8; }

                .ranking-list-wrapper .rl-row.rank-1{
                    margin-top:36px;
                    overflow:visible;
                    z-index:2;
                    padding-inline-start:24px;
                    border-color:var(--accent-dim);
                    background:linear-gradient(90deg, var(--accent-tint), var(--bg-row) 60%);
                }
                .ranking-list-wrapper .rl-row.rank-2{
                    border-color:#3a1414;
                    background:linear-gradient(90deg, rgba(202,0,0,.06), var(--bg-row) 60%);
                }
                .ranking-list-wrapper .rl-row.rank-3{
                    border-color:#2f1414;
                    background:linear-gradient(90deg, rgba(202,0,0,.04), var(--bg-row) 60%);
                }

                .ranking-list-wrapper .rl-avatar{
                    width:52px; height:52px; border-radius:50%;
                    background:#1d1e22; border:1px solid var(--line);
                    display:flex; align-items:center; justify-content:center;
                    color:var(--text-faint); flex-shrink:0; margin-inline-start:16px;
                    overflow:hidden;
                }
                .ranking-list-wrapper .rl-avatar svg{ width:24px; height:24px; opacity:.5; }
                .ranking-list-wrapper .rl-avatar img{ width:100%; height:100%; object-fit:cover; border-radius:50%; }
                .ranking-list-wrapper .rl-avatar-initial{
                    font-size:16px; font-weight:700; color:var(--accent-light);
                    letter-spacing:0; text-transform:uppercase;
                }

                .ranking-list-wrapper .rl-row.rank-1 .rl-avatar{
                    width:84px; height:116px;
                    border-radius:16px 16px 6px 6px;
                    align-self:flex-end;
                    margin-top:-36px;
                    margin-inline-start:16px;
                    background:#1d1e22;
                    border:1.5px solid var(--accent);
                    box-shadow:0 10px 24px -10px rgba(202,0,0,.45);
                    overflow:hidden;
                }
                .ranking-list-wrapper .rl-row.rank-1 .rl-avatar img{
                    border-radius:14.5px 14.5px 4.5px 4.5px;
                    object-fit:cover;
                    object-position:top;
                }
                .ranking-list-wrapper .rl-row.rank-1 .rl-avatar svg{ width:30px; height:30px; opacity:.7; }
                .ranking-list-wrapper .rl-row.rank-1 .rl-avatar-initial{ font-size:30px; }

                .ranking-list-wrapper .rl-name-block{ flex:1; margin-inline-start:16px; min-width:0; }
                .ranking-list-wrapper .rl-name{
                    font-size:14.5px; font-weight:600; color:var(--text-main);
                    white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
                    letter-spacing:-.1px;
                }
                .ranking-list-wrapper .rl-row.rank-1 .rl-name{ font-size:16px; }

                @media (max-width:720px){
                    .ranking-list-wrapper .rl-main{ padding:28px 5px; }
                    .ranking-list-wrapper .rl-row{ padding:12px 14px !important; }
                    .ranking-list-wrapper .rl-avatar{ width:44px; height:44px; margin-inline-start:12px; }
                    .ranking-list-wrapper .rl-row.rank-1 .rl-avatar{ width:68px; height:94px; }
                }
                @media (max-width:720px){
                    .ranking-list-wrapper .rl-row.rank-1 {
                        margin-top: 24px;
                        /*padding-inline-start: 5px !important;*/
                    }
                }

            </style>

            <div class="rl-main">

                <div class="rl-heading-wrapper ">
                    <h4><?= $title ?></h4>
                    <span class="rl-info-btn" aria-label="راهنما" title="اطلاعات بیشتر">i</span>
                </div>

                <div class="rl-list">
                    <?php foreach ($rankingDB as $i => $result) :
                        foreach ($result as $item) :
                            $rankClass = '';
                            if ($i == 1) {
                                $rankClass = 'rank-1';
                            } elseif ($i == 2) {
                                $rankClass = 'rank-2';
                            } elseif ($i == 3) {
                                $rankClass = 'rank-3';
                            }
                            $playerName = $item['name'] ?? '';
                            $initial = $playerName !== '' ? mb_substr(trim($playerName), 0, 1, 'UTF-8') : '?';
                            ?>
                            <a href="<?= $item['page_url'] ?? '#' ?>" class="rl-row-link" aria-label="مشاهده پروفایل <?= $playerName ?>">
                                <div class="rl-row !w-full <?= $rankClass ?>">

                                    <?php if ($rankClass) : ?>
                                        <div class="rl-medal"><?= $i ?></div>
                                    <?php else : ?>
                                        <div class="rl-rank-num"><?= $i ?></div>
                                    <?php endif; ?>

                                    <div class="w-[40%]">
                                        <div class="rl-avatar">
                                            <?php if (!empty($item['avatar_url'])) : ?>
                                                <img src="<?= $item['avatar_url'] ?>" alt="آواتار <?= $playerName ?>">
                                            <?php else : ?>
                                                <span class="rl-avatar-initial"><?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="rl-name-block !w-[50%] overflow-hidden">
                                        <div class="rl-name"><?= $playerName ?></div>
                                    </div>

                                </div>
                            </a>
                        <?php
                        endforeach;
                    endforeach;
                    ?>
                </div>

            </div>
        </section>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function render_player_ranking_card($rankingDB, $title, $id, $class = '')
    {
        if (empty($rankingDB)) {
            return;
        }
        ob_start();
        ?>
        <section id="<?= $id . '_' . $class ?>" class="<?= $class ?> tab-content ranking-list-wrapper dark !text-[var(--primary-white)]">
            <style>
                :root{
                    --bg-page:#0b0c0e;
                    --bg-panel:#151619;
                    --bg-row:#16171a;
                    --bg-row-hover:#1b1c20;
                    --line:#232428;
                    --line-strong:#303136;
                    --text-main:#f5f5f6;
                    --text-dim:#8b8d96;
                    --text-faint:#54565f;
                    --accent:#ca0000;
                    --accent-light:#ff4d4d;
                    --accent-dim:#7a0000;
                    --accent-tint:rgba(202,0,0,.10);
                    --shadow-color:rgba(0,0,0,.35);
                }

                .ranking-list-wrapper .rl-main{
                    flex:1;
                    padding:32px 5px;
                    max-width:960px; margin:0 auto;
                }

                /* --- FIX 2: فاصله بین تیتر و آیکون info --- */
                .ranking-list-wrapper .rl-heading-wrapper{
                    display:flex; align-items:center; justify-content:space-between;
                    gap:12px;
                    margin-bottom:26px; width:100%;
                }
                .ranking-list-wrapper h3, .ranking-list-wrapper h4{
                    font-size:20px; font-weight:700; letter-spacing:-.2px; line-height:1.4;
                    position:relative; padding-inline-start:14px; margin:0;
                }
                .ranking-list-wrapper h3::before, .ranking-list-wrapper h4::before{
                    content:""; position:absolute; inset-inline-start:0; top:2px; bottom:2px;
                    width:3px; border-radius:2px; background:var(--accent);
                }
                .ranking-list-wrapper .rl-info-btn{
                    width:34px; height:34px; border-radius:9px; flex-shrink:0;
                    background:var(--bg-panel); border:1px solid var(--line); color:var(--text-dim);
                    display:flex; align-items:center; justify-content:center;
                    font-style:italic; font-weight:700; font-size:13px; cursor:pointer;
                    transition:border-color .15s ease, color .15s ease;
                }
                .ranking-list-wrapper .rl-info-btn:hover{ border-color:var(--accent); color:var(--accent-light); }

                .ranking-list-wrapper .rl-list{ display:flex; flex-direction:column; gap:5px; }

                .ranking-list-wrapper .rl-row-link{ text-decoration:none; display:block; }

                .ranking-list-wrapper .rl-row{
                    position:relative; display:flex; align-items:center;
                    background:var(--bg-row); border:1px solid var(--line); border-radius:12px;
                    padding:13px 20px;
                    transition:background .18s ease, border-color .18s ease, transform .18s ease, box-shadow .18s ease;
                }
                .ranking-list-wrapper .rl-row:hover{
                    background:var(--bg-row-hover); border-color:var(--line-strong);
                    transform:translateY(-1px);
                    box-shadow:0 8px 20px -12px var(--shadow-color);
                }

                .ranking-list-wrapper .rl-rank-num{
                    width:30px; text-align:center; flex-shrink:0;
                    font-size:14px; font-weight:600; color:var(--text-dim);
                    font-variant-numeric:tabular-nums;
                }

                /* FIX 1+3: بج رتبه دیگه جعبه‌ی جداگانه توی flow نیست، بلکه دقیقاً روی
                   گوشه‌ی آواتار می‌شینه (مثل نشان مدال) با یک ring هم‌رنگ پس‌زمینه‌ی ردیف
                   که باعث می‌شه از روی آواتار "جدا" دیده بشه، نه اینکه رویش overlap بشه. */
                .ranking-list-wrapper .rl-avatar-wrap{
                    position:relative; flex-shrink:0; display:flex;
                }
                .ranking-list-wrapper .rl-medal{
                    position:absolute; right:-6px; bottom:-6px;
                    width:24px; height:24px; border-radius:50%;
                    display:flex; align-items:center; justify-content:center;
                    font-weight:800; font-size:12px; font-variant-numeric:tabular-nums;
                    background:var(--accent); color:#fff;
                    border:2px solid var(--bg-row);
                    box-shadow:0 2px 6px rgba(0,0,0,.4);
                }
                .ranking-list-wrapper .rl-row.rank-2 .rl-medal{ opacity:.92; }
                .ranking-list-wrapper .rl-row.rank-3 .rl-medal{ opacity:.85; }
                .ranking-list-wrapper .rl-row.rank-1 .rl-medal{
                    width:30px; height:30px; font-size:14px;
                    right:-8px; bottom:-8px;
                    border:3px solid var(--bg-row);
                    box-shadow:0 4px 10px rgba(202,0,0,.5);
                }

                .ranking-list-wrapper .rl-row.rank-1{
                    margin-top:36px;
                    overflow:visible;
                    z-index:2;
                    padding-inline-start:24px;
                    border-color:var(--accent-dim);
                    background:linear-gradient(90deg, var(--accent-tint), var(--bg-row) 60%);
                    /* FIX 4: سایه‌ی قرمز ملایم دور کل ردیف نفر اول تا از بقیه واضح‌تر جدا بشه */
                    box-shadow:0 0 0 1px var(--accent-dim), 0 12px 28px -16px rgba(202,0,0,.5);
                }
                .ranking-list-wrapper .rl-row.rank-1:hover{
                    box-shadow:0 0 0 1px var(--accent), 0 14px 30px -14px rgba(202,0,0,.6);
                }
                .ranking-list-wrapper .rl-row.rank-2{
                    border-color:#3a1414;
                    background:linear-gradient(90deg, rgba(202,0,0,.06), var(--bg-row) 60%);
                }
                .ranking-list-wrapper .rl-row.rank-3{
                    border-color:#2f1414;
                    background:linear-gradient(90deg, rgba(202,0,0,.04), var(--bg-row) 60%);
                }

                .ranking-list-wrapper .rl-avatar-wrap{ margin-inline-start:16px; }
                .ranking-list-wrapper .rl-avatar{
                    width:52px; height:52px; border-radius:50%;
                    background:#1d1e22; border:1px solid var(--line);
                    display:flex; align-items:center; justify-content:center;
                    color:var(--text-faint); flex-shrink:0;
                    overflow:hidden;
                }
                .ranking-list-wrapper .rl-avatar svg{ width:24px; height:24px; opacity:.5; }
                .ranking-list-wrapper .rl-avatar img{ width:100%; height:100%; object-fit:cover; border-radius:50%; }
                .ranking-list-wrapper .rl-avatar-initial{
                    font-size:16px; font-weight:700; color:var(--accent-light);
                    letter-spacing:0; text-transform:uppercase;
                }

                .ranking-list-wrapper .rl-row.rank-1 .rl-avatar-wrap{
                    align-self:flex-end;
                    margin-top:-36px;
                    margin-inline-start:16px;
                }
                .ranking-list-wrapper .rl-row.rank-1 .rl-avatar{
                    width:84px; height:116px;
                    border-radius:16px 16px 6px 6px;
                    background:#1d1e22;
                    border:1.5px solid var(--accent);
                    box-shadow:0 10px 24px -10px rgba(202,0,0,.45);
                    overflow:hidden;
                }
                .ranking-list-wrapper .rl-row.rank-1 .rl-avatar img{
                    border-radius:14.5px 14.5px 4.5px 4.5px;
                    object-fit:cover;
                    object-position:top;
                }
                .ranking-list-wrapper .rl-row.rank-1 .rl-avatar svg{ width:30px; height:30px; opacity:.7; }
                .ranking-list-wrapper .rl-row.rank-1 .rl-avatar-initial{ font-size:30px; }

                .ranking-list-wrapper .rl-name-block{ flex:1; margin-inline-start:16px; min-width:0; }
                .ranking-list-wrapper .rl-name{
                    font-size:14.5px; font-weight:600; color:var(--text-main);
                    white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
                    letter-spacing:-.1px;
                }
                .ranking-list-wrapper .rl-row.rank-1 .rl-name{ font-size:16px; }

                @media (max-width:720px){
                    .ranking-list-wrapper .rl-main{ padding:28px 5px; }
                    .ranking-list-wrapper .rl-row{ padding:12px 14px !important; }
                    .ranking-list-wrapper .rl-avatar{ width:44px; height:44px; }
                    .ranking-list-wrapper .rl-avatar-wrap{ margin-inline-start:12px; }
                    .ranking-list-wrapper .rl-row.rank-1 .rl-avatar{ width:68px; height:94px; }
                }
                @media (max-width:720px){
                    .ranking-list-wrapper .rl-row.rank-1 {
                        margin-top: 24px;
                    }
                }
            </style>

            <div class="rl-main">

                <div class="rl-heading-wrapper">
                    <h4><?= $title ?></h4>
                </div>

                <div class="rl-list">
                    <?php
                    foreach ($rankingDB as $i => $result) :
                        foreach ($result as $item) :
                            $rankClass = '';
                            if ($i == 1) {
                                $rankClass = 'rank-1';
                            } elseif ($i == 2) {
                                $rankClass = 'rank-2';
                            } elseif ($i == 3) {
                                $rankClass = 'rank-3';
                            }
                            $playerName = $item['name'] ?? '';
                            $initial = $playerName !== '' ? mb_substr(trim($playerName), 0, 1, 'UTF-8') : '?';
                            ?>
                            <a href="<?= $item['page_url'] ?? '#' ?>" class="rl-row-link" aria-label="مشاهده پروفایل <?= $playerName ?>">
                                <div class="rl-row !w-full <?= $rankClass ?>">

<!--                                    --><?php //if (!$rankClass) : ?>
<!--                                        <div class="rl-rank-num">--><?php //= $i ?><!--</div>-->
<!--                                    --><?php //endif; ?>

                                    <div class="w-[40%]">
                                        <div class="rl-avatar-wrap">
                                            <div class="rl-avatar">
                                                <?php if (!empty($item['avatar_url'])) : ?>
                                                    <img src="<?= $item['avatar_url'] ?>" alt="آواتار <?= $playerName ?>">
                                                <?php else : ?>
                                                    <span class="rl-avatar-initial"><?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?></span>
                                                <?php endif; ?>
                                            </div>
<!--                                            --><?php //if ($rankClass) : ?>
                                                <div class="rl-medal"><?= $i ?></div>
<!--                                            --><?php //endif; ?>
                                        </div>
                                    </div>

                                    <div class="rl-name-block !w-[50%] overflow-hidden">
                                        <div class="rl-name"><?= $playerName ?></div>
                                    </div>

                                </div>
                            </a>
                        <?php
                        endforeach;
                    endforeach;
                    ?>
                </div>

            </div>
        </section>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function render_player_ranking_card5($rankingDB, $title, $id, $class = '')
    {
        if (empty($rankingDB)) {
            return;
        }
        ob_start();
        ?>
        <section id="<?= $id . '_' . $class ?>" class="<?= $class ?> tab-content ranking-list-wrapper dark !text-[var(--primary-white)]">
            <style>
                :root{
                    --bg-page:#0b0c0e;
                    --bg-panel:#151619;
                    --bg-row:#16171a;
                    --bg-row-hover:#1b1c20;
                    --line:#232428;
                    --line-strong:#303136;
                    --text-main:#f5f5f6;
                    --text-dim:#8b8d96;
                    --text-faint:#54565f;
                    --accent:#ca0000;
                    --accent-light:#ff4d4d;
                    --accent-dim:#7a0000;
                    --accent-tint:rgba(202,0,0,.10);
                    --shadow-color:rgba(0,0,0,.35);
                }

                .ranking-list-wrapper .rl-main{
                    flex:1;
                    padding:32px 5px;
                    max-width:960px; margin:0 auto;
                }

                /* --- FIX 2: فاصله بین تیتر و آیکون info --- */
                .ranking-list-wrapper .rl-heading-wrapper{
                    display:flex; align-items:center; justify-content:space-between;
                    gap:12px;
                    margin-bottom:26px; width:100%;
                }
                .ranking-list-wrapper h3, .ranking-list-wrapper h4{
                    font-size:20px; font-weight:700; letter-spacing:-.2px; line-height:1.4;
                    position:relative; padding-inline-start:14px; margin:0;
                }
                .ranking-list-wrapper h3::before, .ranking-list-wrapper h4::before{
                    content:""; position:absolute; inset-inline-start:0; top:2px; bottom:2px;
                    width:3px; border-radius:2px; background:var(--accent);
                }
                .ranking-list-wrapper .rl-info-btn{
                    width:34px; height:34px; border-radius:9px; flex-shrink:0;
                    background:var(--bg-panel); border:1px solid var(--line); color:var(--text-dim);
                    display:flex; align-items:center; justify-content:center;
                    font-style:italic; font-weight:700; font-size:13px; cursor:pointer;
                    transition:border-color .15s ease, color .15s ease;
                }
                .ranking-list-wrapper .rl-info-btn:hover{ border-color:var(--accent); color:var(--accent-light); }

                .ranking-list-wrapper .rl-list{ display:flex; flex-direction:column; gap:5px; }

                .ranking-list-wrapper .rl-row-link{ text-decoration:none; display:block; }

                .ranking-list-wrapper .rl-row{
                    position:relative; display:flex; align-items:center;
                    background:var(--bg-row); border:1px solid var(--line); border-radius:12px;
                    padding:13px 20px;
                    transition:background .18s ease, border-color .18s ease, transform .18s ease, box-shadow .18s ease;
                }
                .ranking-list-wrapper .rl-row:hover{
                    background:var(--bg-row-hover); border-color:var(--line-strong);
                    transform:translateY(-1px);
                    box-shadow:0 8px 20px -12px var(--shadow-color);
                }

                .ranking-list-wrapper .rl-rank-num{
                    width:30px; text-align:center; flex-shrink:0;
                    font-size:14px; font-weight:600; color:var(--text-dim);
                    font-variant-numeric:tabular-nums;
                }

                .ranking-list-wrapper .rl-medal{
                    width:32px; height:32px; border-radius:9px; flex-shrink:0;
                    display:flex; align-items:center; justify-content:center;
                    font-weight:800; font-size:14px; font-variant-numeric:tabular-nums;
                    border:1.5px solid var(--accent);
                    background:var(--accent-tint);
                    color:var(--accent-light);
                }
                .ranking-list-wrapper .rl-row.rank-1 .rl-medal{
                    background:var(--accent); border-color:var(--accent); color:#fff;
                    /* FIX 1: حذف align-self:flex-end و margin-bottom
                       قبلا این دو خط باعث می‌شد بج دقیقا وسط آواتار بزرگ نفر اول بیفته.
                       حالا بج مثل بقیه ردیف‌ها وسط‌چین ارتفاع row می‌مونه و روی آواتار نمی‌افته. */
                }
                .ranking-list-wrapper .rl-row.rank-2 .rl-medal{ opacity:.92; }
                .ranking-list-wrapper .rl-row.rank-3 .rl-medal{ opacity:.8; }

                .ranking-list-wrapper .rl-row.rank-1{
                    margin-top:36px;
                    overflow:visible;
                    z-index:2;
                    padding-inline-start:24px;
                    border-color:var(--accent-dim);
                    background:linear-gradient(90deg, var(--accent-tint), var(--bg-row) 60%);
                }
                .ranking-list-wrapper .rl-row.rank-2{
                    border-color:#3a1414;
                    background:linear-gradient(90deg, rgba(202,0,0,.06), var(--bg-row) 60%);
                }
                .ranking-list-wrapper .rl-row.rank-3{
                    border-color:#2f1414;
                    background:linear-gradient(90deg, rgba(202,0,0,.04), var(--bg-row) 60%);
                }

                .ranking-list-wrapper .rl-avatar{
                    width:52px; height:52px; border-radius:50%;
                    background:#1d1e22; border:1px solid var(--line);
                    display:flex; align-items:center; justify-content:center;
                    color:var(--text-faint); flex-shrink:0; margin-inline-start:16px;
                    overflow:hidden;
                }
                .ranking-list-wrapper .rl-avatar svg{ width:24px; height:24px; opacity:.5; }
                .ranking-list-wrapper .rl-avatar img{ width:100%; height:100%; object-fit:cover; border-radius:50%; }
                .ranking-list-wrapper .rl-avatar-initial{
                    font-size:16px; font-weight:700; color:var(--accent-light);
                    letter-spacing:0; text-transform:uppercase;
                }

                .ranking-list-wrapper .rl-row.rank-1 .rl-avatar{
                    width:84px; height:116px;
                    border-radius:16px 16px 6px 6px;
                    align-self:flex-end;
                    margin-top:-36px;
                    margin-inline-start:16px;
                    background:#1d1e22;
                    border:1.5px solid var(--accent);
                    box-shadow:0 10px 24px -10px rgba(202,0,0,.45);
                    overflow:hidden;
                }
                .ranking-list-wrapper .rl-row.rank-1 .rl-avatar img{
                    border-radius:14.5px 14.5px 4.5px 4.5px;
                    object-fit:cover;
                    object-position:top;
                }
                .ranking-list-wrapper .rl-row.rank-1 .rl-avatar svg{ width:30px; height:30px; opacity:.7; }
                .ranking-list-wrapper .rl-row.rank-1 .rl-avatar-initial{ font-size:30px; }

                .ranking-list-wrapper .rl-name-block{ flex:1; margin-inline-start:16px; min-width:0; }
                .ranking-list-wrapper .rl-name{
                    font-size:14.5px; font-weight:600; color:var(--text-main);
                    white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
                    letter-spacing:-.1px;
                }
                .ranking-list-wrapper .rl-row.rank-1 .rl-name{ font-size:16px; }

                /* --- FIX 3: ردیف‌های خالی برای هماهنگی ارتفاع بین ستون‌ها --- */
                .ranking-list-wrapper .rl-row.rl-empty{
                    border-style:dashed;
                    border-color:var(--line);
                    background:transparent;
                    color:var(--text-faint);
                    justify-content:center;
                    font-size:13px;
                }
                .ranking-list-wrapper .rl-row.rl-empty:hover{
                    transform:none; box-shadow:none; background:transparent; border-color:var(--line);
                }

                @media (max-width:720px){
                    .ranking-list-wrapper .rl-main{ padding:28px 5px; }
                    .ranking-list-wrapper .rl-row{ padding:12px 14px !important; }
                    .ranking-list-wrapper .rl-avatar{ width:44px; height:44px; margin-inline-start:12px; }
                    .ranking-list-wrapper .rl-row.rank-1 .rl-avatar{ width:68px; height:94px; }
                }
                @media (max-width:720px){
                    .ranking-list-wrapper .rl-row.rank-1 {
                        margin-top: 24px;
                    }
                }
            </style>

            <div class="rl-main">

                <div class="rl-heading-wrapper">
                    <h4><?= $title ?></h4>
                    <span class="rl-info-btn" aria-label="راهنما" title="اطلاعات بیشتر">i</span>
                </div>

                <div class="rl-list">
                    <?php
                    foreach ($rankingDB as $i => $result) :
                        foreach ($result as $item) :
                            $rankClass = '';
                            if ($i == 1) {
                                $rankClass = 'rank-1';
                            } elseif ($i == 2) {
                                $rankClass = 'rank-2';
                            } elseif ($i == 3) {
                                $rankClass = 'rank-3';
                            }
                            $playerName = $item['name'] ?? '';
                            $initial = $playerName !== '' ? mb_substr(trim($playerName), 0, 1, 'UTF-8') : '?';
                            ?>
                            <a href="<?= $item['page_url'] ?? '#' ?>" class="rl-row-link" aria-label="مشاهده پروفایل <?= $playerName ?>">
                                <div class="rl-row !w-full <?= $rankClass ?>">

                                    <?php if ($rankClass) : ?>
                                        <div class="rl-medal"><?= $i ?></div>
                                    <?php else : ?>
                                        <div class="rl-rank-num"><?= $i ?></div>
                                    <?php endif; ?>

                                    <div class="w-[40%]">
                                        <div class="rl-avatar">
                                            <?php if (!empty($item['avatar_url'])) : ?>
                                                <img src="<?= $item['avatar_url'] ?>" alt="آواتار <?= $playerName ?>">
                                            <?php else : ?>
                                                <span class="rl-avatar-initial"><?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="rl-name-block !w-[50%] overflow-hidden">
                                        <div class="rl-name"><?= $playerName ?></div>
                                    </div>

                                </div>
                            </a>
                        <?php
                        endforeach;
                    endforeach;

                   ?>

                </div>

            </div>
        </section>
        <?php
        $output = ob_get_clean();
        return $output;
    }



    public function render_player_ranking_card1($rankingDB, $title, $id, $class = '')
    {
        if (empty($rankingDB)) {
            return;
        }
        ob_start();
        ?>
        <section id="<?= $id.'_'.$class ?>" class="<?= $class ?> tab-content ranking-list-wrapper dark !text-[var(--primary-white)]">
            <style>
                :root{
                    --bg-page:#0b0c0e;
                    --bg-panel:#151619;
                    --bg-row:#16171a;
                    --bg-row-hover:#1b1c20;
                    --line:#232428;
                    --line-strong:#303136;
                    --text-main:#f5f5f6;
                    --text-dim:#8b8d96;
                    --text-faint:#54565f;
                    --accent:#ca0000;
                    --accent-light:#ff4d4d;
                    --accent-dim:#7a0000;
                    --accent-tint:rgba(202,0,0,.10);
                    --shadow-color:rgba(0,0,0,.35);

                    /* rank medal colors — order carries real meaning here, so each tier gets its own identity */
                    --gold-1:#f5d78b;
                    --gold-2:#b8860b;
                    --silver-1:#e8ebef;
                    --silver-2:#9aa3ad;
                    --bronze-1:#d79a6a;
                    --bronze-2:#8a5327;
                }

                .ranking-list-wrapper .rl-main{
                    flex:1;
                    padding:32px 5px;
                    max-width:960px; margin:0 auto;
                }

                .ranking-list-wrapper .rl-heading-wrapper{ display:flex; align-items:center; justify-content:space-between; margin-bottom:26px; width:100%; }
                .ranking-list-wrapper h3, .ranking-list-wrapper h4{
                    font-size:20px; font-weight:700; letter-spacing:-.2px; line-height:1.4;
                    position:relative; padding-inline-start:14px; margin:0;
                }
                .ranking-list-wrapper h4::before{
                    content:""; position:absolute; inset-inline-start:0; top:2px; bottom:2px;
                    width:3px; border-radius:2px; background:var(--accent);
                }
                .ranking-list-wrapper .rl-info-btn{
                    width:34px; height:34px; border-radius:9px;
                    background:var(--bg-panel); border:1px solid var(--line); color:var(--text-dim);
                    display:flex; align-items:center; justify-content:center;
                    font-style:italic; font-weight:700; font-size:13px; cursor:pointer;
                    transition:border-color .15s ease, color .15s ease;
                }
                .ranking-list-wrapper .rl-info-btn:hover{ border-color:var(--accent); color:var(--accent-light); }

                .ranking-list-wrapper .rl-list{ display:flex; flex-direction:column; gap:5px; }

                .ranking-list-wrapper .rl-row-link{ text-decoration:none; display:block; }

                .ranking-list-wrapper .rl-row{
                    position:relative; display:flex; align-items:center;
                    background:var(--bg-row); border:1px solid var(--line); border-radius:12px;
                    padding:13px 20px;
                    transition:background .18s ease, border-color .18s ease, transform .18s ease, box-shadow .18s ease;
                }
                .ranking-list-wrapper .rl-row:hover{
                    background:var(--bg-row-hover); border-color:var(--line-strong);
                    transform:translateY(-1px);
                    box-shadow:0 8px 20px -12px var(--shadow-color);
                }

                .ranking-list-wrapper .rl-rank-num{
                    width:30px; text-align:center; flex-shrink:0;
                    font-size:14px; font-weight:600; color:var(--text-dim);
                    font-variant-numeric:tabular-nums;
                }

                /* Base medal (rank 1-3) */
                .ranking-list-wrapper .rl-medal{
                    width:32px; height:32px; border-radius:9px; flex-shrink:0;
                    display:flex; align-items:center; justify-content:center;
                    font-weight:800; font-size:14px; font-variant-numeric:tabular-nums;
                }

                /* Rank 1 — gold, elevated podium card (kept from original, colors updated) */
                .ranking-list-wrapper .rl-row.rank-1{
                    margin-top:36px;
                    overflow:visible;
                    z-index:2;
                    padding-inline-start:24px;
                    border-color:var(--gold-2);
                    background:linear-gradient(90deg, rgba(245,215,139,.08), var(--bg-row) 60%);
                }
                .ranking-list-wrapper .rl-row.rank-1 .rl-medal{
                    background:linear-gradient(135deg, var(--gold-1), var(--gold-2));
                    color:#1a1200;
                    align-self:flex-end;
                    margin-bottom:24px;
                    box-shadow:0 4px 14px -4px rgba(184,134,11,.5);
                }

                /* Rank 2 — silver */
                .ranking-list-wrapper .rl-row.rank-2{
                    border-color:#3a3c40;
                    background:linear-gradient(90deg, rgba(230,233,238,.05), var(--bg-row) 60%);
                }
                .ranking-list-wrapper .rl-row.rank-2 .rl-medal{
                    background:linear-gradient(135deg, var(--silver-1), var(--silver-2));
                    color:#14161a;
                }

                /* Rank 3 — bronze */
                .ranking-list-wrapper .rl-row.rank-3{
                    border-color:#3a2414;
                    background:linear-gradient(90deg, rgba(215,154,106,.06), var(--bg-row) 60%);
                }
                .ranking-list-wrapper .rl-row.rank-3 .rl-medal{
                    background:linear-gradient(135deg, var(--bronze-1), var(--bronze-2));
                    color:#1a0f05;
                }

                .ranking-list-wrapper .rl-avatar{
                    width:52px; height:52px; border-radius:50%;
                    background:#1d1e22; border:1px solid var(--line);
                    display:flex; align-items:center; justify-content:center;
                    color:var(--text-faint); flex-shrink:0; margin-inline-start:16px;
                    overflow:hidden;
                }
                .ranking-list-wrapper .rl-avatar svg{ width:24px; height:24px; opacity:.5; }
                .ranking-list-wrapper .rl-avatar img{ width:100%; height:100%; object-fit:cover; border-radius:50%; }
                .ranking-list-wrapper .rl-avatar-initial{
                    font-size:16px; font-weight:700; color:var(--accent-light);
                    letter-spacing:0; text-transform:uppercase;
                }

                /* Podium avatar for rank 1 — border now matches gold instead of red */
                .ranking-list-wrapper .rl-row.rank-1 .rl-avatar{
                    width:84px; height:116px;
                    border-radius:16px 16px 6px 6px;
                    align-self:flex-end;
                    margin-top:-36px;
                    margin-inline-start:16px;
                    background:#1d1e22;
                    border:1.5px solid var(--gold-2);
                    box-shadow:0 10px 24px -10px rgba(184,134,11,.45);
                    overflow:hidden;
                }
                .ranking-list-wrapper .rl-row.rank-1 .rl-avatar img{
                    border-radius:14.5px 14.5px 4.5px 4.5px;
                    object-fit:cover;
                    object-position:top;
                }
                .ranking-list-wrapper .rl-row.rank-1 .rl-avatar svg{ width:30px; height:30px; opacity:.7; }
                .ranking-list-wrapper .rl-row.rank-1 .rl-avatar-initial{ font-size:30px; color:var(--gold-1); }
                .ranking-list-wrapper .rl-row.rank-1 .rl-name{ font-size:16px; }

                .ranking-list-wrapper .rl-name-block{ flex:1; margin-inline-start:16px; min-width:0; }
                .ranking-list-wrapper .rl-name{
                    font-size:14.5px; font-weight:600; color:var(--text-main);
                    white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
                    letter-spacing:-.1px;
                }

                @media (max-width:720px){
                    .ranking-list-wrapper .rl-main{ padding:28px 5px; }
                    .ranking-list-wrapper .rl-row{ padding:12px 14px !important; }
                    .ranking-list-wrapper .rl-avatar{ width:44px; height:44px; margin-inline-start:12px; }
                    .ranking-list-wrapper .rl-row.rank-1 .rl-avatar{ width:68px; height:94px; }
                    .ranking-list-wrapper .rl-row.rank-1{ margin-top:24px; }
                }
            </style>

            <div class="rl-main">

                <div class="rl-heading-wrapper">
                    <h4><?= $title ?></h4>
                    <span class="rl-info-btn" aria-label="راهنما" title="اطلاعات بیشتر">i</span>
                </div>

                <div class="rl-list">
                    <?php foreach ($rankingDB as $i => $result) :
                        foreach ($result as $item) :
                            $rankClass = '';
                            if ($i == 1) {
                                $rankClass = 'rank-1';
                            } elseif ($i == 2) {
                                $rankClass = 'rank-2';
                            } elseif ($i == 3) {
                                $rankClass = 'rank-3';
                            }
                            $playerName = $item['name'] ?? '';
                            $initial = $playerName !== '' ? mb_substr(trim($playerName), 0, 1, 'UTF-8') : '?';
                            ?>
                            <a href="<?= $item['page_url'] ?? '#' ?>" class="rl-row-link" aria-label="مشاهده پروفایل <?= $playerName ?>">
                                <div class="rl-row !w-full <?= $rankClass ?>">

                                    <?php if ($rankClass) : ?>
                                        <div class="rl-medal"><?= $i ?></div>
                                    <?php else : ?>
                                        <div class="rl-rank-num"><?= $i ?></div>
                                    <?php endif; ?>

                                    <div class="w-[40%]">
                                        <div class="rl-avatar">
                                            <?php if (!empty($item['avatar_url'])) : ?>
                                                <img src="<?= $item['avatar_url'] ?>" alt="آواتار <?= $playerName ?>">
                                            <?php else : ?>
                                                <span class="rl-avatar-initial"><?= htmlspecialchars($initial, ENT_QUOTES, 'UTF-8') ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="rl-name-block !w-[50%] overflow-hidden">
                                        <div class="rl-name"><?= $playerName ?></div>
                                    </div>

                                </div>
                            </a>
                        <?php
                        endforeach;
                    endforeach;
                    ?>
                </div>

            </div>
        </section>
        <?php
        $output = ob_get_clean();
        return $output;
    }

    public function render_season_stats()
    {
        ob_start();
        ?>
        <div  class="flex flex-col items-center justify-center gap-4 mb-8 ">
            <svg  width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path data-v-501d6328="" fill-rule="evenodd" clip-rule="evenodd" d="M14.32 11.9L23.74 1.66002C24.1 1.27002 24.09 0.660017 23.71 0.290017C23.34 -0.0899828 22.73 -0.0999829 22.34 0.260017L12 9.77002L1.67002 0.260017C1.28002 -0.0999829 0.670017 -0.0899828 0.290017 0.290017C-0.0899828 0.670017 -0.0999829 1.27002 0.260017 1.66002L9.68002 11.9L0.720017 20.15C-0.209983 21 -0.239983 22.46 0.650017 23.35C1.54002 24.24 3.00002 24.21 3.85002 23.28L12 14.42L20.16 23.28C21.01 24.21 22.46 24.24 23.35 23.35C24.24 22.46 24.21 21 23.29 20.15L14.32 11.9ZM22.78 0.740017C22.91 0.610017 23.12 0.620017 23.25 0.740017C23.38 0.870017 23.38 1.07002 23.26 1.21002L13.84 11.45L12.48 10.2L22.78 0.740017ZM3.37002 22.84C2.77002 23.49 1.74002 23.51 1.11002 22.89C0.480017 22.26 0.510017 21.23 1.16002 20.63L5.00002 17.09L6.91002 18.99L3.37002 22.84ZM7.35002 18.51L5.48002 16.65L8.85002 13.56L10.44 15.15L7.35002 18.51ZM10.88 14.67L9.33002 13.11L10.13 12.38L11.56 13.94L10.88 14.67ZM12.45 13.94L12 13.46L10.61 11.94L10.16 11.46L0.740017 1.22002C0.620017 1.08002 0.630017 0.880017 0.750017 0.750017C0.880017 0.620017 1.09002 0.610017 1.23002 0.750017L11.52 10.22L12 10.66L13.4 11.95L13.88 12.39L14.68 13.12L13.12 14.68L12.45 13.95V13.94ZM13.56 15.15L15.16 13.56L18.52 16.65L16.66 18.51L13.56 15.15ZM22.89 22.89C22.26 23.51 21.24 23.49 20.64 22.84L17.1 18.99L19 17.09L22.85 20.63C23.5 21.23 23.52 22.26 22.89 22.89Z" fill="var(--primary-white)"></path>
                <circle  cx="12.5" cy="1.5" r="1.5" fill="var(--primary-white)"></circle></svg>
            <h3 class="pb-12 !font-bold text-center font-primary !text-[var(--primary-white)] lg:pb-0">
                مقایسه بازیکنان
            </h3>
        </div>
        <?php
        $output = ob_get_clean();
        return $output;
    }


    public function render_change_player()
    {
        ob_start(); ?>
        <div class=" cursor-pointer flex items-center justify-right gap-1 mt-2 text-xs change-player-container change-player">
            <div class=" lg:text-base !text-[var(--primary-white)]">تغییر بازیکن</div>
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" class=" icon">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M8.19023 2C10.0001 2 11.7266 2.77661 12.9285 4.13117C13.1725 4.40715 13.1479 4.82845 12.8725 5.07243C12.5972 5.31574 12.1759 5.29241 11.9313 5.01643C10.982 3.94652 9.61879 3.33323 8.19023 3.33323C5.49444 3.33323 3.29661 5.4784 3.19929 8.15086L4.14921 7.01361C4.38586 6.7303 4.80583 6.69297 5.08781 6.92895C5.37045 7.1656 5.40845 7.58557 5.17247 7.86755L2.9953 10.4707C2.73466 10.7307 2.31269 10.7307 2.05271 10.4707L0.112858 7.60357C-0.0917928 7.29759 -0.0104657 6.88362 0.294844 6.67831C0.600154 6.47165 1.01546 6.55498 1.22011 6.86029L1.88205 7.84621C2.13204 4.5818 4.86182 2 8.19023 2ZM13.9475 6.19594L15.8866 9.06305C16.092 9.36903 16.0106 9.783 15.7053 9.98832C15.4 10.195 14.9847 10.1116 14.7801 9.80633L14.1181 8.82041C13.8681 12.0848 11.1377 14.6666 7.80993 14.6666C6.00007 14.6666 4.27287 13.89 3.07096 12.5355C2.82698 12.2595 2.85165 11.8382 3.12696 11.5942C3.40227 11.3495 3.82424 11.3742 4.06889 11.6502C5.01748 12.7201 6.38071 13.3334 7.80993 13.3334C10.5057 13.3334 12.7036 11.1882 12.8002 8.51576L11.8503 9.65301C11.6143 9.93699 11.1943 9.97365 10.9117 9.73767C10.629 9.50102 10.5917 9.08105 10.827 8.79907L13.0049 6.19594C13.2648 5.93596 13.6868 5.93596 13.9475 6.19594Z" fill="var(--primary-white)"></path>
            </svg>
        </div>
        <?php $output = ob_get_clean();
        return $output;
    }

    public function render_corners()
    {
        ob_start();
        ?>
        <div class="corner tl"></div>
        <div class="corner tr"></div>
        <div class="corner bl"></div>
        <div class="corner br"></div>
        <?php
        return ob_get_clean();
    }

    public function render_home_section_header($data, $default_title = '', $default_description = '')
    {
        $title       = !empty($data['title']) ? $data['title'] : $default_title;
        $description = !empty($data['description']) ? $data['description'] : $default_description;

        ob_start();
        ?>
        <div class="content">
            <h1><?= esc_html($title) ?></h1>
            <p class="sub"><?= esc_html($description) ?></p>
            <div class="hr"></div>
        </div>
        <?php
        return ob_get_clean();
    }
    public function render_player($player,$dir='right')
    {
        ob_start();
        ?>

        <div style=" background:radial-gradient(circle at 40% 30%, #333136, #19181c);
                border:3px solid var(--iron-line);" class="image-container h-[86px] flex items-end justify-center relative rounded-2xl duration-300 border  lg:border-none bg-transparent !bg-[var(--surface-box)] w-[120px] h-[84px] lg:w-[252px] lg:h-[150px] rounded-lg w-[128px] image-container-left scale-x-[-1]  hover:!bg-[var(--primary-red)] ">
            <img decoding="async" src="<?= $player['avatar'] ?? '' ?>" alt="<?= $player['name'] ?? '' ?>" class="object-contain object-bottom image w-[100px] h-[100px] lg:h-[150px] lg:w-[150px] image-left">
        </div>

        <div class="!my-3 !font-bold lg:leading10 font-primary text-clear !text-[var(--primary-white)] name-player !text-<?= $dir ?> md:!text-right"><?= $player['name'] ?? '' ?></div>
        <?= $this->render_change_player() ?>

        <?php
        $output = ob_get_clean();
        return $output;
    }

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
        <div class="product-card product-card-custom ">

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

    public function share_news(array $data)
    {
        ob_start();
        $share_text = sprintf(
            "📰 %s\n\n🕒 منتشر شده: %s\n\n📖 مطالعهٔ کامل خبر:\n%s",
            $data['title'],
            $data['time_ago'],
            $data['link']
        );
        ?>
            <div class="share-row">
                <button type="button" title="اشتراک‌گذاری"
                        class="share-btn cursor-pointer new-icon  game-share-btn flex justify-center items-center rounded-full  transition-colors"
                        data-share-url="<?= $data['link'] ?? '#' ?>"
                        data-share-title="<?= htmlspecialchars($share_text) ?>"
                        data-share-image="<?= $data['thumbnail'] ?>"
                        onclick="gameShareArticleNew(this)">
                        اشتراک گزاری
                        <svg class="w-3.5 h-3.5 !text-[var(--primary-white)]" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92 1.61 0 2.92-1.31 2.92-2.92s-1.31-2.92-2.92-2.92z"/>
                        </svg>
                </button>
                <button onclick="copyLink(this)" class="share-btn is-outline">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/>
                </svg>
                کپی لینک
                <span class="copy-tooltip">کپی شد!</span>
            </button>
            </div>
        <?php
        return ob_get_clean();
    }

    public function share_text($game)
    {
        ob_start();

        $date_time_line = '';
        if (!empty($game['start_date']) && !empty($game['start_time'])) {
            $date_time_line = sprintf("📅 %s | ⏰ %s\n", $game['start_date'], $game['start_time']);
        } elseif (!empty($game['start_date'])) {
            $date_time_line = sprintf("📅 %s\n", $game['start_date']);
        } elseif (!empty($game['start_time'])) {
            $date_time_line = sprintf("⏰ %s\n", $game['start_time']);
        }

        $share_text = sprintf(
            "%s\n%s مقابل %s\n%sپخش زنده این مسابقه رو از دست ندید!",
            $game['match_name'] ?? '',
            $game['player_one']['display_name'] ?? 'نامشخص',
            $game['player_two']['display_name'] ?? 'نامشخص',
            $date_time_line
        );

        ?>
        <button type="button" title="اشتراک‌گذاری"
                class="share-btn cursor-pointer new-icon  game-share-btn flex justify-center items-center p-2 rounded-full  transition-colors"
                data-share-url="<?= $game['live'] ?? '#' ?>"
                data-share-title="<?= htmlspecialchars($share_text) ?>"
                data-share-image=""
                onclick="gameShareArticleNew(this)">

                <svg class="w-3.5 h-3.5 !text-[var(--primary-white)]" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92 1.61 0 2.92-1.31 2.92-2.92s-1.31-2.92-2.92-2.92z"/>
                </svg>
        </button>
        <?php
        return ob_get_clean();
    }

    public function text_copy($game)
    {
        ob_start();
        ?>
        <button type="button" title="کپی لینک"
                class="cursor-pointer game-copy-btn relative flex justify-center items-center p-2 rounded-full bg-black/40 !text-white new-icon transition-colors"
                data-share-url="<?= $game['live'] ?? '#' ?>"
                onclick="gameCopyLink(this)">

            <svg class="w-3.5 h-3.5 !text-[var(--primary-white)]" fill="currentColor" viewBox="0 0 24 24">
                <path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/>
            </svg>
            <span class="copy-tooltip absolute -top-2 left-1/2 -translate-x-1/2 bg-black text-white !text-[10px] px-2 py-1 rounded opacity-0 pointer-events-none transition-opacity whitespace-nowrap">کپی شد!</span>
        </button>
        <?php
        return ob_get_clean();
    }

    public function render_games_with_slider($games,$is_home = false)
    { ?>

        <?php ob_start();
        foreach ($games as $game): ?>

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
                    <div class="box-item bg-[#19181C]">
                        <div class="ticket-top">
                            <div class="bout-no flex items-center gap-2">
                                <div class="flex gap-1.5">
                                    <?= $this->share_text($game); ?>
                                    <?= $this->text_copy($game); ?>

                                </div>

                            </div>
                            <div class="status <?= $class_status ?>"><span class="dot"></span><?= $status ?></div>
                        </div>
                        <div class="ticket-top match-name"><?= $game['match_name'] ?></div>
                        <div class="schedule flex justify-center !items-center">


                            <?php if (!is_null($game['start_date'])) { ?>
                                <svg class="svg-date" viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
                                <span><?= $game['start_time'] ?></span>
                                <span class="sep">·</span>
                                <span class="date" style="display: block !important;"><?= $game['start_date'] ?></span>
                                <?php
                            }else{ ?>
                                <span id="no-time">تایمی برای بازی مشخص نشده.</span>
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
                    </div>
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
                font-weight:900;
                /*font-style:italic;*/
                font-size:14px;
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
        </div>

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

    public function shot_clock($competition_type,$game_id)
    {
        ob_start();
        $shot_clock_meta = (int)get_post_meta($game_id, '_shot_clock_meta',true);
        $current    = time();
        $elapsed    = $current - $shot_clock_meta;
        $remaining = 60 - $elapsed;
        if ($remaining <= 0) $remaining = 0;
        ?>
        <?php if ($competition_type == 'sportHibal' || $competition_type == 'pocket'): ?>
        <style>
            .ring-bg{ stroke: rgba(255,255,255,.1); }
            .ring-svg{ transform: rotate(-90deg); }
            .ring-fg.danger{ stroke: var(--red-hi); }
            .font-num{ font-family:'Oswald', 'Vazirmatn', sans-serif; }
        </style>

        <div class="flex justify-center">
            <div id="shot_clock_wrap" class="!bg-[#0c0e14] border border-white/10 border-t-0 rounded-b-lg pt-.5 pb-.5 px-1.5 flex items-center justify-center">
                <div class="relative w-9 h-9" id="ringWrap">
                    <svg class="ring-svg w-full h-full" viewBox="0 0 100 100">
                        <circle class="ring-bg" cx="50" cy="50" r="42" fill="none" stroke-width="10"/>
                        <circle id="ring" class="ring-fg" cx="50" cy="50" r="42" fill="none" stroke-width="10" stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="font-num text-[11px] font-semibold text-white tabular-nums" id="shot_clock_display">60</div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            let config = {
                'remaining': '<?= $remaining ?>'
            };
        </script>

        <script src="<?= AS_DIR_VIEW_URL .'/assets/js/custom/shot_clock.js' ?>">

        </script>
    <?php endif;

        return ob_get_clean();
    }

    public function render_matches($matches,$users,$player_single_page_url,$games_match_page_url)
    {
        ob_start();
        foreach ($matches as $match) echo $this->render_single_match($match,$users,$player_single_page_url,$games_match_page_url);
        return ob_get_clean();
    }

    public function render_single_match($match,$users,$player_single_page_url,$games_match_page_url)
    {
        ob_start(); ?>

        <div  class="!border !border-[#322F31] w-[300px] !w-[100%] !bg-[var(--box)] lg:!w-[389px] !rounded-lg pb-4">
            <div class="!w-[100%]  relative !max-h-[254px] overflow-hidden">
                <?php
                $default_image = AS_DIR_VIEW_URL . 'assets/images/WhatsApp Image 2025-12-18 at 16.22.39.jpeg' ;

                // اگر $match->thumbnail خالی (empty) بود، از تصویر پیش‌فرض استفاده کن.
                $image_src = empty( $match->thumbnail ) ? $default_image : $match->thumbnail;
                ?>
                <img class="!rounded-t-lg !w-full md:!w-[100%]"  src="<?= $image_src ?>" alt="<?= $match->title ?? '' ?>">
                <div class="absolute inset-0" style="background: linear-gradient(180deg, #CA0000 22 0%, transparent 40%, #00000090 100%);"></div>
            </div>
            <div class="flex justify-between items-center mx-auto
                    bg-gradient-to-l from-red-700 px-2 via-red-800  to-black
                    text-white ">


                <h1
                        class="sm:!text-[16px] !text-[12px] !font-bold ml-2 py-2 px-2 whitespace-nowrap overflow-hidden text-ellipsis max-w-[260px]"
                        title="  <?= $match->title ?? '' ?>"
                >
                    <?= $match->title ?? '' ?>
                </h1>

                <span class="text-white font-bold px-8 whitespace-nowrap !text-[12px]">
                                جوایز
                            </span>
            </div>
            <?php
            $class = '';
            if ($match->status != 'end_match')
            {
                $class = 'flex justify-center align-center';
            }
            ?>

            <div class="mx-2 mt-3 w-[100%]">
                <div class="!font-bold !text-white !border-b-2 !border-[#5c5c5c] pb-1 w-[96%] ">لیست برنده ها</div>
                <div class="!h-[158px] !text-white <?= $class ?>" id="playersContainer-<?= $match->ID ?? '' ?>">
                    <?php

                    if ($match->status == 'end_match'){
                        $i = 1; foreach ($users[$match->ID] as $user){
                            foreach ($user as $round) {
                                $user_id                = get_post_meta($round["player_id"],"user_id",true) ;
                                $player_single_page_url = add_query_arg('player_id', $user_id, $player_single_page_url);
                                ?>
                                <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[96%] flex justify-between">
                                    <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                                        <span class="!text-[12px] !font-bold bg-[#eaff00] <?php if ($i == 2){ ?> !bg-[#989898] <?php }elseif ($i==3){ ?> !bg-[#ff9500]<?php } ?> flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1"><?= $i++ ?></span>

                                        <a href="<?php echo $player_single_page_url ?>"> <?= $round['name'] ?></a>
                                    </div>

                                    <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">
                                        <?php if ($i == 4){ ?> سوم مشترک   <?php }

                                        if ($i == 3){ ?>  جام نایب قهرمانی
                                        <?php } ?>


                                        <?php if ($i == 2){ ?>
                                        <?php }elseif ($i == 4 ) $i=3 ?>

                                        <?php if ($i == 2){ ?>  جام قهرمانی
                                        <?php } ?>

                                    </div>
                                </div>
                            <?php } }
                    } else { ?>
                        <div class="empty-winners">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M8 21h8M12 17v4M7 4h10v4a5 5 0 0 1-10 0V4z"/>
                                <path d="M7 6H4a3 3 0 0 0 3 4M17 6h3a3 3 0 0 1-3 4"/>
                            </svg>
                            <span>هنوز برنده‌ای اعلام نشده</span>
                        </div>
                    <?php }
                    ?>
                </div>
            </div>
            <div class="flex justify-center items-center mt-3">
                <?php
                $games_match_page_url = add_query_arg('match_id', $match->ID, $games_match_page_url);
                ?>
                <a class="w-full" href="<?php echo $games_match_page_url ?>" >
                    <div class="cursor-pointer !text-white w-[96%] mx-auto flex justify-center items-center h-[40px] !border-2 rounded-[5px] !border-[#CA0000] !bg-[#CA0000]">جزئیات مسابقه</div>

                </a>
            </div>
        </div>

        <?php return ob_get_clean();

    }

    public function render_btn($link,$label)
    {
        ob_start()
        ?>

        <a href="<?= $link ?>" class="btn !bg-[#CA0000]">
            <?= $label ?>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
        </a>

        <?php
        return ob_get_clean();
    }
}