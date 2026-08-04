<?php

namespace App\inc\Frontend\Components;
class Component
{
    /**
     * نمایش دکمه‌ی لینک با آیکون فلش
     *
     * @param array{link: string, label: string} $args
     */
    public function render_btn( array $args ): string {
        $args = wp_parse_args( $args, [
            'link'  => '',
            'label' => '',
        ] );

        $link  = $args['link'];
        $label = $args['label'];

        ob_start();
        ?>
        <a href="<?= esc_url( $link ); ?>" class="btn !bg-[#CA0000]">
            <?= esc_html( $label ); ?>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
        </a>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش نوار تزئینی قرمز بالای کارت
     */
    public function render_top_accent_bar(): string {
        ob_start();
        ?>
        <div class="h-1.5 rounded-t-2xl bg-gradient-to-l from-red-700 via-red-600 to-red-800"></div>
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

}