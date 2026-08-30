<?php

namespace App\controller;

use App\inc\JalaliDatepicker;
use App\inc\OptionsManager;
use App\model\mo_news;
use App\model\user;
use AsInc\Helper;

class newsController
{
    public $news_component ;
    public function __construct()
    {
        $this->news_component  = new \App\inc\Frontend\Components\NewsComponent();
    }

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
        $post = $this->attach_video($post);
        $post->link = urldecode($this->get_news_single_url() . '?news=' . urlencode($post->post_name));
        return $post;
    }

    public function attach_video(\WP_Post $post)
    {
        $video = get_post_meta($post->ID,'_link_aparat',true);
        $post->link_aparat = $video;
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

    public function get_news_paginated(?string $category_slug = 'all', int $page_num = 1): array
    {
        $per_page = 20;
        // ۱. دریافت صفحه فعلی از URL
        $current_page = max(1, intval($page_num ?? 1));

        // ۲. محاسبه آفست
        $offset = ($current_page - 1) * $per_page;

        $args = [
            'post_type'      => 'mo_news',
            'post_status'    => 'publish',
            'posts_per_page' => $per_page,
            'offset'         => $offset,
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

        // ۳. اصلاح اصلی: استفاده از WP_Query به جای get_posts
        $query = new \WP_Query($args);

        // دریافت لینک صفحه اصلی برای متد attach_link
        $page_id = get_option('as_news_detail_page_id');
        $player_game_details_page_url = get_permalink($page_id);

        // ۴. محاسبه تعداد کل صفحات (حالا چون $query تعریف شده، این خط درست کار می‌کند)
        $total_posts = $query->found_posts;
        $total_pages = ceil($total_posts / $per_page);

        // ۵. آماده‌سازی دیتای پست‌ها
        $news_items = array_map(function($post) use ($category_slug, $player_game_details_page_url) {
            $post = $this->attach_category($post, $category_slug);
            $post = $this->attach_category_and_time_html($post, $category_slug);
            $post = $this->attach_time_ago($post);
            $post = $this->attach_thumbnail($post);
            $post = $this->attach_link($post, $player_game_details_page_url);
            return $post;
        }, $query->posts); // از $query->posts استفاده می‌کنیم

        $news_html = $this->get_news_section_html($news_items);

        $pagination = [
            'current_page' => $current_page,
            'total_pages'  => $total_pages,
            'total_posts'  => $total_posts
        ];
        return [
            'news'         => $news_items,
            'news_html'    => $news_html,
            'pagination'   => $pagination
        ];
    }

    public function attach_category_and_time_html($post, $category_slug)
    {
        $category_and_time_html = $this->news_component->render_category_and_time([
            'category' => $category_slug,
            'time_ago' => $post->time_ago
        ]);
        $post->category_and_time_html = $category_and_time_html;
        return $post;
    }

    public function get_news_section_html($news)
    {
        $news_section_html = $this->news_component->render_news_section([
            'news' => $news,
        ]);
        return $news_section_html;
    }


    /**
     * دریافت اخبار با دسته‌بندی
     *
     * @param string|null $category_slug اسلاگ دسته (اختیاری)
     * @param int $limit تعداد پست‌ها (پیش‌فرض: همه)
     * @return array
     */
    public function get_news(?string $category_slug = 'all', int $limit = -1,$show_on = false,$size = 'full'): array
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

        if ($show_on)
        {
            $args['meta_query'] = [
                [
                    'key'     => $show_on, // کلید متای شما
                    'value'   => true,           // یا 'true' بسته به اینکه چطور ذخیره کردید
                    'compare' => '='
                ]
            ];
        }
        $posts = get_posts($args);
        $page_id = get_option('as_news_detail_page_id');
        $player_game_details_page_url         = get_permalink($page_id);

        return array_map(function($post) use ($category_slug,$player_game_details_page_url) {
            $post = $this->attach_category($post, $category_slug);
            $post = $this->attach_time_ago($post);
            $post = $this->attach_thumbnail($post);
            $post = $this->attach_link($post,$player_game_details_page_url);
            return $post;
        }, $posts);
    }

    public function attach_link(\WP_Post $post, string $page_url)
    {
        $url = add_query_arg('news', $post->post_name, $page_url);
        $post->url = $url;
        return $post;
    }

    public function attach_thumbnail(\WP_Post $post,string $size = 'full')
    {
        // استخراج تصویر شاخص

        $thumbnail_url = get_the_post_thumbnail_url($post->ID,$size); // یا 'full' یا 'large'
        // اگر پستی تصویر نداشت، یک تصویر پیش‌فرض (Placeholder) نمایش بده
        if (!$thumbnail_url) {
            $categories  = array_filter(array_map('trim', explode('،', $post->categoryName ?? '')));
            foreach ($categories as $category){
                if($category == mo_news::CATEGORIES[mo_news::CAT_PLAYER]) {
                    $post_meta = get_post_meta($post->ID, 'related_user_id', true);
                    if ($post_meta != '')
                    {
                        $thumbnail_url = (new user())->get_avatar_url($post_meta,$size);
                        if (!$thumbnail_url)
                        {
                            $thumbnail_url = Helper::getAvatar('player_default_avatar_attachment_id',$size);
                        }
                    }
                    if ($thumbnail_url)
                    {
                        break;
                    }
                }
                if($category == mo_news::CATEGORIES[mo_news::CAT_TOURNAMENT])
                {
                    $post_meta = get_post_meta($post->ID, 'related_match_id', true);
                    if ($post_meta != '')
                    {
                        $thumbnail_url = get_the_post_thumbnail_url($post_meta,$size);
                        if (!$thumbnail_url)
                        {
                            $thumbnail_url = Helper::getAvatar('default_tournament_avatar_attachment_id',$size);
                        }
                    }
                    if ($thumbnail_url)
                    {
                        break;
                    }
                }
                if($category == mo_news::CATEGORIES[mo_news::CAT_RULES])
                {
                    $post_meta = get_post_meta($post->ID, 'related_match_id', true);
                    if ($post_meta != '')
                    {
                        $thumbnail_url = get_the_post_thumbnail_url($post_meta,$size);
                        if (!$thumbnail_url)
                        {
                            $thumbnail_url = Helper::getAvatar('default_rules_avatar_attachment_id',$size);
                        }
                    }
                    if ($thumbnail_url)
                    {
                        break;
                    }
                }
            }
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