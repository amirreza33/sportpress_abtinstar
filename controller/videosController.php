<?php

namespace App\controller;

use App\inc\Frontend\Components\Component;
use App\inc\JalaliDatepicker;

class videosController
{
    /**
     * @var Component
     */
    private $component;
    private const LIMIT_PER_PAGE = 10; // همان limit مورد نظر شما
    public function __construct()
    {
        $this->component       = new Component();
    }
    public function index(int $current_page = 1)
    {
        // گرفتن شماره صفحه از درخواست (مثلاً ?paged=2)
        // اگر نبود، پیش‌فرض صفحه 1 باشد

        // تعیین تعداد پست در هر صفحه
        $posts_per_page = self::LIMIT_PER_PAGE;

        $offset = ($current_page - 1) * $posts_per_page;

        $args = [
            'post_type'      => 'mo_video',
            'posts_per_page' => $posts_per_page,
            'offset'         => $offset, // شروع از کدام پست
        ];

        $videos = get_posts($args);
        foreach ($videos as &$video)
        {
            $post_date = $video->post_date_gmt;
            $video->time_ago = JalaliDatepicker::timeAgo($post_date);
        }

        // محاسبه تعداد کل صفحات برای استفاده در فرانت‌اند
        $total_posts = wp_count_posts('mo_video')->publish;
        $total_pages = ceil($total_posts / $posts_per_page);

        return [
            'videos'       => $videos,
            'total_pages'  => $total_pages,
            'current_page' => $current_page
        ];
    }


    public function indexJS($page_num)
    {
        $videos = $this->index($page_num)['videos'];
        $html   = $this->component->render_videos_slider($videos);
        return $html;

    }
}