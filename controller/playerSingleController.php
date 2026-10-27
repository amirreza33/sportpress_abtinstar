<?php

namespace App\controller;

use App\inc\Frontend\Components\PlayerComparisonComponent;
use App\model\mo_game;
use App\model\mo_match;
use App\model\rankingModel;
use App\model\user;
use AsInc\Helper;

class playerSingleController
{
    private $rankingModel;
    private $moGameModel;
    private $userModel;

    public function __construct()
    {
        $this->rankingModel = new rankingModel();
        $this->moGameModel   = new mo_game();
        $this->userModel     = user::get_instance();
    }

    /**
     * متد اصلی صفحه پروفایل
     */
    public function index()
    {
        $player_id = intval($_GET['player_id'] ?? 0);

        if (!$player_id) {
            echo '<p>شناسه بازیکن نامعتبر است.</p>';
            return;
        }

        $player_type = $this->get_player_type($player_id);
        if (!$player_type) {
            echo '<p>بازیکن یافت نشد.</p>';
            return;
        }

        $profile_id_for_stats = $this->get_profile_id_for_stats($player_id, $player_type);
        $stats = \App\inc\PlayerTeamStats::get_stats(
            $profile_id_for_stats,
            $player_type === 'team' ? 'team' : 'player'
        );

        $player_info = $this->get_player_info($player_id, $player_type, $stats);

        // 🆕 صفحه‌بندی
        $per_page  = 20;
        $paginated = $this->get_player_games_paginated($player_id, $per_page, 0);

        return [
            'player_info'       => $player_info,
            'total_score'       => $stats['total_score'],
            'games_count'       => $stats['games_count'],
            'player_games'      => $paginated['games'],
            'is_team'           => ($player_type === 'team'),
            'games_total'       => $paginated['total'],
            'games_per_page'    => $per_page,
            'games_page'        => 1,
            'games_total_pages' => $paginated['total_pages'],
        ];
    }


    /**
     * 🆕 گرفتن بازی‌های صفحه‌بندی‌شده (تفکیک تیم/بازیکن)
     */
    public function get_player_games_paginated(int $player_id, int $limit = 20, int $offset = 0): array
    {
        // تشخیص نوع پروفایل
        $post    = get_post($player_id);
        $is_team = ($post && $post->post_type === 'mo_team');

        // گرفتن شناسه‌های جستجو در mo_game
        if ($is_team) {
            // برای تیم: مستقیم team_id
            $search_ids = [$player_id];
        } else {
            // برای بازیکن: mo_r_match_user IDs
            $search_ids = $this->get_registration_ids($player_id);
            if (empty($search_ids)) {
                return [
                    'games'       => [],
                    'total'       => 0,
                    'page'        => 1,
                    'per_page'    => $limit,
                    'total_pages' => 0,
                ];
            }
        }

        // گرفتن همه‌ی بازی‌ها
        $all_posts = get_posts([
            'post_type'      => 'mo_game',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
            'meta_query'     => [
                'relation' => 'AND',
                [
                    'key'     => 'mo_game_status',
                    'value'   => 'mo_end',
                    'compare' => '=',
                ],
                [
                    'relation' => 'OR',
                    [ 'key' => 'player_1', 'value' => $search_ids, 'compare' => 'IN' ],
                    [ 'key' => 'player_2', 'value' => $search_ids, 'compare' => 'IN' ],
                ],
            ],
        ]);

        $total = count($all_posts);

        // اول ongoing، بعد ended
        $ongoing = [];
        $ended   = [];
        foreach ($all_posts as $game_post) {
            $status = get_post_meta($game_post->ID, 'mo_game_status', true);
            if ($status === 'mo_end') {
                $ended[] = $game_post;
            } else {
                $ongoing[] = $game_post;
            }
        }
        $sorted_posts = array_merge($ongoing, $ended);

        $page        = max(1, (int) (($offset / max(1, $limit)) + 1));
        $total_pages = (int) ceil($total / max(1, $limit));
        $paged_posts = array_slice($sorted_posts, $offset, $limit);

        $games = $this->format_player_games(
            $paged_posts,
            $player_id,
            $is_team,
            $search_ids
        );

        return [
            'games'       => $games,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $limit,
            'total_pages' => $total_pages,
        ];
    }

    /**
     * 🆕 آماده‌سازی آرایه‌ی هر بازی (تفکیک تیم/بازیکن)
     */

    /**
     * 🆕 آماده‌سازی آرایه‌ی هر بازی (تفکیک تیم/بازیکن)
     */
    private function format_player_games(array $games_posts, int $player_id, bool $is_team, array $search_ids): array
    {
        $games = [];

        // نام پروفایل فعلی (برای محاسبه‌ی rival)
        if ($is_team) {
            $profile_post = get_post($player_id);
            $my_name = $profile_post ? $profile_post->post_title : '';
        } else {
            $user_data = get_userdata($player_id);
            $my_name = $user_data ? $user_data->display_name : '';
        }

        foreach ($games_posts as $game_post) {
            $game_id = $game_post->ID;

            $status           = get_post_meta($game_id, 'mo_game_status', true);
            $final_winner_id  = get_post_meta($game_id, 'final_winner_id', true);
            $final_loser_id   = get_post_meta($game_id, 'final_loser_id', true);
            $player_1         = get_post_meta($game_id, 'player_1', true);
            $player_2         = get_post_meta($game_id, 'player_2', true);
            $position_1       = get_post_meta($game_id, 'position_1', true);
            $position_2       = get_post_meta($game_id, 'position_2', true);
            $round            = get_post_meta($game_id, 'round_number', true);
            $match_id         = get_post_meta($game_id, 'match_id', true);
            $match_type       = get_post_meta($match_id, 'knockout_table_type', true);
            $competition_type = get_post_meta($match_id, 'competition_type', true);
            $match_name_post  = get_post($match_id);
            $match_name       = $match_name_post ? $match_name_post->post_title : '';

            $types            = mo_match::$valid_types;
            $competition_type = $types[$competition_type] ?? '';

            // 🆕 تعیین برد/باخت
            $result = 'در انتظار';
            if ($status === 'mo_end') {
                if ($is_team) {
                    if ((int) $final_winner_id === $player_id) $result = 'برد';
                    if ((int) $final_loser_id  === $player_id) $result = 'باخت';
                } else {
                    if (in_array((int) $final_winner_id, $search_ids, true)) $result = 'برد';
                    if (in_array((int) $final_loser_id,  $search_ids, true)) $result = 'باخت';
                }
            }

            // 🆕 لینک پروفایل
            $template_url = Helper::get_link_of_templates();

            if ($is_team) {
                $p1_url = $template_url . "?player_id=" . $player_1;
                $p2_url = $template_url . "?player_id=" . $player_2;
            } else {
                $p1_user_id = get_post_meta($player_1, 'user_id', true);
                $p2_user_id = get_post_meta($player_2, 'user_id', true);
                $p1_url = $template_url . "?player_id=" . $p1_user_id;
                $p2_url = $template_url . "?player_id=" . $p2_user_id;
            }

            // 🆕 term name
            $competition_types = wp_get_post_terms($match_id, 'competition_type');
            if (!empty($competition_types)) {
                $term_name  = $competition_types[0]->name;
                $match_name = $match_name . '(' . $term_name . ')';
            }

            // 🆕 گرفتن نام‌ها
            $match_games_controller = new matchGamesController();
            $game_scores = $match_games_controller->get_game_scores($game_id, $match_type);

            $p1_name = $match_games_controller->get_player_name($match_type, $player_1);
            $p2_name = $match_games_controller->get_player_name($match_type, $player_2);

            // 🆕 محاسبه‌ی rival (حریف)
            if ($p1_name === $my_name) {
                $rival = $p2_name;
            } elseif ($p2_name === $my_name) {
                $rival = $p1_name;
            } else {
                $rival = 'نامشخص';
            }

            $games[] = [
                'game_id'          => $game_id,
                'title'            => $game_post->post_title,
                'time'             => (new \App\model\mo_automatic_match_time())->get_game_time($game_id, $match_id, $round, (int) $position_1, (int) $position_2),
                'status'           => $status,
                'scores'           => $game_scores,
                'final_scores'     => $match_games_controller->get_match_players_final_scores($game_scores),
                'player_1_name'    => $p1_name,
                'player_2_name'    => $p2_name,
                'player_1_url'     => $p1_url,
                'player_2_url'     => $p2_url,
                'competition_type' => $competition_type,
                'match_name'       => $match_name,
                'final_winner_id'  => $final_winner_id,
                'final_loser_id'   => $final_loser_id,
                'result'           => $result,
                'rival'            => $rival,
            ];
        }

        return $games;
    }

    /**
     * 🆕 رندر HTML صفحه‌بندی
     */
    public function render_pagination_html(int $current_page, int $total_pages): void
    {
        if ($total_pages <= 1) return;

        $range = 2;
        $start = max(1, $current_page - $range);
        $end   = min($total_pages, $current_page + $range);

        echo '<div class="flex flex-wrap justify-center items-center gap-2 mt-6" data-games-pagination>';

        if ($current_page > 1) {
            echo '<button type="button" class="games-page-btn !text-white !bg-[#231212] !border !border-[#CA0000] rounded-md px-3 py-1.5 text-sm" data-page="' . ($current_page - 1) . '">قبلی</button>';
        }

        if ($start > 1) {
            echo '<button type="button" class="games-page-btn !text-white !bg-[#231212] !border !border-[#CA0000] rounded-md px-3 py-1.5 text-sm" data-page="1">1</button>';
            if ($start > 2) echo '<span class="!text-white px-1">...</span>';
        }

        for ($i = $start; $i <= $end; $i++) {
            $active = ($i === $current_page);
            $cls = $active
                ? '!text-white !bg-[#CA0000] !border !border-[#CA0000] rounded-md px-3 py-1.5 text-sm font-bold'
                : '!text-white !bg-[#231212] !border !border-[#CA0000] rounded-md px-3 py-1.5 text-sm';
            echo '<button type="button" class="games-page-btn ' . $cls . '" data-page="' . $i . '">' . $i . '</button>';
        }

        if ($end < $total_pages) {
            if ($end < $total_pages - 1) echo '<span class="!text-white px-1">...</span>';
            echo '<button type="button" class="games-page-btn !text-white !bg-[#231212] !border !border-[#CA0000] rounded-md px-3 py-1.5 text-sm" data-page="' . $total_pages . '">' . $total_pages . '</button>';
        }

        if ($current_page < $total_pages) {
            echo '<button type="button" class="games-page-btn !text-white !bg-[#231212] !border !border-[#CA0000] rounded-md px-3 py-1.5 text-sm" data-page="' . ($current_page + 1) . '">بعدی</button>';
        }

        echo '</div>';
    }


    /**
     * 🆕 گرفتن profile_id برای آمار
     */
    private function get_profile_id_for_stats(int $player_id, string $player_type): int
    {
        if ($player_type === 'team') {
            return $player_id;
        }

        $posts = get_posts([
            'post_type'      => 'mo_r_match_user',
            'posts_per_page' => 1,
            'fields'         => 'ids',
            'post_status'    => 'publish',
            'meta_query'     => [
                [ 'key' => 'user_id', 'value' => $player_id, 'type' => 'NUMERIC' ],
            ],
        ]);

        return !empty($posts) ? (int) $posts[0] : 0;
    }

    /**
     * نسخه JS (مقایسه بازیکنان)
     */
    public function indexForJS($player_id = 0)
    {
        if ($player_id === 0) $player_id = intval($_GET['player_id'] ?? 0);

        if (!$player_id) {
            echo '<p>شناسه بازیکن نامعتبر است.</p>';
            return;
        }

        $player_type = $this->get_player_type($player_id);
        if (!$player_type) {
            echo '<p>بازیکن یافت نشد.</p>';
            return;
        }

        $component = new PlayerComparisonComponent();

        $player_info = $this->get_player_info($player_id, $player_type);
        $player_info['htmlJS'] = $component->render_player_card([
            'player' => $player_info
        ]);
        $total_score  = $this->calculate_user_score($player_id, 10);
        $player_games = $this->get_player_games($player_id);
        $player_games = $this->preparePlayerGames($player_games, $player_info['name'], $player_id);

        $registration_ids = $this->get_registration_ids($player_id);
        $total_breaks     = Helper::calculateBreakTotals($player_games, $registration_ids, $player_id);

        return [
            'player_info'  => $player_info,
            'total_score'  => $total_score,
            'player_games' => $player_games,
            'total_breaks' => $total_breaks
        ];
    }

    public function preparePlayerGames($player_games, $name, $player_id)
    {
        foreach ($player_games as &$game) {
            $result = 'در انتظار';
            $rival = $name === $game['player_1_name']
                ? $game['player_2_name']
                : ($name === $game['player_2_name']
                    ? $game['player_1_name']
                    : 'نامشخص');
            if ($game['status'] == 'mo_end') {
                if ($game['final_winner_id'] == $player_id) $result = 'برد';
                if ($game['final_loser_id'] == $player_id)  $result = 'باخت';
            }
            $game['rival']  = $rival;
            $game['result'] = $result;
        }
        return $player_games;
    }

    private function get_player_type(int $player_id): string|false
    {
        $post = get_post($player_id);
        if ($post && $post->post_type === 'mo_team') return 'team';

        $user = get_userdata($player_id);
        if ($user) return 'user';

        return false;
    }

    private function get_player_info(int $player_id, string $player_type, array $stats = []): array
    {
        $info = [
            'type'         => $player_type,
            'avatar'       => Helper::getAvatar('default_avatar_attachment_id'),
            'name'         => 'نامشخص',
            'location'     => 'نامشخص',
            'ranking'      => 'نامشخص',
            'age'          => 'نامشخص',
            'province'     => 'نامشخص',
            'board_name'   => 'نامشخص',
            'founded_date' => 'نامشخص',
            'win_count'    => (int) ($stats['championships'] ?? 0),
            'description'  => '',
            'instagram'    => '#',
            'player_videos'       => [],
            'direct_video_upload' => [],
        ];

        if ($player_type === 'user') {
            $user_data = get_userdata($player_id);
            if ($user_data) {
                $info['avatar']       = $this->userModel->get_avatar_url($player_id);
                $info['instagram']    = get_user_meta($player_id, 'instagram', true) ?: '#';
                $info['name']         = $user_data->display_name;
                $info['location']     = get_user_meta($player_id, 'country', true) ?: 'نامشخص';
                $info['ranking']      = (int) get_user_meta($player_id, 'rank', true) ?: 'نامشخص';
                $info['age']          = get_user_meta($player_id, 'age', true) ?: 'نامشخص';
                $info['province']     = get_user_meta($player_id, 'province', true) ?: 'نامشخص';
                $info['board_name']   = get_user_meta($player_id, 'board_name', true) ?: 'نامشخص';
                $info['description']  = get_user_meta($player_id, 'description', true) ?: '';
                $info['player_videos']       = get_user_meta($player_id, 'player_videos', true) ?: [];
                $info['direct_video_upload'] = get_user_meta($player_id, 'direct_video_upload', true) ?: [];
            }
        } elseif ($player_type === 'team') {
            $post = get_post($player_id);
            if ($post) {
                $info['name']         = $post->post_title;
                $info['avatar']       = get_the_post_thumbnail_url($player_id, 'full')
                    ?: Helper::getAvatar('default_tournament_avatar_attachment_id');
                $info['founded_date'] = get_post_meta($player_id, 'founded_date', true) ?: 'نامشخص';
                $info['province']     = get_post_meta($player_id, 'province', true) ?: 'نامشخص';
                $info['board_name']   = get_post_meta($player_id, 'board_name', true) ?: 'نامشخص';
                $info['ranking']      = (int) get_post_meta($player_id, 'rank', true) ?: 'نامشخص';
                $info['description']  = $post->post_content ?: '';
                $info['instagram']    = get_post_meta($player_id, 'instagram', true) ?: '#';
            }
        }

        return $info;
    }

    private function calculate_user_score(int $player_id, $matchCount = 0): int
    {
        $registration_ids = $this->get_registration_ids($player_id, $matchCount);
        $win_count        = $this->get_win_count($registration_ids);
        return $this->calculate_score($win_count);
    }

    private function get_registration_ids(int $player_id, $matchCount = 0): array
    {
        $post    = get_post($player_id);
        $is_team = ($post && $post->post_type === 'mo_team');
        $meta_key = $is_team ? 'team_id' : 'user_id';

        $args = [
            'post_type'      => 'mo_r_match_user',
            'posts_per_page' => ($matchCount > 0) ? $matchCount : -1,
            'meta_query'     => [
                [ 'key' => $meta_key, 'value' => $player_id, 'compare' => '=' ],
            ],
            'fields'         => 'ids',
        ];

        return get_posts($args);
    }

    private function get_win_count(array $registration_ids): int
    {
        if (empty($registration_ids)) return 0;

        $win_count = 0;
        foreach ($registration_ids as $reg_id) {
            $wins = get_posts([
                'post_type'      => 'mo_game',
                'posts_per_page' => -1,
                'meta_query'     => [
                    [ 'key' => 'final_winner_id', 'value' => $reg_id, 'compare' => '=' ],
                ],
                'fields'         => 'ids',
            ]);
            $win_count += count($wins);
        }
        return $win_count;
    }

    private function calculate_score(int $win_count): int
    {
        return $win_count * 3;
    }

    /**
     * get_player_games قدیمی (برای indexForJS)
     */
    public function get_player_games(int $player_id): array
    {
        $post    = get_post($player_id);
        $is_team = ($post && $post->post_type === 'mo_team');

        $registration_ids = $this->get_registration_ids($player_id);
        if (empty($registration_ids)) return [];

        $games_posts = get_posts([
            'post_type'      => 'mo_game',
            'posts_per_page' => -1,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'meta_query'     => [
                'relation' => 'OR',
                [ 'key' => 'player_1', 'value' => $registration_ids, 'compare' => 'IN' ],
                [ 'key' => 'player_2', 'value' => $registration_ids, 'compare' => 'IN' ],
            ],
        ]);

        $ongoing = [];
        $ended   = [];

        $formatted = $this->format_player_games($games_posts, $player_id, $is_team, $registration_ids);

        foreach ($formatted as $g) {
            if ($g['status'] === 'mo_end') $ended[] = $g;
            else $ongoing[] = $g;
        }

        return array_merge($ongoing, $ended);
    }
}