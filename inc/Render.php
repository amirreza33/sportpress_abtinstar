<?php

namespace App\inc;

class Render
{
    public static function render_pagination(array $pagination): void
    {
        if ($pagination['total_pages'] <= 1) {
            return;
        }
        ?>
        <div id="pagination" class="!mt-6">
            <div class="flex justify-center items-center space-x-2 flex-wrap gap-2">

                <!-- قبلی -->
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
                $total   = $pagination['total_pages'];
                $current = $pagination['current_page'];
                $range   = 2;
                $pages   = [];

                for ($i = 1; $i <= $total; $i++) {
                    if ($i == 1 || $i == $total || ($i >= $current - $range && $i <= $current + $range)) {
                        $pages[] = $i;
                    }
                }

                $last = 0;
                foreach ($pages as $i):
                    if ($last && $i - $last > 1) {
                        echo '<span class="w-[40px] flex justify-center items-center h-[35px]">…</span>';
                    }
                    $last = $i;

                    if ($i == $current): ?>
                        <span class="!text-white w-[40px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-[#CA0000] bg-[#CA0000] font-bold">
                        <?= $i ?>
                    </span>
                    <?php else: ?>
                        <a href="<?= add_query_arg('page_num', $i) ?>"
                           class="cursor-pointer !text-white w-[40px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-[#CA0000] hover:bg-[#CA0000]">
                            <?= $i ?>
                        </a>
                    <?php endif;
                endforeach;
                ?>

                <!-- بعدی -->
                <?php if ($current < $total): ?>
                    <a href="<?= add_query_arg('page_num', $current + 1) ?>"
                       class="cursor-pointer !text-white w-[80px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-[#CA0000] hover:bg-[#CA0000]">
                        بعدی
                    </a>
                <?php else: ?>
                    <span class="cursor-not-allowed !text-white w-[80px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-gray-700 bg-gray-800">
                    بعدی
                </span>
                <?php endif; ?>

            </div>
        </div>
        <?php
    }

}