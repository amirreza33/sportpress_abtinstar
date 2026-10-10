<?php

namespace App\controller;

use App\inc\PanelPaginator;
use App\model\mo_game;
use App\model\mo_match;
use App\model\round1MatchesModel;
use App\model\user;
use AsInc\form_validate;
use AsInc\Helper;

class rfe_display_games_judge extends dashboard
{

    public $title = "بازی هایی که داور باید قضاوت کند"  ;
    public $user ;
    public $model_game ;
    public $model_match ;
    public $round1_matches_model ; // اضافه کردن مدل جدول حذفی
    public function __construct()
    {



        parent::__construct() ;
        $this->user = user::get_instance() ;
        $this->model_game = new mo_game() ;
        $this->model_match = new mo_match() ;
        $this->round1_matches_model = new round1MatchesModel(); // instantiate مدل

    }



    /**
     * تابع اصلی برای بازگشت نتیجه بازی
     * ابتدا validate می‌کند، سپس فرایند بازگشت را انجام می‌دهد
     * @param int $game_id شناسه بازی
     * @return bool موفقیت یا عدم موفقیت
     */
    public function comeback_game($game_id) {
        // ابتدا validate
        if (!$this->validate_comback_game($game_id)) {

            return false;
        }

        // گرفتن متاهای لازم
        $round = get_post_meta($game_id, "round_number", true);
        $match_id = get_post_meta($game_id, "match_id", true);
        $player_1 = get_post_meta($game_id, "player_1", true);
        $player_2 = get_post_meta($game_id, "player_2", true);
        $final_winner_id = get_post_meta($game_id, "final_winner_id", true);

        // تعیین نوع بازی (تیمی یا فردی)
        $knockout_table_type = get_post_meta($match_id, "knockout_table_type", true);
        $is_team_event = ($knockout_table_type == 'teamEvent');

        // پیدا کردن بازی بعدی (راند بعدی)
        $next_round = $round + 1;
        $args = [
            'post_type' => 'mo_game',
            'meta_query' => [
                [
                    'key' => 'match_id',
                    'value' => $match_id,
                    'compare' => '=',
                ],
                [
                    'key' => 'round_number',
                    'value' => $next_round,
                    'compare' => '=',
                ],
                [
                    'relation' => 'OR',
                    [
                        'key' => 'player_1',
                        'value' => $final_winner_id,
                        'compare' => '=',
                    ],
                    [
                        'key' => 'player_2',
                        'value' => $final_winner_id,
                        'compare' => '=',
                    ],
                ],
            ],
            'posts_per_page' => 1,
        ];
        $query = new \WP_Query($args);
        $next_game = null;
        if ($query->have_posts()) {
            $query->the_post();
            $next_game = get_the_ID();
        }
        wp_reset_postdata();

        if ($next_game) {
            // بررسی متاهای player_1 و player_2 در بازی بعدی
            $next_player_1 = get_post_meta($next_game, "player_1", true);
            $next_player_2 = get_post_meta($next_game, "player_2", true);

            if (empty($next_player_1) && !empty($next_player_2)) {
                // player_1 خالی، player_2 پر: پست را حذف کن
                wp_delete_post($next_game, true);
            } elseif (!empty($next_player_1) && empty($next_player_2)) {
                // player_2 خالی، player_1 پر: پست را حذف کن
                wp_delete_post($next_game, true);
            } elseif (!empty($next_player_1) && !empty($next_player_2)) {
                // هر دو پر: متایی که برابر با final_winner_id است را حذف کن
                if ($next_player_1 == $final_winner_id) {
                    delete_post_meta($next_game, "player_1");
                } elseif ($next_player_2 == $final_winner_id) {
                    delete_post_meta($next_game, "player_2");
                }
            }
        }

        // تنظیم وضعیت بازی فعلی به pending
        update_post_meta($game_id, 'mo_game_status', 'pending');
        delete_post_meta($game_id,"final_winner_id") ;

        // حذف رکورد از جدول round1_matches
        $where = [
            'match_id' => $match_id,
            'round_number' => $next_round,
        ];
        if ($is_team_event) {
            $where['team_id'] = $final_winner_id;
        } else {
            $where['player_id'] = $final_winner_id;
        }
        $records = $this->round1_matches_model->getAll($where);
        foreach ($records as $record) {
            $this->round1_matches_model->delete($record->id);
        }

        // موفقیت
        $this->notice->set_notice("comeback_success", "نتیجه بازی با موفقیت بازگشت داده شد.", "success");

    }


    /**
     * تابع validate برای بررسی امکان بازگشت نتیجه بازی
     * @param int $game_id شناسه بازی
     * @return bool امکان بازگشت یا نه
     */
    public function validate_comback_game($game_id) {
        $round = get_post_meta($game_id, "round_number", true);
        if ($round == false || $round == '') {
            $this->notice->set_notice("round_number_not_exist", "شماره راند بازی فعلی معتبر نیست", "error");
            return false;
        }

        $match_id = get_post_meta($game_id, "match_id", true);
        $player_1 = get_post_meta($game_id, "player_1", true);
        $player_2 = get_post_meta($game_id, "player_2", true);

        // تعیین نوع بازی
        $knockout_table_type = get_post_meta($match_id, "knockout_table_type", true);
        $is_team_event = ($knockout_table_type == 'teamEvent');

        // چک کردن حضور بازیکنان در راندهای بالاتر (از round + 2 به بعد)
        $round_most_check = $round + 2;
        $players_to_check = [$player_1, $player_2];

        foreach ($players_to_check as $player) {
            if (empty($player)) continue;

            // کوئری سفارشی برای چک کردن round_number >= round_most_check
            $table_name = $this->round1_matches_model->table_name;
            $column = $is_team_event ? 'team_id' : 'player_id';
            $query = $this->round1_matches_model->wpdb->prepare(
                "SELECT COUNT(*) FROM {$table_name} WHERE match_id = %d AND round_number >= %d AND {$column} = %s",
                $match_id,
                $round_most_check,
                $player
            );
            $count = $this->round1_matches_model->wpdb->get_var($query);

            if ($count > 0) {
                $this->notice->set_notice("next_game_played", "بازی بعدی اجرا شده است و امکان بازگشت نتیجه وجود ندارد.", "error");
                return false;
            }
        }

        return true;
    }




    public function index() {


        if(isset($this->inputs["comback"])){
            $this->comeback_game($this->inputs["game_id"]) ;
        }


        $data = array() ;


        $res = $this->getGamesByMathes( 1) ;

        $res['matches'] = $this->add_print_link_to_games($res['matches']);

        foreach ($res AS $key => $value) {
            $data["$key"] = $value ;
        }

        $data["display_user_name"] =$this->user->get_current_user_display_name() ;
        $data["user_avatar"] = $this->user->get_avatar_url() ? $this->user->get_avatar_url() :  Helper::getAvatar('default_avatar_attachment_id') ;
        $data["display_notice"] =$this->notice->show_notices_bootrtrap($this->notice) ;
        $data["search"] =  $this->inputs["search"] ?? ""  ;
        $this->render_view("rfe_display_games_judge", $data);
    }


    private function add_print_link_to_games($games)
    {
        $snooker_page_id  = get_option('as_snooker_print_page_id');
        $snooker_page_url = get_permalink($snooker_page_id);

        $page_id  = get_option('as_other_games_print_page_id');
        $page_url = get_permalink($page_id);
        foreach ($games as &$game)
        {
            if ($game['competition_type'] == 'sportSnooker') {
                $link = add_query_arg('game_id', $game['ID'], $snooker_page_url);
            } else {
                $link = add_query_arg('game_id', $game['ID'], $page_url);
            }
            $game['print_link'] = $link;
        }
        unset($game);

        return $games;

    }

    /**
     * دریافت مسابقات داور با صفحه بندی
     * @param int $userId شناسه کاربر داور
     * @param int $page شماره صفحه
     * @param int $perPage تعداد آیتم در هر صفحه
     * @return array داده‌های مسابقات و صفحه بندی
     */

    private function getGamesByMathes($page = 1, $perPage = 10)
    {
        $search = isset($this->inputs["search"]) ? sanitize_text_field($this->inputs["search"]) : '';

        if (isset($this->inputs["page_num"])) {
            $page = max(1, (int) $this->inputs["page_num"]);
        }

        $offset    = ($page - 1) * $perPage;
        $refereeId = $this->user->user_id();

        // ============ ۱. همه‌ی بازی‌های این داور ============
        $referee_game_ids = $this->getRefereeGameIds($refereeId);

        if (empty($referee_game_ids)) {
            return [
                'matches'    => [],
                'pagination' => $this->paginate(0, $perPage, $page),
                'search'     => $search,
            ];
        }

        // ============ ۲. اعمال سرچ (اگه داشتیم) ============
        $final_ids = $referee_game_ids;

        if (!empty($search)) {
            $search_ids = $this->searchGamesByTerm($search, $referee_game_ids);
            $final_ids  = array_values(array_intersect($referee_game_ids, $search_ids));

            if (empty($final_ids)) {
                return [
                    'matches'    => [],
                    'pagination' => $this->paginate(0, $perPage, $page),
                    'search'     => $search,
                ];
            }
        }

        // ============ ۳. صفحه‌بندی + گرفتن پست‌ها ============
        $totalGames = count($final_ids);
        $pagedIds   = array_slice($final_ids, $offset, $perPage);

        $games = [];
        if (!empty($pagedIds)) {
            $query = new \WP_Query([
                'post_type'      => 'mo_game',
                'post__in'       => $pagedIds,
                'posts_per_page' => $perPage,
                'orderby'        => 'post__in',
            ]);

            if ($query->have_posts()) {
                while ($query->have_posts()) {
                    $query->the_post();
                    $games[] = $this->buildGameRow(get_the_ID());
                }
                wp_reset_postdata();
            }
        }

        return [
            'matches'    => $games,
            'pagination' => $this->paginate($totalGames, $perPage, $page),
            'search'     => $search,
        ];
    }

    /**
     * گرفتن ID همه‌ی بازی‌های این داور
     */
    private function getRefereeGameIds(int $refereeId): array
    {
        $query = new \WP_Query([
            'post_type'      => 'mo_game',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'post_status'    => 'publish',
            'meta_query'     => [
                [
                    'key'     => 'referee',
                    'value'   => $refereeId,
                    'compare' => '=',
                    'type'    => 'NUMERIC',
                ],
            ],
            'orderby' => 'date',
            'order'   => 'DESC',
        ]);

        return array_map('intval', $query->posts);
    }

    /**
     * جستجو روی: عنوان game + بازیکنان + عنوان match + نوع جدول + رشته
     * ولی فقط بین بازی‌های داده‌شده (برای امنیت)
     */
    private function searchGamesByTerm(string $search, array $allowed_game_ids): array
    {
        global $wpdb;

        if (empty($allowed_game_ids) || empty($search)) {
            return [];
        }

        $like        = '%' . $wpdb->esc_like($search) . '%';
        $id_placeholders = implode(',', array_fill(0, count($allowed_game_ids), '%d'));

        // ============ ۱. game هایی که عنوانشون با سرچ می‌خونه ============
        $title_match_ids = $wpdb->get_col($wpdb->prepare("
        SELECT ID FROM {$wpdb->posts}
        WHERE post_type = 'mo_game'
          AND post_status = 'publish'
          AND ID IN ($id_placeholders)
          AND post_title LIKE %s
    ", ...array_merge($allowed_game_ids, [$like])));

        // ============ ۲. match_ids که عنوان/نوع/رشته‌شون با سرچ می‌خونه ============
        $types_knockout = [
            'تک حذفی'         => 'Knockout',
            'دو حذفی'         => 'doubleElimination',
            'دو حذفی گروهی'   => 'doubleEliminationGroup',
            'گروهی'           => 'roundRobin',
            'لیگ'             => 'league',
            'لیگ تیم‌ها'       => 'leagueTeam',
            'تیمی'            => 'teamEvent',
            'دو حذفی گروهی'   => 'groupDouble',
        ];

        // چک کن اسم فارسی یا کلید انگلیسی مچ می‌شه
        $matched_types = [];
        foreach ($types_knockout as $fa => $en) {
            if (stripos($fa, $search) !== false || stripos($en, $search) !== false) {
                $matched_types[] = $en;
            }
        }

        $valid_types = \App\model\mo_match::$valid_types; // ['sportSnooker' => 'اسنوکر', ...]
        $matched_sports = [];
        foreach ($valid_types as $key => $fa) {
            if (stripos($fa, $search) !== false || stripos($key, $search) !== false) {
                $matched_sports[] = $key;
            }
        }

        // گرفتن match_id ها با شرایط مختلف
        $match_id_conditions = [
            // عنوان match
            $wpdb->prepare("post_title LIKE %s", $like),
        ];

        if (!empty($matched_types)) {
            $type_placeholders = implode(',', array_fill(0, count($matched_types), '%s'));
            $match_id_conditions[] = $wpdb->prepare("ID IN (
            SELECT post_id FROM {$wpdb->postmeta}
            WHERE meta_key = 'knockout_table_type' AND meta_value IN ($type_placeholders)
        )", ...$matched_types);
        }

        if (!empty($matched_sports)) {
            $sport_placeholders = implode(',', array_fill(0, count($matched_sports), '%s'));
            $match_id_conditions[] = $wpdb->prepare("ID IN (
            SELECT post_id FROM {$wpdb->postmeta}
            WHERE meta_key = 'competition_type' AND meta_value IN ($sport_placeholders)
        )", ...$matched_sports);
        }

        $match_ids = $wpdb->get_col("
        SELECT ID FROM {$wpdb->posts}
        WHERE post_type = 'mo_match'
          AND post_status = 'publish'
          AND (" . implode(' OR ', $match_id_conditions) . ")
    ");

        // ============ ۳. بازی‌های مربوط به اون match_ids ============
        $game_ids_by_match = [];
        if (!empty($match_ids)) {
            $match_placeholders = implode(',', array_fill(0, count($match_ids), '%d'));
            $game_ids_by_match = $wpdb->get_col($wpdb->prepare("
            SELECT DISTINCT post_id FROM {$wpdb->postmeta}
            WHERE meta_key = 'match_id' AND meta_value IN ($match_placeholders)
        ", ...$match_ids));
        }

        // ============ ۴. بازیکنان/تیم‌هایی که اسمشون با سرچ می‌خونه ============
        // ۴a: کاربران
        $user_ids = $wpdb->get_col($wpdb->prepare("
        SELECT ID FROM {$wpdb->users}
        WHERE display_name LIKE %s OR user_login LIKE %s
    ", $like, $like));

        // ۴b: player_post_ids از mo_r_match_user
        $player_post_ids = [];
        if (!empty($user_ids)) {
            $user_placeholders = implode(',', array_fill(0, count($user_ids), '%d'));
            $player_post_ids = $wpdb->get_col($wpdb->prepare("
            SELECT post_id FROM {$wpdb->postmeta}
            WHERE meta_key = 'user_id' AND meta_value IN ($user_placeholders)
        ", ...$user_ids));
        }

        // ۴c: تیم‌ها
        $team_ids = $wpdb->get_col($wpdb->prepare("
        SELECT ID FROM {$wpdb->posts}
        WHERE post_type = 'mo_team' AND post_status = 'publish' AND post_title LIKE %s
    ", $like));

        // ۴d: بازی‌هایی که player_1 یا player_2 شون اینا هستن
        $all_player_ids = array_merge(
            array_map('intval', $player_post_ids),
            array_map('intval', $team_ids)
        );
        $all_player_ids = array_values(array_unique(array_filter($all_player_ids)));

        $game_ids_by_player = [];
        if (!empty($all_player_ids)) {
            $player_placeholders = implode(',', array_fill(0, count($all_player_ids), '%d'));
            $game_ids_by_player = $wpdb->get_col($wpdb->prepare("
            SELECT DISTINCT post_id FROM {$wpdb->postmeta}
            WHERE meta_key IN ('player_1', 'player_2')
              AND meta_value IN ($player_placeholders)
        ", ...$all_player_ids));
        }

        // ============ ۵. ترکیب همه‌ی نتایج ============
        $all_ids = array_merge(
            array_map('intval', $title_match_ids),
            array_map('intval', $game_ids_by_match),
            array_map('intval', $game_ids_by_player)
        );

        // فقط بازی‌های مجاز (امنیت)
        $all_ids = array_values(array_intersect(
            array_values(array_unique(array_filter($all_ids))),
            $allowed_game_ids
        ));

        return $all_ids;
    }

    /**
     * ساخت آرایه‌ی اطلاعات یه ردیف بازی (برای ویو)
     */
    private function buildGameRow(int $postId): array
    {
        $match_id            = get_post_meta($postId, 'match_id', true);
        $match_post          = get_post($match_id);
        $match_title         = $match_post ? $match_post->post_title : '';
        $competition_type    = $match_post ? get_post_meta($match_post->ID, "competition_type", true) : '';
        $game_frames         = $match_post ? get_post_meta($match_post->ID, "framesPerGame", true) : '';
        $knockout_table_type = $match_post ? get_post_meta($match_post->ID, "knockout_table_type", true) : '';

        $player_1_id = get_post_meta($postId, 'player_1', true);
        $player_2_id = get_post_meta($postId, 'player_2', true);
        $referee_id  = get_post_meta($postId, 'referee', true);
        $game_status = get_post_meta($postId, 'mo_game_status', true);

        $referee_name = $referee_id ? $this->user->get_user_display_name($referee_id) : "مشخص نشده";

        $form_validate = new \AsInc\form_validate();
        $link_judge_game = "";
        $link_lable      = "";

        if (!$form_validate->is_empty($player_1_id) && !$form_validate->is_empty($player_2_id) && $game_status != "mo_end") {
            $link_judge_game = \AsInc\Helper::route("rfe_display_frames") . "&game_id=$postId";
            $link_lable      = "سوت آغاز بازی";
        } else {
            $link_lable = "در انتظار تکمیل جایگاه جدول حذفی";
        }

        if ($game_status == "mo_end") {
            $link_lable = "بازی تمام شده";
        }

        return [
            'ID'                  => $postId,
            'match_title'         => $match_title,
            'title'               => get_the_title($postId),
            'referee'             => $referee_name,
            'player_1'            => $player_1_id,
            'player_1_name'       => $this->user->get_player_name($knockout_table_type, $player_1_id),
            'player_2'            => $player_2_id,
            'player_2_name'       => $this->user->get_player_name($knockout_table_type, $player_2_id),
            'position_1'          => get_post_meta($postId, 'position_1', true) ?: "نامشخص",
            'position_2'          => get_post_meta($postId, 'position_2', true) ?: "نامشخص",
            'competition_date'    => get_post_meta($postId, 'address', true) ?: "مشخص نشده",
            'round_number'        => get_post_meta($postId, 'round_number', true),
            'leg'                 => get_post_meta($postId, 'leg', true) ?: '',
            'competition_type'    => $competition_type,
            'game_status_label'   => $this->model_game->mo_game_status_lable($postId),
            'game_status'         => $game_status,
            'game_frames'         => $game_frames,
            'knockout_table_type' => $knockout_table_type,
            'winnerorloser'       => $this->model_game->round_winner_or_loser($postId),
            'link_judge_game'     => $link_judge_game,
            'link_lable'          => $link_lable,
        ];
    }


    private function getMatchUserIdsByPlayerName($name) {
        $userIds = get_users([
            'search' => '*' . esc_sql($name) . '*',
            'search_columns' => ['display_name'],
            'fields' => 'ID',
        ]);
        if (empty($userIds)) {
            return [];
        }
        $query = new \WP_Query([
            'post_type' => 'mo_r_match_user',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'meta_query' => [
                [
                    'key' => 'user_id',
                    'value' => $userIds,
                    'compare' => 'IN',
                    'type' => 'NUMERIC',
                ],
            ],
        ]);
        return $query->posts;
    }



    /**
     * تابع برای گرفتن IDهای بازیکنان بر اساس نام (فرض بر اینکه بازیکنان کاربران هستند)
     * @param string $name نام برای سرچ
     * @return array آرایه‌ای از IDها
     */
    private function getPlayerIdsByName($name) {
        $users = get_users([
            'search' => '*' . esc_sql($name) . '*',
            'search_columns' => ['display_name'],
            'fields' => 'ID',
        ]);
        return $users;
    }

    private function getMatchIdByName($name) {
        $query = new \WP_Query([
            'post_type' => 'mo_match',
            'posts_per_page' => -1,
            'fields' => 'ids',
            's' => $name, // سرچ در عنوان پست
        ]);
        return $query->posts;
    }

    /**
     * تابع صفحه بندی ساده
     */

    /**
     * تابع صفحه بندی ساده
     */
    private function paginate($totalItems, $perPage, $currentPage)
    {
        $paginator = new \App\inc\PanelPaginator();
        return $paginator->paginationInfo($totalItems, $perPage, $currentPage);
    }
}