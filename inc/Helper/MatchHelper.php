<?php

namespace App\inc\Helper;

class MatchHelper
{
    public $sanitizeHelper;

    public function __construct()
    {
        $this->sanitizeHelper = new SanitizeHelper();
    }
    public function getTitlesBulk(array $matchIds): array
    {
        $matchIds = $this->sanitizeHelper->sanitizeIds($matchIds);
        if (empty($matchIds)) return [];

        $posts = get_posts([
            'post__in'               => $matchIds,
            'post_type'              => 'mo_match',
            'posts_per_page'         => -1,
            'orderby'                => 'post__in',
            'no_found_rows'          => true,      // کوئری شمارش رو حذف می‌کنه
            'update_post_meta_cache' => false,     // متای اضافی نمی‌گیره چون لازم نداریم
            'update_post_term_cache' => false,     // ترم‌های اضافی نمی‌گیره
        ]);

        $titles = [];
        foreach ($posts as $post) {
            $titles[$post->ID] = $post->post_title;
        }

        return $titles;
    }
}