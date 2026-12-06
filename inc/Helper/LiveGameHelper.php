<?php

namespace App\inc\Helper;

class LiveGameHelper
{
    /**
     * دریافت ID پست‌های mo_game که متا کلید مشخصی دارند
     */
    public function getGameIdsByMetaKey(string $metaKey, array $extraMetaQuery = []): array
    {
        $metaQuery = [
            'relation' => 'AND',
            [
                'key'     => $metaKey,
                'compare' => 'EXISTS',
            ],
        ];

        // اضافه کردن شروط اضافی
        if (!empty($extraMetaQuery)) {
            $metaQuery = array_merge($metaQuery, $extraMetaQuery);
        }

        $query = new \WP_Query([
            'post_type'      => 'mo_game',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'meta_query'     => $metaQuery,
        ]);

        return $query->posts;
    }

    public function getUnfinishedGameIds(string $search = ''): array
    {
        $args = [
            'post_type' => 'mo_game',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'no_found_rows' => true,
            'meta_query' => [[
                'key' => 'mo_game_status',
                'value' => 'mo_end',
                'compare' => '!=',
            ]],
        ];

        if ($search !== '') {
            $args['s'] = $search;
        }

        $query = new \WP_Query($args);
        return array_map('intval', $query->posts);
    }

    public function getGameMeta(int $gamePostId): array
    {
        $match_id      =  get_post_meta($gamePostId, 'match_id', true);
        $page_id  = get_option('as_player_game_details_page_id');
        $page_id_live  = get_option('as_gallery_live_page_id');
        $base_url = get_permalink($page_id);
        $base_url_live = get_permalink($page_id_live);
        $base_url_score = get_permalink(get_option('as_score_overlay_page_id')) ?: $base_url;

        return [
            'match_id'              =>  $match_id,
            'match_title'           => get_the_title($match_id),
            'competition_type'      => get_post_meta($match_id, 'competition_type', true),
            'position_1'            => get_post_meta($gamePostId, 'position_1', true),
            'position_2'            => get_post_meta($gamePostId, 'position_2', true),
            'round_number'          => get_post_meta($gamePostId, 'round_number', true),
            'table_type'            => get_post_meta($gamePostId, 'table_type', true),
            'player_1'              => get_post_meta($gamePostId, 'player_1', true),
            'player_2'              => get_post_meta($gamePostId, 'player_2', true),
            'iframe_code'           => get_post_meta($gamePostId, '_link_aparat', true),
            'live'                  => add_query_arg('game_id', $gamePostId, $base_url_live),
            'score_link'            => add_query_arg('game_id', $gamePostId, $base_url_score),
            'link'                  => add_query_arg('game_id', $gamePostId, $base_url),
        ];
    }

    public function statusGame(int $gamePostId)
    {
        $status = get_post_meta($gamePostId, 'mo_game_status', true);

        return $status ;
    }

}
