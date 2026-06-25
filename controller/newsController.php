<?php

namespace App\controller;

use App\inc\JalaliDatepicker;
use App\inc\OptionsManager;

class newsController
{

    public function get_news_by_slug($post_name)
    {
        $args = [
            'post_type'      => 'mo_news',
            'post_status'    => 'publish',
            'name'           => $post_name
        ];

        $posts = get_posts($args);

        if (empty($posts)) {
            return null;
        }

        $post = $posts[0];
        $post = $this->attach_category($post);
        $post = $this->attach_time_ago($post);
        $post = $this->attach_thumbnail($post);
        return $post;
    }


    public function get_news_single_url()
    {
        $news_link = OptionsManager::get_link('as_news_detail_page_id');

        return $news_link;
    }

    /**
     * گرفتن همه‌ی دسته‌بندی‌های خبر
     * @return array لیست ترم‌ها (آبجکت‌های WP_Term)
     */
    public function get_categories(): array {
        $terms = get_terms([
            'taxonomy'   => 'mo_news_category',
            'hide_empty' => false,
        ]);

        return ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms : [];
    }

    /**
     * دریافت اخبار با دسته‌بندی
     *
     * @param string|null $category_slug اسلاگ دسته (اختیاری)
     * @param int $limit تعداد پست‌ها (پیش‌فرض: همه)
     * @return array
     */
    public function get_news(?string $category_slug = 'all', int $limit = -1): array
    {

        $args = [
            'post_type'      => 'mo_news',
            'post_status'    => 'publish',
            'numberposts'    => $limit,
            'posts_per_page' => $limit,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ];

        if ($category_slug !== 'all') {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'mo_news_category',
                    'field'    => 'slug',
                    'terms'    => $category_slug,
                ],
            ];
        }

        $posts = get_posts($args);

        return array_map(function($post) use ($category_slug) {
            $post = $this->attach_category($post, $category_slug);
            $post = $this->attach_time_ago($post);
            $post = $this->attach_thumbnail($post);
            return $post;
        }, $posts);
    }

    public function attach_thumbnail(\WP_Post $post)
    {
        // استخراج تصویر شاخص

        $thumbnail_url = get_the_post_thumbnail_url($post->ID, 'full'); // یا 'full' یا 'large'

        // اگر پستی تصویر نداشت، یک تصویر پیش‌فرض (Placeholder) نمایش بده
        if (!$thumbnail_url) {
//            $thumbnail_url = 'https://your-site.com/path-to-default-image.jpg';
        }
        $post->thumbnail_url = $thumbnail_url;
        return $post;
    }

    public function attach_time_ago(\WP_Post $post)
    {
        $post_date = $post->post_date_gmt;
        $post->time_ago = JalaliDatepicker::timeAgo($post_date);
        return $post;
    }

    /**
     * چسبوندن نام دسته به پست
     *
     * @param \WP_Post $post
     * @param string|null $category_slug
     * @return \WP_Post
     */
    private function attach_category(\WP_Post $post, ?string $category_slug = 'all'): \WP_Post
    {
        $post->categoryName = ($category_slug !== 'all')
            ? $this->get_single_category_name($category_slug)
            : $this->get_all_categories_names($post);
        return $post;
    }

    /**
     * گرفتن نام یک دسته خاص
     *
     * @param string $slug
     * @return string
     */
    private function get_single_category_name(string $slug): string
    {
        $term = get_term_by('slug', $slug, 'mo_news_category');
        return $term ? $term->name : '';
    }

    /**
     * گرفتن نام همه دسته‌های یک پست
     *
     * @param \WP_Post $post
     * @return string
     */
    private function get_all_categories_names(\WP_Post $post): string
    {
        $terms = get_the_terms($post->ID, 'mo_news_category');

        if (empty($terms) || is_wp_error($terms)) {
            return '';
        }

        return implode('، ', wp_list_pluck($terms, 'name'));
    }

    private function get_all_categories_names_array(\WP_Post $post):array
    {
        $terms = get_the_terms($post->ID, 'mo_news_category');

        if (empty($terms) || is_wp_error($terms)) {
            return [];
        }

        return wp_list_pluck($terms, 'name');
    }






}