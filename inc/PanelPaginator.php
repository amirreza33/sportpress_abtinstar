<?php

namespace App\inc;

class PanelPaginator
{
    public function paginationInfo($totalItems, $perPage, $currentPage)
    {
        $totalPages = (int) ceil($totalItems / $perPage);
        return [
            'totalPages' => $totalPages,
            'currentPage' => $currentPage,
            'hasPrev' => $currentPage > 1,
            'hasNext' => $currentPage < $totalPages,
            'prevPage' => max(1, $currentPage - 1),
            'nextPage' => min($totalPages, $currentPage + 1),
        ];
    }


    /**
     * رندر کردن نوار صفحه‌بندی (pagination) به‌صورت HTML
     *
     * @param array  $pagination آرایه اطلاعات pagination شامل:
     *                           currentPage, totalPages, hasPrev, hasNext, prevPage, nextPage
     * @param string $paramName  اسم پارامتر GET که باید توی لینک‌ها حفظ بشه (پیش‌فرض: mehr_panel_param)
     * @param int    $range      تعداد صفحات اطراف صفحه فعلی که نمایش داده می‌شه
     *
     * @return string خروجی HTML آماده برای echo کردن
     */
    function render_pagination(array $pagination, string $paramName = 'mehr_panel_param', int $range = 2): string
    {
        if (empty($pagination) || $pagination['totalPages'] <= 1) {
            return '';
        }

        $current    = (int) $pagination['currentPage'];
        $total      = (int) $pagination['totalPages'];
        $paramValue = isset($_GET[$paramName]) ? esc_attr($_GET[$paramName]) : '';

        // همه فیلترهای فعال (مثل search) باید در لینک صفحه بعد حفظ شوند.
        $queryArgs = [];
        foreach ((array) $_GET as $key => $value) {
            if ($key === 'page_num' || $key === $paramName || is_array($value)) {
                continue;
            }
            $queryArgs[$key] = sanitize_text_field(wp_unslash($value));
        }
        $queryArgs[$paramName] = $paramValue;

        $buildUrl = function (int $page) use ($queryArgs): string {
            return esc_url(add_query_arg(array_merge($queryArgs, ['page_num' => $page]), ''));
        };

        ob_start();
        ?>
        <style>
            .card-footer
            {
                background: none !important;
            }
        </style>
        <nav aria-label="Page navigation">
            <ul class="pagination pagination-md">

                <!-- قبلی -->
                <?php if ($pagination['hasPrev']): ?>
                    <li class="page-item">
                        <a class="page-link" href="<?= $buildUrl($pagination['prevPage']) ?>">«</a>
                    </li>
                <?php else: ?>
                    <li class="page-item disabled"><span class="page-link">«</span></li>
                <?php endif; ?>

                <!-- صفحه اول -->
                <?php if ($current > $range + 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="<?= $buildUrl(1) ?>">1</a>
                    </li>
                    <?php if ($current > $range + 2): ?>
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                    <?php endif; ?>
                <?php endif; ?>

                <?php
                $start = max(1, $current - $range);
                $end   = min($total, $current + $range);

                for ($i = $start; $i <= $end; $i++):
                    ?>
                    <li class="page-item <?= ($i == $current) ? 'active' : '' ?>">
                        <a class="page-link !text-[16px]" href="<?= $buildUrl($i) ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>

                <!-- صفحه آخر -->
                <?php if ($current < $total - $range): ?>
                    <?php if ($current < $total - ($range + 1)): ?>
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                    <?php endif; ?>
                    <li class="page-item">
                        <a class="page-link" href="<?= $buildUrl($total) ?>">
                            <?= $total ?>
                        </a>
                    </li>
                <?php endif; ?>

                <!-- بعدی -->
                <?php if ($pagination['hasNext']): ?>
                    <li class="page-item">
                        <a class="page-link" href="<?= $buildUrl($pagination['nextPage']) ?>">»</a>
                    </li>
                <?php else: ?>
                    <li class="page-item disabled"><span class="page-link">»</span></li>
                <?php endif; ?>

            </ul>
        </nav>
        <?php
        return ob_get_clean();
    }
}
