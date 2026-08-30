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

    private function getGamesByMathes( $page = 1, $perPage = 10)
    {

        $search = "";
        if (isset($this->inputs["search"])) {
            $search = $this->inputs["search"];
        }

        if(isset($this->inputs["page_num"])){
            $page = $this->inputs["page_num"] ;
        }
        $offset = ($page - 1) * $perPage;

        $refereeId = $this->user->user_id();

        // آرایه انواع competition_type
        $types = [
            'Knockout' => 'تک حذفی',
            'doubleElimination' => 'دو حذفی',
            'doubleEliminationGroup' => 'دو حذفی گروهی',
            'roundRobin' => 'گروهی',
            'teamEvent' => 'تیمی',
            'groupDouble' => 'دو حذفی گروهی',
        ];

        $competition_type = mo_match::$valid_types;
        // گرفتن لیست IDهای پست‌ها که شرایط را دارند
        $postIds = [];
        if (!empty($search)) {
            // کوئری برای پست‌هایی که عنوان game مطابقت دارد
            $titleGameQuery = new \WP_Query([
                'post_type' => 'mo_game',
                'posts_per_page' => -1,
                'fields' => 'ids',
                's' => $search,
                'meta_query' => [
                    [
                        'key' => 'referee',
                        'value' => $refereeId,
                        'compare' => '=',
                        'type' => 'NUMERIC',
                    ],
                ],
            ]);
            $postIds = array_merge($postIds, $titleGameQuery->posts);

            // کوئری برای پست‌هایی که player_1 یا player_2 در لیست IDها است (ID پست‌های mo_r_match_user)
            $matchUserIds = $this->getMatchUserIdsByPlayerName($search);
            if (!empty($matchUserIds)) {
                $playerQuery = new \WP_Query([
                    'post_type' => 'mo_game',
                    'posts_per_page' => -1,
                    'fields' => 'ids',
                    'meta_query' => [
                        [
                            'key' => 'referee',
                            'value' => $refereeId,
                            'compare' => '=',
                            'type' => 'NUMERIC',
                        ],
                        [
                            'relation' => 'OR',
                            [
                                'key' => 'player_1',
                                'value' => $matchUserIds,
                                'compare' => 'IN',
                                'type' => 'NUMERIC',
                            ],
                            [
                                'key' => 'player_2',
                                'value' => $matchUserIds,
                                'compare' => 'IN',
                                'type' => 'NUMERIC',
                            ],
                        ],
                    ],
                ]);
                $postIds = array_merge($postIds, $playerQuery->posts);
            }

            // کوئری برای پست‌هایی که عنوان match مطابقت دارد
            $matchIds = $this->getMatchIdByName($search);
            if (!empty($matchIds)) {
                $matchTitleQuery = new \WP_Query([
                    'post_type' => 'mo_game',
                    'posts_per_page' => -1,
                    'fields' => 'ids',
                    'meta_query' => [
                        [
                            'key' => 'referee',
                            'value' => $refereeId,
                            'compare' => '=',
                            'type' => 'NUMERIC',
                        ],
                        [
                            'key' => 'match_id',
                            'value' => $matchIds,
                            'compare' => 'IN',
                            'type' => 'NUMERIC',
                        ],
                    ],
                ]);
                $postIds = array_merge($postIds, $matchTitleQuery->posts);
            }

            // کوئری برای پست‌هایی که competition_type مطابقت دارد
            $competitionTypeKey = array_search($search, $types);
            if ($competitionTypeKey !== false) {
                // گرفتن match_id هایی که competition_type برابر کلید است
                $matchCompQuery = new \WP_Query([
                    'post_type' => 'mo_match',
                    'posts_per_page' => -1,
                    'fields' => 'ids',
                    'meta_query' => [
                        [
                            'key' => 'knockout_table_type',
                            'value' => $competitionTypeKey,
                            'compare' => '=',
                        ],
                    ],
                ]);
                $matchCompIds = $matchCompQuery->posts;
                if (!empty($matchCompIds)) {
                    $compQuery = new \WP_Query([
                        'post_type' => 'mo_game',
                        'posts_per_page' => -1,
                        'fields' => 'ids',
                        'meta_query' => [
                            [
                                'key' => 'referee',
                                'value' => $refereeId,
                                'compare' => '=',
                                'type' => 'NUMERIC',
                            ],
                            [
                                'key' => 'match_id',
                                'value' => $matchCompIds,
                                'compare' => 'IN',
                                'type' => 'NUMERIC',
                            ],
                        ],
                    ]);
                    $postIds = array_merge($postIds, $compQuery->posts);
                }
            }

            $competitionTypeKey2 = array_search($search, $competition_type);
            if ($competitionTypeKey2 !== false) {
                // گرفتن match_id هایی که competition_type برابر کلید است
                $matchCompQuery2 = new \WP_Query([
                    'post_type' => 'mo_match',
                    'posts_per_page' => -1,
                    'fields' => 'ids',
                    'meta_query' => [
                        [
                            'key' => 'competition_type',
                            'value' => $competitionTypeKey2,
                            'compare' => '=',
                        ],
                    ],
                ]);
                $matchCompIds2 = $matchCompQuery2->posts;
                if (!empty($matchCompIds2)) {
                    $compQuery2 = new \WP_Query([
                        'post_type' => 'mo_game',
                        'posts_per_page' => -1,
                        'fields' => 'ids',
                        'meta_query' => [
                            [
                                'key' => 'referee',
                                'value' => $refereeId,
                                'compare' => '=',
                                'type' => 'NUMERIC',
                            ],
                            [
                                'key' => 'match_id',
                                'value' => $matchCompIds2,
                                'compare' => 'IN',
                                'type' => 'NUMERIC',
                            ],
                        ],
                    ]);
                    $postIds = array_merge($postIds, $compQuery2->posts);
                }
            }

            // unique کردن IDها
            $postIds = array_unique($postIds);
        } else {
            // اگر سرچ خالی است، همه پست‌های referee
            $allQuery = new \WP_Query([
                'post_type' => 'mo_game',
                'posts_per_page' => -1,
                'fields' => 'ids',
                'meta_query' => [
                    [
                        'key' => 'referee',
                        'value' => $refereeId,
                        'compare' => '=',
                        'type' => 'NUMERIC',
                    ],
                ],
                'orderby' => 'date',
                'order' => 'DESC',
            ]);
            $postIds = $allQuery->posts;
        }

        // تعداد کل پست‌ها
        $totalGames = count($postIds);

        // اعمال صفحه‌بندی: گرفتن IDهای صفحه فعلی
        $pagedPostIds = array_slice($postIds, $offset, $perPage);

        // گرفتن پست‌ها بر اساس IDها
        if (!empty($pagedPostIds)) {
            $args = [
                'post_type' => 'mo_game',
                'post__in' => $pagedPostIds,
                'posts_per_page' => $perPage,
                'orderby' => 'post__in', // حفظ ترتیب
            ];
            $query = new \WP_Query($args);
        } else {
            $query = new \WP_Query(['post_type' => 'mo_game', 'posts_per_page' => 0]); // خالی
        }

        $games = [];
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $postId = get_the_ID();
                $match_afther_start = $this->model_match->is_match_after_start($postId) ;

                $match_post = get_post(  get_post_meta($postId,"match_id",true)  );

                $match_title = $match_post->post_title ?? '';
                //add
                $match_type = '';
                $game_frames = '';
                $knockout_table_type = '';
                $game_status = '';
                if(isset($match_post->ID) and !is_null($match_post->ID))
                {
                    $match_type = get_post_meta($match_post->ID,"competition_type",true) ;
                    $game_frames = get_post_meta($match_post->ID,"framesPerGame",true) ;
                    $game_status = get_post_meta($match_post->ID,"mo_game_status",true) ;
                    $knockout_table_type = get_post_meta($match_post->ID,"knockout_table_type",true) ;
                }

                //  $match_type = get_post_meta($match_post->ID,"competition_type",true) ;
                //     $game_frames = get_post_meta($match_post->ID,"framesPerGame",true) ;
                //     $game_status = get_post_meta($match_post->ID,"mo_game_status",true) ;
                //     $knockout_table_type = get_post_meta($match_post->ID,"knockout_table_type",true) ;


                $player_1_id = get_post_meta($postId, 'player_1', true) ;
                $player_2_id = get_post_meta($postId, 'player_2', true) ;
                $referee_id = get_post_meta($postId, 'referee', true) ;
                if($referee_id){
                    $referee_name =  $this->user->get_user_display_name($referee_id) ;
                }else{
                    $referee_name = "مشخص نشده" ;
                }

                $form_validate = new form_validate() ;
                $link_comlelete_game = "" ;
                $link_lable = "" ;
                if( !$form_validate->is_empty($player_1_id) AND !$form_validate->is_empty($player_2_id) AND $game_status != "mo_end"){
                    $link_comlelete_game = Helper::route("rfe_display_frames")."&game_id=$postId" ;
                    $link_lable = "سوت آغاز بازی" ;
                }else{
                    $link_lable = "در انتظار تکمیل جایگاه جدول حذفی" ;

                }


                if($game_status == "mo_end"){
                    $link_lable = "بازی تمام شده" ;
                }





                $games[] = [
                    'ID' => $postId,
                    'match_title' => $match_title ,
                    'title' => get_the_title(),
                    'referee' =>$referee_name,
                    'player_1' => $player_1_id,
                    'player_1_name' => $this->user->get_player_name($knockout_table_type,$player_1_id),
                    'player_2' => $player_2_id,
                    'player_2_name' => $this->user->get_player_name($knockout_table_type,$player_2_id),
                    'position_1' => get_post_meta($postId, 'position_1', true) ? get_post_meta($postId, 'position_1', true)  : "نامشخص",
                    'position_2' => get_post_meta($postId, 'position_2', true) ? get_post_meta($postId, 'position_2', true) : "نامشخص",
                    'competition_date' => get_post_meta($postId, 'address', true) ?get_post_meta($postId, 'address', true) : "مشخص نشده" ,
                    'round_number' => get_post_meta($postId, 'round_number', true),
                    'competition_type' =>$match_type,
                    'game_status_label' =>$this->model_game->mo_game_status_lable($postId),
                    'game_status' =>get_post_meta($postId, 'mo_game_status', true),
                    'game_frames' =>$game_frames,
                    'knockout_table_type' =>$knockout_table_type,
                    'winnerorloser' => $this->model_game->round_winner_or_loser($postId), //if false winner
                    'link_judge_game' => $link_comlelete_game, //if false winner
                    'link_lable' => $link_lable, //if false winner


                ];
            }
            wp_reset_postdata();
        }

        $pagination = $this->paginate($totalGames, $perPage, $page);

        return [
            'matches' => $games,
            'pagination' => $pagination,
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
        $paginator = new PanelPaginator();
        return $paginator->paginationInfo($totalItems, $perPage, $currentPage);
    }
}