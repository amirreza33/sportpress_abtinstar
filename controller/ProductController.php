<?php

namespace App\controller;

use App\inc\Frontend\Components\Component;
use App\inc\NumberFormatter;
use WP_Query;

/**
 * Class ProductController
 *
 * مدیریت درخواست‌های مربوط به محصولات، شامل لیست کردن، صفحه بندی و اعمال تخفیف.
 */
class ProductController extends controller
{
    /**
     * @var NumberFormatter
     */
    private $numberFormatter;

    /**
     * @var Component
     */
    private $component;

    /**
     * @var int تعداد محصولات در هر صفحه
     */
    private const PRODUCTS_PER_PAGE = 20;

    public function __construct()
    {
        $this->numberFormatter = new NumberFormatter();
        $this->component       = new Component();
    }

    public function indexJS(int $page_num = 1)
    {
        $result   = $this->index($page_num);
        $products = $result['products'];
        $html     = $this->component->products_cart($products);

        return [
            'html'       => $html ,
            'pagination' => $result['pagination']
        ];
    }

    public function indexJSHome(int $page_num = 1,bool $show_on_home = false)
    {
        $result   = $this->index($page_num,$show_on_home);
        $products = $result['products'];
        $html     = $this->component->products_cart_slider($products);

        return $html;
    }

    /**
     * دریافت و پردازش لیست محصولات برای نمایش در صفحه.
     *
     * @param int $page_num شماره صفحه فعلی (پیش‌فرض: 1).
     * @return array آرایه‌ای شامل محصولات و اطلاعات صفحه بندی.
     */
    public function index(int $page_num = 1 , bool $show_home = false): array
    {
        $current_page = $this->getCurrentPage($page_num);
        $offset = $this->calculateOffset($current_page);

        $posts = $this->getProducts($offset, self::PRODUCTS_PER_PAGE,$show_home);
        $products_data = $this->formatProductsData($posts);

        $total_posts = $this->getTotalProductsCount();
        $pagination_data = $this->buildPaginationData($current_page, $total_posts);

        return [
            'products'   => $products_data,
            'pagination' => $pagination_data,
        ];
    }

    /**
     * دریافت شماره صفحه معتبر.
     *
     * @param int $page_num ورودی کاربر.
     * @return int شماره صفحه تضمین شده (حداقل ۱).
     */
    private function getCurrentPage(int $page_num): int
    {
        return max(1, intval($page_num));
    }

    /**
     * محاسبه آفست بر اساس شماره صفحه فعلی.
     *
     * @param int $current_page شماره صفحه فعلی.
     * @return int آفست محاسبه شده.
     */
    private function calculateOffset(int $current_page): int
    {
        return ($current_page - 1) * self::PRODUCTS_PER_PAGE;
    }

    /**
     * دریافت محصولات از پایگاه داده برای صفحه مشخص.
     *
     * @param int $offset تعداد پست‌هایی که باید رد شوند.
     * @param int $per_page تعداد پست در هر صفحه.
     * @return array آرایه‌ای از پست‌های وردپرس.
     */
    private function getProducts(int $offset, int $per_page, bool $show_home = false): array
    {
        $args = [
            'post_type'      => 'mo_products',
            'posts_per_page' => $per_page,
            'offset'         => $offset,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'post_status'    => 'publish',
        ];
        // اگر پارامتر show_home فعال بود، فیلتر متا را اضافه می‌کنیم
        if ($show_home) {
            $args['meta_query'] = [
                [
                    'key'     => '_show_on_home',
                    'value'   => '1',
                    'compare' => '=',
                ],
            ];
        }
        return get_posts($args);
    }

    /**
     * پردازش و فرمت‌دهی داده‌های خام محصولات.
     *
     * @param array $posts آرایه‌ای از پست‌های وردپرس.
     * @return array آرایه‌ای از داده‌های فرمت شده محصول.
     */
    private function formatProductsData(array $posts): array
    {
        $products_data = [];
        foreach ($posts as $post) {
            $product_id = $post->ID;

            $price = intval(get_post_meta($product_id, '_price', true) ?: 0);
            $discount_percentage = intval(get_post_meta($product_id, '_discount', true) ?: 0);

            $final_price = $this->calculateFinalPrice($price, $discount_percentage);

            $products_data[] = [
                'id'                 => $product_id,
                'title'              => $post->post_title,
                'url'                => get_post_meta($product_id, '_url', true),
                'price_formatted'    => $this->numberFormatter->formatNumber($price),
                'discount_percent'   => $discount_percentage,
                'discounted_price'   => $this->numberFormatter->formatNumber($final_price),
                'image_url'          => get_the_post_thumbnail_url($product_id, 'full'),
                'short_description'  => get_post_meta($product_id, '_short_description', true),
            ];
        }
        return $products_data;
    }

    /**
     * محاسبه قیمت نهایی با اعمال تخفیف.
     *
     * @param int $price قیمت اصلی.
     * @param int $discount_percentage درصد تخفیف.
     * @return float قیمت نهایی پس از کسر تخفیف.
     */
    private function calculateFinalPrice(int $price, int $discount_percentage): float
    {
        $discount_amount = $price * ($discount_percentage / 100);
        return $price - $discount_amount;
    }

    /**
     * دریافت تعداد کل محصولات موجود.
     *
     * @return int تعداد کل پست‌ها.
     */
    private function getTotalProductsCount(): int
    {
        $args = [
            'post_type'      => 'mo_products',
            'posts_per_page' => -1, // دریافت تمام پست‌ها برای شمارش
            'post_status'    => 'publish',
            'fields'         => 'ids', // فقط ID ها را برمی‌گرداند برای بهینگی
        ];
        $query = new WP_Query($args);
        return $query->found_posts;
    }

    /**
     * ساخت اطلاعات صفحه بندی.
     *
     * @param int $current_page صفحه فعلی.
     * @param int $total_posts تعداد کل پست‌ها.
     * @return array اطلاعات صفحه بندی.
     */
    private function buildPaginationData(int $current_page, int $total_posts): array
    {
        $total_pages = ceil($total_posts / self::PRODUCTS_PER_PAGE);

        return [
            'current_page' => $current_page,
            'total_pages'  => $total_pages,
            'total_posts'  => $total_posts,
            'per_page'     => self::PRODUCTS_PER_PAGE,
        ];
    }
}
