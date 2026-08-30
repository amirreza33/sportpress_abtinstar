<?php

namespace AsInc;

class Lineup {

    public static function register_hooks(): void {
        add_action('wp_ajax_mo_get_match_players', [__CLASS__, 'ajax_get_match_players']);
    }

    /**
     * برمی‌گردونه لیست بازیکنایی که برای یه مسابقه‌ی خاص ثبت‌نام کردن
     * (از روی mo_r_match_user، meta key بدون آندرلاین: match_id)
     */
    public static function ajax_get_match_players(): void {
        check_ajax_referer('mo_ajax_select_nonce', 'nonce');

        $match_id = isset($_POST['ref_id']) ? intval($_POST['ref_id']) : 0;
        if (!$match_id) {
            wp_send_json_success([]);
        }

        $registrations = get_posts([
            'post_type'      => 'mo_r_match_user',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'meta_query'     => [
                [
                    'key'   => 'match_id', // توجه: بدون آندرلاین، مطابق register_players_form
                    'value' => $match_id,
                ],
            ],
        ]);

        $options = [];
        $seen    = [];

        foreach ($registrations as $reg) {
            $user_id = (int) get_post_meta($reg->ID, 'user_id', true);
            if (!$user_id || isset($seen[$user_id])) {
                continue;
            }
            $seen[$user_id] = true;

            $user = get_userdata($user_id);
            if (!$user) {
                continue;
            }

            $options[] = [
                'id'   => $user->ID,
                'text' => $user->display_name . ' (' . $user->user_login . ')',
            ];
        }

        wp_send_json_success($options);
    }

    /**
     * ترکیب کامل یک مسابقه
     */
    public static function get_match_lineup( int $match_id ): array {
        $query = new \WP_Query([
            'post_type'      => 'mo_lineup',
            'posts_per_page' => -1,
            'meta_query'     => [
                [
                    'key'   => '_match_id',
                    'value' => $match_id,
                ],
            ],
        ]);

        $result = [];
        foreach ( $query->posts as $post ) {
            $result[] = [
                'lineup_id'      => $post->ID,
                'team_id'        => get_post_meta( $post->ID, '_team_id', true ),
                'player_user_id' => get_post_meta( $post->ID, '_player_user_id', true ),
                'position'       => get_post_meta( $post->ID, '_position', true ),
                'jersey_number'  => get_post_meta( $post->ID, '_jersey_number', true ),
                'is_starting'    => get_post_meta( $post->ID, '_is_starting', true ),
            ];
        }
        return $result;
    }

    /**
     * تاریخچه‌ی یک بازیکن (بر اساس user_id وردپرس)
     */
    public static function get_player_history( int $user_id ): array {
        $query = new \WP_Query([
            'post_type'      => 'mo_lineup',
            'posts_per_page' => -1,
            'meta_query'     => [
                [
                    'key'   => '_player_user_id',
                    'value' => $user_id,
                ],
            ],
        ]);

        $history = [];
        foreach ( $query->posts as $post ) {
            $history[] = [
                'lineup_id' => $post->ID,
                'match_id'  => get_post_meta( $post->ID, '_match_id', true ),
                'team_id'   => get_post_meta( $post->ID, '_team_id', true ),
            ];
        }
        return $history;
    }
}