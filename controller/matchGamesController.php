<?php

namespace App\controller;

use App\inc\Frontend\Components\Component;
use App\inc\Frontend\Components\GameComponent;
use App\inc\JalaliDatepicker;
use App\inc\MatchSummary;
use App\inc\Status\GameStatus;
use App\model\mo_automatic_match_time;
use App\model\mo_match;
use App\model\notice;
use AsInc\Helper;

/**
 * MatchGamesController: کنترلر برای گرفتن آرایه بازی‌های یک مسابقه
 * - خروجی: آرایه games (هر game: ['game_id' => int, 'winner_id' => int|null, 'winner_name' => string, 'loser_id' => int|null, 'loser_name' => string, 'status' => string, 'date' => string]).
 * - match_id الزامی (>0) – اگر نامعتبر، notice error و return [].
 * - فیلتر: post_type='mo_game' با meta 'match_id' == input (همه status).
 * - Name: از user display_name یا team post_title.
 * - Notice: از $this->notice->set_notice (فرض init در constructor – اگر class Notice نداری، بفرست تا فیکس کنم).
 * - استفاده: $controller = new MatchGamesController(); $games = $controller->get_games_array($match_id); // در view loop بزن
 */
class matchGamesController
{
    private $wpdb;
    public $notice;  // Notice class (init در constructor یا external)
    public $user ;
    public $model_match ;
    public $component;
    public $game_component;

    public function __construct()
    {
        global $wpdb;
        $this->wpdb = $wpdb;

        $this->notice = new notice() ;
        $this->user = \App\model\user::get_instance() ;
        $this->model_match = new mo_match() ;
        $this->component = new Component();
        $this->game_component = new GameComponent(new GameStatus());
    }

    /**
     * گرفتن آرایه بازی‌های مسابقه
     * - اگر match_id نامعتبر، notice error و return [].
     * - خروجی: array [0 => ['game_id' => 123, 'winner_id' => 1344, 'winner_name' => 'Ali', ...], ...]
     *
     * @param int $match_id ID مسابقه (الزامی >0)
     * @return array آرایه games یا []
     */
    public function get_games_array( $match_id): array
    {
        $games = [];  // خروجی آرایه

        // چک match_id الزامی
        if ($match_id <= 0) {
            $this->notice->set_notice('invalid_match_id', 'Match ID الزامی است و باید عدد مثبت باشد.', 'error');
            return $games;
        }

        // چک وجود match
        $match_post = get_post($match_id);
        if (!$match_post || $match_post->post_type !== 'mo_match') {
            $this->notice->set_notice('match_not_found', "مسابقه با ID {$match_id} یافت نشد یا معتبر نیست.", 'error');
            return $games;
        }

        $model = new mo_automatic_match_time();
        $times = $model->getAllWithTimestamp($match_id);

        // گام 1: گرفتن همه game posts مربوط به match_id
        $game_posts = get_posts([
            'post_type'      => 'mo_game',
            'posts_per_page' => -1,
            'meta_query'     => [
                [
                    'key'     => 'match_id',
                    'value'   => $match_id,
                    'compare' => '=',
                    'type'    => 'NUMERIC',
                ],
            ],
            'post_status'    => 'publish',
        ]);

        if (empty($game_posts)) {
            $this->notice->set_notice('no_games_found', 'هیچ بازی‌ای برای این مسابقه یافت نشد.', 'warning');
            return $games;
        }

        $game_ids   = wp_list_pluck($game_posts, 'ID');
        $game_count = count($game_ids);

        // URLهای صفحه‌ها
        $page_id                      = get_option('as_player_single_page_id');
        $page_url                     = get_permalink($page_id);
        $template_url                 = $page_url;

        $page_id_details              = get_option('as_player_game_details_page_id');
        $player_game_details_page_url = get_permalink($page_id_details);

        $page_id_live                 = get_option('as_gallery_live_page_id');
        $page_live_url                = get_permalink($page_id_live);

        foreach ($game_ids as $game_id) {
            $player_1  = get_post_meta($game_id, 'player_1', true);
            $player_2  = get_post_meta($game_id, 'player_2', true);
            $status    = get_post_meta($game_id, 'mo_game_status', true) ?: 'نامشخص';

            $check_iframe = metadata_exists('post', $game_id, '_link_aparat');
            if ($status == 'mo_end') $check_iframe = false;

            // user_id برای بازیکن‌ها (برای مسابقات غیر تیمی)
            $player_1_user_id = get_post_meta($player_1, 'user_id', true);
            $player_2_user_id = get_post_meta($player_2, 'user_id', true);

            // متاهای لازم
            $winner_id  = get_post_meta($game_id, 'final_winner_id', true);
            $loser_id   = get_post_meta($game_id, 'final_loser_id', true);
            $date       = get_the_date('Y-m-d H:i', $game_id) ?: 'نامشخص';
            $match_type = $this->model_match->get_match_table_type($match_id);

            $is_team_match = in_array($match_type, ['teamEvent', 'leagueTeam'], true);

            // ====== آواتار بازیکن ۱ و ۲ ======
            if ($is_team_match) {
                $avatar_1 = get_the_post_thumbnail_url($player_1, 'thumbnail')
                    ?: Helper::getAvatar('default_avatar_attachment_id');
                $avatar_2 = get_the_post_thumbnail_url($player_2, 'thumbnail')
                    ?: Helper::getAvatar('default_avatar_attachment_id');
            } else {
                $avatar_1 = $this->get_player_avatar($player_1_user_id);
                $avatar_2 = $this->get_player_avatar($player_2_user_id);
            }

            // ====== نام‌ها ======
            $player_1_name = $this->get_player_name($match_type, $player_1);
            $player_2_name = $this->get_player_name($match_type, $player_2);

            // ====== نام و آواتار برنده ======
            $winner_name   = '';
            $winner_avatar = null;
            if ($winner_id) {
                $winner_name = $this->get_player_name($match_type, $winner_id);
                if ($is_team_match) {
                    $winner_avatar = get_the_post_thumbnail_url($winner_id, 'thumbnail')
                        ?: Helper::getAvatar('default_avatar_attachment_id');
                } else {
                    $winner_user_id = get_post_meta($winner_id, 'user_id', true);
                    $winner_avatar  = $this->get_player_avatar($winner_user_id);
                }
            }

            // ====== نام و آواتار بازنده ======
            $loser_name   = '';
            $loser_avatar = null;
            if ($loser_id) {
                $loser_name = $this->get_player_name($match_type, $loser_id);
                if ($is_team_match) {
                    $loser_avatar = get_the_post_thumbnail_url($loser_id, 'thumbnail')
                        ?: Helper::getAvatar('default_avatar_attachment_id');
                } else {
                    $loser_user_id = get_post_meta($loser_id, 'user_id', true);
                    $loser_avatar  = $this->get_player_avatar($loser_user_id);
                }
            }

            // امتیازات
            $game_scores = $this->get_game_scores($game_id, $match_type);

            // داور
            $referee_id   = get_post_meta($game_id, 'referee', true);
            $referee_name = '';
            if ($referee_id) {
                $referee_name = $this->user->get_user_display_name($referee_id);
            }

            // round و position
            $round      = (int) (get_post_meta($game_id, 'round_number', true) ?: 0);
            $position_1 = get_post_meta($game_id, 'position_1', true);
            $position_2 = get_post_meta($game_id, 'position_2', true);
            $position   = !empty($position_1) ? (int) $position_1 : (!empty($position_2) ? (int) $position_2 : 0);

            $row        = $this->find_scheduled_game_by_players($times, $position_1, $position_2, $round);
            $start_date = $row['start_date'] ?? [];
            if (!empty($start_date)) {
                $start_date = JalaliDatepicker::timestampToJalaliFormatted($start_date);
            }

            // URLهای پروفایل بازیکن‌ها
            $player_1_final_id = $is_team_match ? $player_1 : $player_1_user_id;
            $player_2_final_id = $is_team_match ? $player_2 : $player_2_user_id;

            $player_1_url = $template_url . "?player_id=" . $player_1_final_id;
            $player_2_url = $template_url . "?player_id=" . $player_2_final_id;

            // اضافه به آرایه
            $games[] = [
                'game_id'         => (int) $game_id,
                'title'           => get_the_title($game_id),
                'player_1'        => $player_1,
                'player_2'        => $player_2,
                'player_1_name'   => $player_1_name,
                'player_2_name'   => $player_2_name,
                'player_1_avatar' => $avatar_1,
                'player_2_avatar' => $avatar_2,
                'player_1_url'    => $player_1_url,
                'player_2_url'    => $player_2_url,
                'winner_id'       => $winner_id ? (int) $winner_id : null,
                'winner_name'     => $winner_name,
                'winner_avatar'   => $winner_avatar,
                'loser_id'        => $loser_id ? (int) $loser_id : null,
                'loser_name'      => $loser_name,
                'loser_avatar'    => $loser_avatar,
                'status'          => $status,
                'date'            => $start_date['date'] ?? '',
                'time'            => $start_date['time'] ?? '',
                'address'         => get_post_meta($game_id, 'address', true),
                'referee'         => $referee_name,
                'scores'          => $game_scores,
                'final_scores'    => $this->get_match_players_final_scores($game_scores),
                'frames_data'     => $this->get_match_frames_data($game_scores),
                'round'           => $round,
                'position'        => $position,
                'iframe_code'     => $check_iframe,
                'live'            => add_query_arg('game_id', $game_id, $page_live_url),
                'link_show_details' => add_query_arg('game_id', $game_id, $player_game_details_page_url),
            ];
        }

        // مرتب‌سازی بر اساس round و سپس position
        usort($games, function ($a, $b) {
            if ($a['round'] != $b['round']) {
                return $a['round'] <=> $b['round'];
            }
            return $a['position'] <=> $b['position'];
        });

        $component = new GameComponent(new GameStatus());
        foreach ($games as &$game) {
            $game_match_id = get_post_meta($game['game_id'], 'match_id', true);
            $game['player_one']['display_name'] = $game['player_1_name'];
            $game['player_two']['display_name'] = $game['player_2_name'];
            $game['start_time'] = $game['time'];
            $game['start_date'] = $game['date'];
            $game['match_name'] = get_the_title($game_match_id);
            $thumbnail_url      = get_the_post_thumbnail_url($game['game_id'], 'full', true);
            $game['image_game'] = $thumbnail_url;
            $game['btn']        = $component->share_text($game);
            $game['copy']       = $component->text_copy($game);
        }
        unset($game);

        return $games;
    }

    public function find_scheduled_game_by_players($times,$player_1,$player_2,$round)
    {
        $found_row = null;

        foreach ($times as $row) {
            if (
                isset($row['player_1_position'], $row['player_2_position']) &&
                (int)$row['player_1_position'] === (int)$player_1 &&
                (int)$row['player_2_position'] === (int)$player_2 &&
                (int)$row['round_number']      === (int)$round
            ) {
                $found_row = $row;
                break; // به اولین نتیجه که رسیدیم کافیه
            }
        }
        return $found_row;
    }

    public function get_games_array_old( $match_id): array
    {

        $games = [];  // خروجی آرایه

        // چک match_id الزامی
        if ($match_id <= 0) {
            $this->notice->set_notice('invalid_match_id', 'Match ID الزامی است و باید عدد مثبت باشد.', 'error');
            return $games;  // []
        }

        // چک وجود match (اختیاری)
        $match_post = get_post($match_id);
        if (!$match_post || $match_post->post_type !== 'mo_match') {
            $this->notice->set_notice('match_not_found', "مسابقه با ID {$match_id} یافت نشد یا معتبر نیست.", 'error');
            return $games;  // []
        }

        // گام 1: گرفتن همه game posts مربوط به match_id (با WP_Query – رویکرد جدید)
        $game_posts = get_posts([
            'post_type' => 'mo_game',
            'posts_per_page' => -1,  // همه
            'meta_query' => [
                [
                    'key' => 'match_id',
                    'value' => $match_id,
                    'compare' => '=',  // دقیق
                    'type' => 'NUMERIC',  // int match_id
                ],
            ],
            'post_status' => 'publish',  // فرض publish برای games
            'orderby' => 'date',  // sort by date
            'order' => 'DESC',  // جدیدترین اول
        ]);

        if (empty($game_posts)) {
            $this->notice->set_notice('no_games_found', 'هیچ بازی‌ای برای این مسابقه یافت نشد.', 'warning');
            return $games;  // []
        }

        $game_ids = wp_list_pluck($game_posts, 'ID');  // array [123, 456, ...] – ساده و امن

        // گام 2: حلقه روی game_ids – استخراج info و اضافه به آرایه (با توابع جدید name/avatar)
        $game_count = count($game_ids);  // مستقیم از posts
        foreach ($game_ids as $game_id) {
            $player_1 = get_post_meta($game_id, 'player_1', true);
            $player_2 = get_post_meta($game_id, 'player_2', true);

            $player_1_user_id = get_post_meta($player_1, 'user_id', true);
            $player_2_user_id = get_post_meta($player_2, 'user_id', true);

            // metaهای لازم
            $winner_id = get_post_meta($game_id, 'final_winner_id', true);
            $loser_id = get_post_meta($game_id, 'final_loser_id', true);
            $status = get_post_meta($game_id, 'mo_game_status', true) ?: 'نامشخص';
            $date = get_the_date('Y-m-d H:i', $game_id) ?: 'نامشخص';
            $match_type = $this->model_match->get_match_table_type($match_id) ;
            // نام و avatar با توابع جدید
            $winner_name = $this->get_player_name($match_type,$winner_id);
            $winner_avatar = $this->get_player_avatar($winner_id);
            $loser_name = $this->get_player_name($match_type,$loser_id);
            $loser_avatar = $this->get_player_avatar($loser_id);
            $game_scores = $this->get_game_scores($game_id,$match_type) ;
            $template_url = Helper::get_link_of_templates() ;
            // اضافه به آرایه (indexed numeric)
            $is_team_match = in_array($match_type, ['teamEvent', 'leagueTeam'], true);

            $player_1_final_id = $is_team_match ? $player_1 : $player_1_user_id;
            $player_2_final_id = $is_team_match ? $player_2 : $player_2_user_id;

            $player_1_url = $template_url . "?player_id=" . $player_1_final_id;
            $player_2_url = $template_url . "?player_id=" . $player_2_final_id;
            $games[] = [
                'game_id' => (int) $game_id,
                'title' =>get_the_title($game_id),
                'player_1' => $player_1,
                'player_2' => $player_2,
                'player_1_name' => $this->get_player_name($match_type,$player_1),
                'player_2_name' => $this->get_player_name($match_type,$player_2),
                'player_1_avatar' => $this->get_player_avatar($player_1),
                'player_2_avatar' => $this->get_player_avatar($player_2),
                'player_1_url' => $player_1_url,
                'player_2_url' => $player_2_url,
                'winner_id' => $winner_id ? (int) $winner_id : null,
                'winner_name' => $winner_name,
                'winner_avatar' => $winner_avatar,  // string|null
                'loser_id' => $loser_id ? (int) $loser_id : null,
                'loser_name' => $loser_name,
                'loser_avatar' => $loser_avatar,  // string|null
                'status' => $status,
                'date' => $date,
                'time' => get_post_meta($game_id,"time",true),
                'address' => get_post_meta($game_id,"address",true),
                'scores' => $game_scores,
                'final_scores' => $this->get_match_players_final_scores($game_scores) ,
                'frames_data' => $this->get_match_frames_data($game_scores)
                // اگر meta دیگه (مثل score, round) بخوای، اضافه کن
            ];
        }

        // Notice موفقیت (اختیاری)
        $this->notice->set_notice('games_loaded', "تعداد {$game_count} بازی برای مسابقه {$match_id} بارگیری شد.", 'success');

        return $games;  // آرایه کامل
    }

    /**
     * Helper: گرفتن نام player/team
     * @param int|null $player_id
     * @return string
     */
    public function get_player_name($knockout,$player_id): string
    {
        return $this->user->get_player_name($knockout,$player_id) ;
    }

    public function get_match_players_final_scores($game_scores){

        $player1_wins = 0;
        $player2_wins = 0;
        if (isset($game_scores['player1']['frames']) && isset($game_scores['player2']['frames'])) {

            foreach ($game_scores['player1']['frames'] as $frame_id => $frame_data_p1) {

                $p1_points = $frame_data_p1['points'];  // points player1 در frame
                $p2_points = $game_scores['player2']['frames'][$frame_id]['points'] ?? 0;  // points player2 در همان frame
                if ($p1_points > $p2_points) {
                    $player1_wins++;  // player1 برده
                } elseif ($p2_points > $p1_points) {
                    $player2_wins++;  // player2 برده
                }
                // اگر برابر، draw – count نمی‌کنیم

            }

            return array(
                "player1_wins" => $player1_wins ,
                "player2_wins" => $player2_wins ,
            );
        }

        return array(
            "player1_wins" => 0 ,
            "player2_wins" => 0 ,
        );
    }
    public function get_match_frames_data($game_scores)
    {
        $result = [] ;

        $points2 = [];
        $points1 = [];
        $index2 = 0;
        $plusfiftin2 = 0;
        $plusfiftin1 = 0;
        if(!isset($game_scores['player2']) OR !isset($game_scores['player1'])) {
            return array(
                "plusfiftin2" => 0 ,
                "plusfiftin1" => 0 ,
                "points1" => $points1 ,
                "points2" => $points2 ,

            );
        }
        foreach ($frame2 = $game_scores['player2']['frames'] as $frame2) {
            $plusfiftin2 = 0;
            if ($frame2["breaks"] >= 50) {
                $plusfiftin2++;
            }
            $points2[$index2] = $frame2["points"];

            $index2++;
        }
        $i = 0;
        foreach ($game_scores['player1']['frames'] as $frame1) {

            $plusfiftin1 = 0;
            if ($frame1["breaks"] >= 50) {
                $plusfiftin1++;
            }
            $points1[$i] = $frame1["points"];

            $i++ ;
        }

        return array(
            "plusfiftin2" => $plusfiftin2 ,
            "plusfiftin1" => $plusfiftin1 ,
            "points1" => $points1 ,
            "points2" => $points2 ,

        );

    }
    public function get_player_avatar( $player_id)
    {
        $user_id = get_post_meta($player_id,"user_id",true) ;
       return $this->user->get_avatar_url($user_id) ;
    }


    /**
     * تابع محاسبه امتیازات، breaks و highBreak برای یک game (از جدول scores و mo_frame)
     * - ورودی: game_id (ID پست mo_game).
     * - خروجی: array ['player1' => ['player_id' => int, 'name' => string, 'frames' => [frame_id => ['points' => int, 'breaks' => int, 'high_break' => int]], 'total_points' => int, 'total_breaks' => int, 'max_high_break' => int], 'player2' => ...].
     * - Frames: حلقه روی mo_frame با meta game_id == input.
     * - Per frame: query scores ORDER BY id ASC, محاسبه score/break/highBreak مثل پنل داور.
     * - Status 'ok': score + break به active. 'foul': فقط score به active (break end بدون + point).
     * - Break end: تغییر active → highBreak update قبلی, break reset.
     * - Total: جمع frames (total_points = sum points, total_breaks = sum breaks, max_high_break = max high_break).
     * - Name: از get_player_name helper (user, mo_r_match_user, mo_team).
     * - اگر game_id invalid یا no data، return [].
     * - SOLID: Single responsibility (محاسبه game), helpers private, testable (per frame data).
     *
     * @param int $game_id ID پست mo_game
     * @return array ['player1' => [...], 'player2' => [...]] یا []
     */
    function get_game_scores(int $game_id, $match_type): array
    {
        global $wpdb;
        $scores_table = $wpdb->prefix . 'scores';

        // چک game_id معتبر
        $game_post = get_post($game_id);
        if (!$game_post || $game_post->post_type !== 'mo_game') {
            return [];
        }

        $player1_id = get_post_meta($game_id, 'player_1', true);
        $player2_id = get_post_meta($game_id, 'player_2', true);
        if (!$player1_id || !$player2_id) {
            return [];
        }

        // Nameها
        $player1_name = $this->user->get_player_name($match_type, $player1_id);
        $player2_name = $this->user->get_player_name($match_type, $player2_id);

        $player_1_user_id = get_post_meta($player1_id, 'user_id', true);
        $player_2_user_id = get_post_meta($player2_id, 'user_id', true);

        $page_id     = get_option('as_player_single_page_id');
        $page_url    = get_permalink($page_id);
        $template_url = $page_url;

        // 🆕 تشخیص نوع: تیم یا بازیکن
        $is_team_match = in_array($match_type, ['teamEvent', 'leagueTeam'], true);

        if ($is_team_match) {
            $player_1_profile_id = $player1_id;
            $player_2_profile_id = $player2_id;

            $avatar1 = get_the_post_thumbnail_url($player1_id, 'thumbnail') ?: Helper::getAvatar('default_avatar_attachment_id');
            $avatar2 = get_the_post_thumbnail_url($player2_id, 'thumbnail') ?: Helper::getAvatar('default_avatar_attachment_id');
        } else {
            $player_1_profile_id = $player_1_user_id;
            $player_2_profile_id = $player_2_user_id;

            $avatar1 = $this->get_player_avatar($player_1_user_id);
            $avatar2 = $this->get_player_avatar($player_2_user_id);
        }

        $player_1_url = $template_url . "?player_id=" . $player_1_profile_id;
        $player_2_url = $template_url . "?player_id=" . $player_2_profile_id;

        // گرفتن همه‌ی فریم‌های بازی
        $frames_posts = get_posts([
            'post_type'      => 'mo_frame',
            'posts_per_page' => -1,
            'meta_query'     => [
                [
                    'key'     => 'game_id',
                    'value'   => $game_id,
                    'compare' => '=',
                    'type'    => 'NUMERIC',
                ],
            ],
            'post_status'    => 'publish',
            'orderby'        => 'ID',
            'order'          => 'ASC',
        ]);

        if (empty($frames_posts)) {
            return [
                'player1' => [
                    'player_id'      => (int) $player1_id,
                    'url'            => $player_1_url,
                    'avatar'         => $avatar1,
                    'name'           => $player1_name,
                    'frames'         => [],
                    'total_points'   => 0,
                    'break50'        => 0,
                    'total_breaks'   => 0,
                    'max_high_break' => 0,
                ],
                'player2' => [
                    'player_id'      => (int) $player2_id,
                    'url'            => $player_2_url,
                    'avatar'         => $avatar2,
                    'name'           => $player2_name,
                    'frames'         => [],
                    'total_points'   => 0,
                    'break50'        => 0,
                    'total_breaks'   => 0,
                    'max_high_break' => 0,
                ],
            ];
        }

        $frame_ids = wp_list_pluck($frames_posts, 'ID');

        $player_stats = [
            'player1' => [
                'player_id'      => (int) $player1_id,
                'url'            => $player_1_url,
                'avatar'         => $avatar1,
                'name'           => $player1_name,
                'frames'         => [],
                'total_points'   => 0,
                'break50'        => 0,
                'total_breaks'   => 0,
                'max_high_break' => 0,
            ],
            'player2' => [
                'player_id'      => (int) $player2_id,
                'url'            => $player_2_url,
                'avatar'         => $avatar2,
                'name'           => $player2_name,
                'frames'         => [],
                'total_points'   => 0,
                'break50'        => 0,
                'total_breaks'   => 0,
                'max_high_break' => 0,
            ],
        ];

        foreach ($frame_ids as $frame_id) {
            $scores = $wpdb->get_results(
                $wpdb->prepare("SELECT * FROM $scores_table WHERE frame_id = %d ORDER BY id ASC", $frame_id),
                ARRAY_A
            );

            $frame_data_p1 = ['points' => 0, 'breaks' => 0, 'high_break' => 0];
            $frame_data_p2 = ['points' => 0, 'breaks' => 0, 'high_break' => 0];

            if (!empty($scores)) {
                $last_active_id       = null;
                $current_break_id     = null;
                $current_break_points = 0;

                foreach ($scores as $score) {
                    $active_id = (int) $score['active_player_id'];
                    $point     = (int) $score['point'];
                    $status    = $score['status'];

                    if ($active_id == $player1_id) {
                        $frame_data_p1['points'] += $point;
                    } elseif ($active_id == $player2_id) {
                        $frame_data_p2['points'] += $point;
                    }

                    if ($status === 'ok' && $point > 0) {
                        if ($last_active_id !== null && $active_id !== $last_active_id) {
                            if ($last_active_id == $player1_id) {
                                if ($current_break_points > $frame_data_p1['high_break']) {
                                    $frame_data_p1['high_break'] = $current_break_points;
                                }
                                $frame_data_p1['breaks']++;
                            } elseif ($last_active_id == $player2_id) {
                                if ($current_break_points > $frame_data_p2['high_break']) {
                                    $frame_data_p2['high_break'] = $current_break_points;
                                }
                                $frame_data_p2['breaks']++;
                            }
                            $current_break_points = 0;
                        }
                        if ($current_break_id === null) {
                            $current_break_id = $active_id;
                        }
                        $current_break_points += $point;
                    } elseif ($status === 'foul') {
                        if ($current_break_id !== null) {
                            if ($current_break_id == $player1_id) {
                                if ($current_break_points > $frame_data_p1['high_break']) {
                                    $frame_data_p1['high_break'] = $current_break_points;
                                }
                                $frame_data_p1['breaks']++;
                            } elseif ($current_break_id == $player2_id) {
                                if ($current_break_points > $frame_data_p2['high_break']) {
                                    $frame_data_p2['high_break'] = $current_break_points;
                                }
                                $frame_data_p2['breaks']++;
                            }
                            $current_break_id = null;
                            $current_break_points = 0;
                        }
                    }
                    $last_active_id = $active_id;
                }

                if ($current_break_id !== null && $current_break_points > 0) {
                    if ($current_break_id == $player1_id) {
                        if ($current_break_points > $frame_data_p1['high_break']) {
                            $frame_data_p1['high_break'] = $current_break_points;
                        }
                        $frame_data_p1['breaks']++;
                    } elseif ($current_break_id == $player2_id) {
                        if ($current_break_points > $frame_data_p2['high_break']) {
                            $frame_data_p2['high_break'] = $current_break_points;
                        }
                        $frame_data_p2['breaks']++;
                    }
                }
            } else {
                // 🆕 خواندن از mo_frame (روش ثبت سریع)
                $frame_data_p1['points'] = (int) get_post_meta($frame_id, 'player1_score', true);
                $frame_data_p2['points'] = (int) get_post_meta($frame_id, 'player2_score', true);
            }

            // اضافه به frames
            $player_stats['player1']['frames'][$frame_id] = $frame_data_p1;
            $player_stats['player2']['frames'][$frame_id] = $frame_data_p2;

            // 🆕 شمارش break50
            if ($frame_data_p1['high_break'] >= 50) {
                $player_stats['player1']['break50']++;
            }
            if ($frame_data_p2['high_break'] >= 50) {
                $player_stats['player2']['break50']++;
            }

            // Total
            $player_stats['player1']['total_points'] += $frame_data_p1['points'];
            $player_stats['player1']['total_breaks'] += $frame_data_p1['breaks'];
            if ($frame_data_p1['high_break'] > $player_stats['player1']['max_high_break']) {
                $player_stats['player1']['max_high_break'] = $frame_data_p1['high_break'];
            }
            $player_stats['player2']['total_points'] += $frame_data_p2['points'];
            $player_stats['player2']['total_breaks'] += $frame_data_p2['breaks'];
            if ($frame_data_p2['high_break'] > $player_stats['player2']['max_high_break']) {
                $player_stats['player2']['max_high_break'] = $frame_data_p2['high_break'];
            }
        }

        return $player_stats;
    }


    public function getUpcomingGames($upcoming_days,$page_num)
    {
        $class = new MatchSummary($page_num);
        $games = $class->getSummary($upcoming_days);
        return $games;
    }

    public function getUpcomingGamesJS($upcoming_days,$page_num)
    {
        $games = $this->getUpcomingGames($upcoming_days,$page_num);
        $html  = $this->game_component->render_list([
            'games'   => $games,
            'is_home' => true
        ]);
        return $html;
    }



}
