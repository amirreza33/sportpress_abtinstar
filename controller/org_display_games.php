<?php

namespace App\controller;

use App\model\mo_game;
use App\model\mo_match;
use App\model\user;
use AsInc\Helper;

class org_display_games extends dashboard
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

        $data = [
            'matches' => [],
            'pagination' => [
                'totalPages' => 0,
                'currentPage' => 1,
                'hasPrev' => false,
                'hasNext' => false,
                'prevPage' => 1,
                'nextPage' => 1,
            ],
        ] ;
        if($this->model_match->validation_start_match($this->notice,$this->user)){
            $res = $this->getGamesByMathes($this->inputs["match_id"], 1) ;
            foreach ($res AS $key => $value) {
                $data["$key"] = $value ;
            }
        }
        $data["display_user_name"] =$this->user->get_current_user_display_name() ;
        $data["user_avatar"] = $this->user->get_avatar_url() ? $this->user->get_avatar_url() :  Helper::getAvatar('default_avatar_attachment_id') ;
        $data["display_notice"] =$this->notice->show_notices_bootrtrap($this->notice) ;
        $data["match_id"]  = $this->inputs["match_id"];

        $this->render_view("org_display_games", $data);
    }


    /**
     * دریافت مسابقات داور با صفحه بندی
     * @param int $userId شناسه کاربر داور
     * @param int $page شماره صفحه
     * @param int $perPage تعداد آیتم در هر صفحه
     * @return array داده‌های مسابقات و صفحه بندی
     */
    private function getGamesByMathes($match_id, $page = 1, $perPage = 5)
    {
        $match_post = get_post($match_id);
        $match_title = $match_post->post_title ;
        $match_type = get_post_meta($match_post->ID,"competition_type",true) ;
        $game_frames = get_post_meta($match_post->ID,"framesPerGame",true) ;
        $knockout_table_type = get_post_meta($match_post->ID,"knockout_table_type",true) ;
        if(isset($this->inputs["page_num"])){
            $page = $this->inputs["page_num"] ;
        }
        $offset = ($page - 1) * $perPage;

        // کوئری گرفتن مسابقات
        $args = [
            'post_type' => 'mo_game',
            'posts_per_page' => $perPage,
            'offset' => $offset,
            'meta_query' => [
                [
                    'key' => 'match_id',
                    'value' => $match_id,
                    'compare' => '=',
                    'type' => 'NUMERIC',
                ],
            ],
            'orderby' => 'date',
            'order' => 'DESC',
        ];

        $query = new \WP_Query($args);

        // صفحه‌ای که بعد از آخرین صفحه درخواست شود، بازی ندارد؛
        // آرایه باید از ابتدا مقداردهی شده باشد تا در حلقه‌ی زیر هشدار ایجاد نشود.
        $games = [];
        $matches = [];
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $postId = get_the_ID();
                $match_afther_start = $this->model_match->is_match_after_start($postId) ;

                $player_1_id = get_post_meta($postId, 'player_1', true) ;
                $player_2_id = get_post_meta($postId, 'player_2', true) ;
                $referee_id = get_post_meta($postId, 'referee', true) ;
                if($referee_id){
                    $referee_name =  $this->user->get_user_display_name($referee_id) ;
                }else{
                    $referee_name = "مشخص نشده" ;
                }
                $link_comlelete_game = "" ;

                $link_comlelete_game = Helper::route("org_compelete_game_data")."&game_id=$postId" ;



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
                    'game_status' =>$this->model_game->mo_game_status_lable($postId),
                    'game_frames' =>$game_frames,
                    'knockout_table_type' =>$knockout_table_type,
                    'winnerorloser' => $this->model_game->round_winner_or_loser($postId), //if false winner
                    'link_comlelete_game' => $link_comlelete_game, //if false winner


                ];
            }
            wp_reset_postdata();
        }

        // گرفتن کل تعداد مسابقات برای صفحه بندی
        $totalGamesQuery = new \WP_Query([
            'post_type' => 'mo_game',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'meta_query' => [
                [
                    'key' => 'match_id',
                    'value' => $match_id,
                    'compare' => '=',
                    'type' => 'NUMERIC',
                ],
            ],
        ]);
        $totalGames = count($totalGamesQuery->posts);

        $pagination = $this->paginate($totalGames, $perPage, $page);

        return [
            'matches' => $games,
            'pagination' => $pagination,
        ];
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
