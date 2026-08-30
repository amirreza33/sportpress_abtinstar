<?php

namespace App\inc;

class MatchPlayers
{
    /**
     * تابع اصلی که کاربر صدا می‌زند (Entry Point)
     */
    public function getRegisteredPlayerNames(int $matchId, bool $paid = false, bool $verify = false): array
    {
        // ۱. ساخت کوئری
        $args = $this->buildPlayerQueryArgs($matchId, $paid, $verify);

        // ۲. گرفتن پست‌ها از دیتابیس
        $playerPosts = $this->fetchPlayerPosts($args);

        // ۳. تبدیل پست‌ها به لیست نام‌ها
        return $this->transformPostsToNames($playerPosts);
    }

    /**
     * وظیفه ۱: فقط مسئول ساختن آرگومان‌های جستجو
     */
    private function buildPlayerQueryArgs(int $matchId, bool $paid, bool $verify): array
    {
        $meta_query = [
            [
                'key'     => 'match_id',
                'value'   => $matchId,
                'compare' => '=',
            ],
        ];

        if ($paid) {
            $meta_query[] = [
                'key'     => 'paid',
                'value'   => '1',
                'compare' => '=',
            ];
        }

        if ($verify) {
            $meta_query[] = [
                'key'     => 'mo_org_verify',
                'value'   => 'accept',
                'compare' => '=',
            ];
        }

        return [
            'post_type'      => 'mo_r_match_user',
            'posts_per_page' => -1,
            'meta_query'     => $meta_query,
        ];
    }

    /**
     * وظیفه ۲: فقط مسئول تعامل با دیتابیس (get_posts)
     */
    private function fetchPlayerPosts(array $args): array
    {
        return get_posts($args);
    }

    /**
     * وظیفه ۳: فقط مسئول پردازش داده‌ها و استخراج نام‌ها
     */
    private function transformPostsToNames(array $posts): array
    {
        $names = [];

        foreach ($posts as $post) {
            $userName = $this->getPlayerDisplayName($post->post_author);

            if ($userName !== 'نامشخص') {
                $names[] = $userName;
            }
        }

        return $names;
    }

    /**
     * وظیفه ۴: یک تابع کمکی بسیار کوچک برای گرفتن نام کاربر
     */
    private function getPlayerDisplayName(int $userId): string
    {
        $user = get_userdata($userId);
        return ($user && !empty($user->display_name)) ? $user->display_name : 'نامشخص';
    }
}