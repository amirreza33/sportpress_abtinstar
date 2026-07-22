<?php

namespace App\controller;

use App\model\mo_match;
use AsInc\Helper;

class TeamController
{
    protected const POST_TYPE  = 'mo_team';
    protected const LINEUP_POST_TYPE = 'mo_lineup';

    private static  $DEFAULT_AVATAR = '';

    public function __construct()
    {
        self::$DEFAULT_AVATAR =  Helper::getAvatar('default_avatar_attachment_id');
    }
    public static function get_team_details( int $team_id ): ?array {

        if ( $team_id <= 0 ) {
            return null;
        }

        $post = get_post( $team_id );

        if ( ! $post instanceof \WP_Post
            || $post->post_type !== self::POST_TYPE
            || $post->post_status !== 'publish'
        ) {
            return null;
        }

        $image_id  = (int) get_post_thumbnail_id( $team_id );
        $image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'full' ) : null;

        $data = [
            'id'        => $team_id,
            'title'     => get_the_title( $post ),
            'image_id'  => $image_id ?: null,
            'image_url' => $image_url ?: null,
            'body'      => apply_filters( 'the_content', $post->post_content ),
            'permalink' => get_permalink( $team_id ),
        ];

        return $data;
    }

    public static function get_team_matches_with_players( int $team_id ): array {

        if ( $team_id <= 0 ) {
            return [];
        }

        $lineup_posts = get_posts( [
            'post_type'      => self::LINEUP_POST_TYPE,
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'meta_query'     => [
                [
                    'key'     => '_team_id',
                    'value'   => $team_id,
                    'compare' => '=',
                ],
            ],
            'no_found_rows'  => true,
        ] );

        $page_id_player_single     = get_option('as_player_single_page_id');
        $page_url_player_single    = get_permalink($page_id_player_single);

        $page_id_match_single      = get_option('as_games_match_page_id');
        $page_url_match_single     = get_permalink($page_id_match_single);

        $matches = []; // گروه‌بندی بر اساس match_id

        foreach ( $lineup_posts as $lineup ) {

            $match_id  = (int) get_post_meta( $lineup->ID, '_match_id', true );
            $player_id = (int) get_post_meta( $lineup->ID, '_player_user_id', true );

            if ( ! $match_id || ! $player_id ) {
                continue; // رکورد ناقص
            }

            if ( ! isset( $matches[ $match_id ] ) ) {
                $match_post = get_post( $match_id );

                if ( ! $match_post ) {
                    continue; // مسابقه حذف شده
                }

                $matches[ $match_id ] = [
                    'match_id'        => $match_id,
                    'match_title'     => get_the_title( $match_post ),
                    'match_permalink' =>  add_query_arg('match_id', $match_id, $page_url_match_single),
                    'players'         => [],
                ];
            }

            $user = get_userdata( $player_id );

            if ( ! $user ) {
                continue; // یوزر حذف شده
            }

            $matches[ $match_id ]['players'][] = [
                'user_id'      => $player_id,
                'link'         => add_query_arg('player_id', $user->ID, $page_url_player_single),
                'display_name' => $user->display_name,
                'username'     => $user->user_login,
                'avatar_url'   => get_user_meta($user->ID, 'avatar_url', true) ?: self::$DEFAULT_AVATAR,
            ];
        }

        return array_values( $matches );
    }

    /**
     * گرفتن بازی‌های تیم ها (مرتب: ابتدا پایان‌نیافته، سپس پایان‌یافته)
     * @param int $player_id
     * @return array
     */
    public function get_team_games(int $team_id): array
    {
        // مرحله 1: گرفتن registration IDs
        $registration_ids = $this->get_registration_ids($team_id);

        if (empty($registration_ids)) {
            return []; // اگر ثبت‌نام ندارد، بازی ندارد
        }

        // مرحله 2: کوئری بازی‌ها که player_1 یا player_2 در registration_ids باشد
        $args = [
            'post_type' => 'mo_game',
            'posts_per_page' => -1,
            'meta_query' => [
                'relation' => 'OR',
                [
                    'key' => 'player_1',
                    'value' => $registration_ids,
                    'compare' => 'IN',
                ],
                [
                    'key' => 'player_2',
                    'value' => $registration_ids,
                    'compare' => 'IN',
                ],
            ],
            'orderby' => 'date',
            'order' => 'DESC',
        ];

        $games_posts = get_posts($args);
        $games = [];

        // جدا کردن پایان‌یافته و پایان‌نیافته
        $ongoing_games = [];
        $ended_games = [];

        foreach ($games_posts as $game_post) {
            $game_id = $game_post->ID;
            $status = get_post_meta($game_id, 'mo_game_status', true);
            $final_winner_name = get_post_meta($game_id, 'final_winner_name', true);
            $final_winner_id = get_post_meta($game_id, 'final_winner_id', true);
            $final_loser_name = get_post_meta($game_id, 'final_loser_name', true);
            $final_loser_id = get_post_meta($game_id, 'final_loser_id', true);
            $player_1 = get_post_meta($game_id, 'player_1', true);
            $player_2 = get_post_meta($game_id, 'player_2', true);
            $position_1 = get_post_meta($game_id, 'position_1', true);
            $position_2 = get_post_meta($game_id, 'position_2', true);
            $round = get_post_meta($game_id , "round_number" , true) ;
            $player_1_user_id = get_post_meta($player_1, 'user_id', true);
            $player_2_user_id = get_post_meta($player_2, 'user_id', true);
            $match_id = get_post_meta($game_id,"match_id",true) ;
            $match_type = get_post_meta($match_id,"knockout_table_type",true) ;
            $competition_type = get_post_meta($match_id,"competition_type",true) ;
            $match_name = get_post($match_id);
            $match_name = $match_name->post_title ?? '';
            $types = mo_match::$valid_types;
            $competition_type = $types[$competition_type] ?? '';


            // جزئیات بازی از matchGamesController
            $match_games_controller = new matchGamesController();
            $game_scores = $match_games_controller->get_game_scores($game_id, ''); // match_type خالی یا از meta بگیر
            $template_url = Helper::get_link_of_templates() ;
            $competition_types = wp_get_post_terms($match_id, 'competition_type');
            $term_name = '';
            if (!empty($competition_types))
            {
                $term_name = $competition_types[0]->name;
                $match_name = $match_name .'('.$term_name.')';
            }

            if ($player_1 == $final_winner_id)
            {
                $final_winner_id = $player_1_user_id;
                $final_loser_id = $player_2_user_id;
            }
            if ($player_1 == $final_loser_id)
            {
                $final_loser_id = $player_1_user_id;
                $final_winner_id = $player_2_user_id;
            }
            // آماده‌سازی داده‌ها برای تمپلیت (مشابه کد موجود)
            $game_data = [
                'game_id' => $game_id,
                'title' => $game_post->post_title,
                'time' => (new \App\model\mo_automatic_match_time())->get_game_time($game_id, $match_id, $round, (int)$position_1, (int)$position_2),  // تغییر: از مدل می‌گیرد
                'address' => get_post_meta($game_id, 'address', true),
                'status' => $status,
                'scores' => $game_scores,
                'final_scores' => $match_games_controller->get_match_players_final_scores($game_scores),
                'frames_data' => $match_games_controller->get_match_frames_data($game_scores),
                'player_1_name' => $match_games_controller->get_player_name($match_type,$player_1),
                'player_2_name' => $match_games_controller->get_player_name($match_type,$player_2),
                'player_1_avatar' => $match_games_controller->get_player_avatar($player_1),
                'player_2_avatar' => $match_games_controller->get_player_avatar($player_2),
                'player_1_url' => $template_url."?player_id=$player_1_user_id",
                'player_2_url' => $template_url."?player_id=$player_2_user_id",
                'competition_type' => $competition_type,
                'match_name'  => $match_name,
                'final_winner_name' => $final_winner_name,
                'final_loser_name' => $final_loser_name,
                'final_winner_id' => $final_winner_id,
                'final_loser_id' => $final_loser_id,

                // سایر فیلدها مثل player_1_name و غیره از get_games_array اگر نیاز
            ];

            if ($status === 'mo_end') {
                $ended_games[] = $game_data;
            } else {
                $ongoing_games[] = $game_data;
            }
        }

        // ترکیب: ابتدا ongoing، سپس ended
        return array_merge($ongoing_games, $ended_games);
    }

    public function get_registration_ids(int $team_id)
    {
        $lineup_posts = get_posts( [
            'post_type'      => self::LINEUP_POST_TYPE,
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'meta_query'     => [
                [
                    'key'     => '_team_id',
                    'value'   => $team_id,
                    'compare' => '=',
                ],
            ],
            'no_found_rows'  => true,
            'fields' => 'ids', // فقط IDها
        ] );
        return $lineup_posts;
    }
}