<?php
namespace App\model;

class mo_relation_match_user extends model
{
    public $post_type = 'mo_r_match_user';

    /**
     * ایجاد پست جدید برای رابطه کاربر و مسابقه
     * @param int $userId
     * @param int $matchId
     * @return int|false شناسه پست ایجاد شده یا false در صورت خطا
     */
    public function insert_relation_post($userId, $matchId)
    {
        $post_data = [
            'post_type' => $this->post_type,
            'post_status' => 'publish',
            'post_title' => "پرداخت مسابقه #$matchId توسط کاربر #$userId",
            'post_author' => $userId,
        ];

        $postId = wp_insert_post($post_data);

        if (is_wp_error($postId) || !$postId) {
            return false;
        }

        // ذخیره متاها
        update_post_meta($postId, 'user_id', $userId);
        update_post_meta($postId, 'match_id', $matchId);
        update_post_meta($postId, 'paid', 0); // وضعیت پرداخت

        return $postId;
    }

    /**
     * بررسی وجود رابطه کاربر و مسابقه و بازگرداندن شناسه پست
     * @param int $userId
     * @param int $matchId
     * @return int|false
     */
    public function get_relation_post_id($userId, $matchId)
    {
        $args = [
            'post_type' => $this->post_type,
            'post_status' => 'publish',
            'meta_query' => [
                [
                    'key' => 'user_id',
                    'value' => $userId,
                    'compare' => '=',
                ],
                [
                    'key' => 'match_id',
                    'value' => $matchId,
                    'compare' => '=',
                ],
            ],
            'fields' => 'ids',
            'posts_per_page' => 1,
        ];

        $query = new \WP_Query($args);

        if ($query->have_posts()) {
            return $query->posts[0];
        }

        return false;
    }
}
