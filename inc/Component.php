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
        <p class="text-sm flex <?= $flex ?> md:flex-row items-start  md:items-center !mb-3">
            <span class="m-0 md:mr-2 px-2 !text-[12px] text-[<?= $categoryColor ?>] font-normal"><?php echo self::escape( $category ); ?></span>
            <span class="<?php if ($flex != 'flex'){ ?> hidden <?php } else{ ?> inline-block <?php }  ?> md:inline-block w-[2px] h-3 bg-[<?= $color ?>] opacity-<?= $opacity ?>"></span>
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
        <div class="text-sm flex flex-col md:flex-row md:items-center !mb-3 w-full">

            <!-- بخش دسته‌بندی: اجازه دو خط شدن با line-clamp-2 -->
            <span class="block md:inline-block line-clamp-2 leading-tight mb-1 md:mb-0 md:mr-2 px-2 text-[<?= $categoryColor ?>] font-normal"
                  style="max-width: 80%;">
            <?php echo self::escape($category); ?>
        </span>

            <!-- جداکننده: فقط در حالت دسکتاپ که همه در یک خط هستند نمایش داده می‌شود -->
            <span class="hidden md:inline-block w-[2px] h-3 mx-1"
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


    public function render_category_features($news)
    { ?>

        <div class="container !w-[92%] mx-auto md:!w-[100%]  md:!h-[507px] !max-w-[1560px] !p-0 rounded-none md:rounded-lg !mt-10">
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
                        <div class="absolute bottom-1 right-[5%] md:left-[5%] !text-[var(--primary-white)] z-10 p-2">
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

        <div class="!my-3 !font-bold lg:text-3xl lg:leading10 font-primary text-clear !text-[var(--primary-white)] name-player !text-<?= $dir ?> md:!text-right"><?= $player['name'] ?? '' ?></div>
   <?php }

    public function render_notification_options($errors,$success)
    { ?>
        <div class="cmp-instruction-box">
            <span class="cmp-icon">📌</span>
            <p class="cmp-text">
                برای مشاهده نتیجه عملیات بعد از زدن دکمه ذخیره، به همین باکس مراجعه کنید.
            </p>
        </div>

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
}