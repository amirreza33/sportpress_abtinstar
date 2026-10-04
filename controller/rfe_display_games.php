<?php

namespace App\controller;

use App\model\mo_game;
use App\model\mo_match;
use App\model\user;
use AsInc\Helper;

class rfe_display_games extends dashboard
{

    public $title = "آبتین استار اسپرت پلاس"  ;
    public $user ;
    public $model_game ;
    public $model_match ;
    public function __construct()
    {


        parent::__construct() ;
        $this->user = user::get_instance() ;
        $this->model_game = new mo_game() ;
        $this->model_match = new mo_match() ;


    }







    public function index() {

        $data = array() ;

        if($this->model_match->validation_game_refree($this->notice,$this->user)){
            $res = $this->getGamesByMathes($this->inputs["match_id"], 1) ;

            foreach ($res AS $key => $value) {
                $data["$key"] = $value ;
            }
        }
        $data["display_user_name"] =$this->user->get_current_user_display_name() ;
        $data["user_avatar"] = $this->user->get_avatar_url() ? $this->user->get_avatar_url() :  Helper::getAvatar('default_avatar_attachment_id') ;
        $data["display_notice"] =$this->notice->show_notices_bootrtrap($this->notice) ;
        $data["search"]            = $this->inputs["search"] ?? '';   // ← جدید
        $this->render_view("rfe_display_games", $data);
    }


    /**
     * دریافت مسابقات داور با صفحه بندی
     * @param int $userId شناسه کاربر داور
     * @param int $page شماره صفحه
     * @param int $perPage تعداد آیتم در هر صفحه
     * @return array داده‌های مسابقات و صفحه بندی
     */
    private function getGamesByMathes($match_id, $page = 1, $perPage = 10)
    {
        $match_post = get_post($match_id);
        if (!$match_post) {
            return ['matches' => [], 'pagination' => []];
        }

        $match_title         = $match_post->post_title;
        $match_type          = get_post_meta($match_post->ID, "competition_type", true);
        $game_frames         = get_post_meta($match_post->ID, "framesPerGame", true);
        $knockout_table_type = get_post_meta($match_post->ID, "knockout_table_type", true);

        // صفحه فعلی
        if (isset($this->inputs["page_num"])) {
            $page = max(1, (int) $this->inputs["page_num"]);
        }

        // ============ سرچ ============
        $search = '';
        if (isset($this->inputs["search"])) {
            $search = sanitize_text_field($this->inputs["search"]);
        }

        $offset = ($page - 1) * $perPage;

        // ============ ساخت meta_query ============
        $meta_query = [
            'relation' => 'AND',
            [
                'key'     => 'match_id',
                'value'   => $match_id,
                'compare' => '=',
                'type'    => 'NUMERIC',
            ],
        ];

        // ============ اگه سرچ داشتیم، فیلتر روی player_1/player_2 ============
        $game_ids_from_search = null;

        if (!empty($search)) {
            $game_ids_from_search = $this->findGameIdsByPlayerOrTeamName($match_id, $search);

            if (empty($game_ids_from_search)) {
                // هیچ نتیجه‌ای پیدا نشد
                return [
                    'matches'    => [],
                    'pagination' => $this->paginate(0, $perPage, $page),
                    'search'     => $search,
                ];
            }

            $meta_query[] = [
                'key'     => 'player_1',  // فقط چک روی player_1 کافیه چون اگه player_2 باشه، کوئری OR می‌شه ولی اینجا ساده‌تر
                'value'   => $game_ids_from_search,
                'compare' => 'IN',
                'type'    => 'NUMERIC',
            ];
        }

        // ============ کوئری صفحه فعلی ============
        $args = [
            'post_type'      => 'mo_game',
            'posts_per_page' => $perPage,
            'offset'         => $offset,
            'meta_query'     => $meta_query,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ];

        $query = new \WP_Query($args);

        $games = [];
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $postId = get_the_ID();

                $player_1_id = get_post_meta($postId, 'player_1', true);
                $player_2_id = get_post_meta($postId, 'player_2', true);
                $referee_id  = get_post_meta($postId, 'referee', true);

                $referee_name = $referee_id
                    ? $this->user->get_user_display_name($referee_id)
                    : "مشخص نشده";

                $link_comlelete_game = Helper::route("rfe_compelete_game_data") . "&game_id=$postId";

                $games[] = [
                    'ID'                  => $postId,
                    'match_title'         => $match_title,
                    'title'               => get_the_title(),
                    'referee'             => $referee_name,
                    'player_1'            => $player_1_id,
                    'player_1_name'       => $this->user->get_player_name($knockout_table_type, $player_1_id),
                    'player_2'            => $player_2_id,
                    'player_2_name'       => $this->user->get_player_name($knockout_table_type, $player_2_id),
                    'position_1'          => get_post_meta($postId, 'position_1', true) ?: "نامشخص",
                    'position_2'          => get_post_meta($postId, 'position_2', true) ?: "نامشخص",
                    'competition_date'    => get_post_meta($postId, 'address', true) ?: "مشخص نشده",
                    'round_number'        => get_post_meta($postId, 'round_number', true),
                    'competition_type'    => $match_type,
                    'game_status'         => $this->model_game->mo_game_status_lable($postId),
                    'game_frames'         => $game_frames,
                    'knockout_table_type' => $knockout_table_type,
                    'winnerorloser'       => $this->model_game->round_winner_or_loser($postId),
                    'link_comlelete_game' => $link_comlelete_game,
                ];
            }
            wp_reset_postdata();
        }

        // ============ گرفتن کل تعداد برای صفحه‌بندی ============
        $count_args = [
            'post_type'      => 'mo_game',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'meta_query'     => $meta_query,
        ];
        $totalGamesQuery = new \WP_Query($count_args);
        $totalGames      = count($totalGamesQuery->posts);

        $pagination = $this->paginate($totalGames, $perPage, $page);

        return [
            'matches'    => $games,
            'pagination' => $pagination,
            'search'     => $search,
        ];
    }

    /**
     * پیدا کردن ID بازی‌هایی که اسم بازیکن/تیم‌شون با سرچ می‌خونه
     */
    private function findGameIdsByPlayerOrTeamName(int $match_id, string $search): array
    {
        global $wpdb;

        // ============ قدم ۱: پیدا کردن user_id ها (اگه بازیکن باشن) ============
        // کاربرانی که اسمشون با سرچ می‌خونه
        $user_ids = $wpdb->get_col($wpdb->prepare("
        SELECT ID FROM {$wpdb->users}
        WHERE display_name LIKE %s
           OR user_login LIKE %s
    ", '%' . $wpdb->esc_like($search) . '%', '%' . $wpdb->esc_like($search) . '%'));

        // ============ قدم ۲: پیدا کردن player_post_ids (mo_r_match_user) ============
        $player_post_ids = [];

        if (!empty($user_ids)) {
            $placeholders = implode(',', array_fill(0, count($user_ids), '%d'));

            $player_post_ids = $wpdb->get_col($wpdb->prepare("
            SELECT post_id FROM {$wpdb->postmeta}
            WHERE meta_key = 'user_id'
              AND meta_value IN ($placeholders)
        ", ...$user_ids));
        }

        // ============ قدم ۳: پیدا کردن team_id ها (اگه تیم باشن) ============
        $team_post_ids = $wpdb->get_col($wpdb->prepare("
        SELECT ID FROM {$wpdb->posts}
        WHERE post_type = 'mo_team'
          AND post_title LIKE %s
    ", '%' . $wpdb->esc_like($search) . '%'));

        // ============ قدم ۴: پیدا کردن team_player_ids از mo_team (اگه بازیکنان یه تیم با سرچ بخونن) ============
        // اگه اسم یه بازیکن رو بزنه، تیم‌هایی که اون بازیکن توشونه رو هم پیدا کن
        $team_ids_from_players = [];

        if (!empty($user_ids)) {
            foreach ($user_ids as $uid) {
                $team_posts = $wpdb->get_col($wpdb->prepare("
                SELECT post_id FROM {$wpdb->postmeta}
                WHERE meta_key LIKE 'team_player_%'
                  AND meta_value = %d
            ", $uid));

                if (!empty($team_posts)) {
                    $team_ids_from_players = array_merge($team_ids_from_players, $team_posts);
                }
            }
        }

        // ادغام همه‌ی team id ها
        $all_team_ids = array_values(array_unique(array_merge($team_post_ids, $team_ids_from_players)));

        // ============ قدم ۵: پیدا کردن game ها که player_1 یا player_2 شون با اینا می‌خونه ============
        $all_player_ids = array_values(array_unique(array_merge($player_post_ids, $all_team_ids)));

        if (empty($all_player_ids)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($all_player_ids), '%d'));

        // پیدا کردن بازی‌هایی که match_id این مسابقه رو دارن و player_1 یا player_2 شون با اینا می‌خونه
        $game_ids = $wpdb->get_col($wpdb->prepare("
        SELECT DISTINCT p.ID
        FROM {$wpdb->posts} p
        INNER JOIN {$wpdb->postmeta} pm_match ON pm_match.post_id = p.ID
            AND pm_match.meta_key = 'match_id'
            AND pm_match.meta_value = %d
        INNER JOIN {$wpdb->postmeta} pm_player ON pm_player.post_id = p.ID
            AND pm_player.meta_key IN ('player_1', 'player_2')
            AND pm_player.meta_value IN ($placeholders)
        WHERE p.post_type = 'mo_game'
          AND p.post_status = 'publish'
    ", $match_id, ...$all_player_ids));

        return array_map('intval', $game_ids);
    }
    /**
     * تابع صفحه بندی ساده
     */
    private function paginate($totalItems, $perPage, $currentPage)
    {
        $totalPages = (int) ceil($totalItems / $perPage);
        return [
            'totalPages' => $totalPages,
            'currentPage' => $currentPage,
            'hasPrev' => $currentPage > 1,
            'hasNext' => $currentPage < $totalPages,
            'prevPage' => max(1, $currentPage - 1),
            'nextPage' => min($totalPages, $currentPage + 1),
        ];
    }
}