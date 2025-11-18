<?php

namespace App\controller;

use App\model\mo_automatic_match_time;
use App\model\user;
use AsInc\Helper;

class automatic_match_time extends dashboard
{

    public $title = "ثبت اتوماتیک زمان مسابقات";
    public $matchTimeModel;
    public $user;

    public function __construct()
    {
        Parent::__construct();
        $this->user = user::get_instance();
        $this->matchTimeModel = new mo_automatic_match_time();

    }
    public function index()
    {
        $page = isset($_GET['page_num']) ? max(1, intval($_GET['page_num'])) : 1;

        $userMatchesData = $this->getUserMatches($page, 5);
        $this->render_view('automatic_match_time',[
            "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),
            "title"          => $this->title,
            "matches"        => $userMatchesData['matches'],
        ]);
    }

    public function getUserMatches($page = 1, $perPage = 5)
    {
        $userId = get_current_user_id();
        if (!$userId) {
            return ['matches' => [], 'pagination' => []];
        }

        $offset = ($page - 1) * $perPage;

        // گرفتن کل تعداد مسابقات کاربر
        $totalMatches = (int) wp_count_posts('mo_match')->publish;

        // گرفتن مسابقات کاربر با WP_Query
        $args = [
            'post_type'      => 'mo_match',
            'author'         => $userId,
            'posts_per_page' => $perPage,
            'offset'         => $offset,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ];

        $query = new \WP_Query($args);
        $matches = [];

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $postId = get_the_ID();

                $status = get_post_meta($postId, 'mo_match_status', true);
               if($status == 'create_loser_table' || $status == 'table_created')
               {
                   $matches[] = [
                       'title' => get_the_title(),
                       'ID' => get_the_ID(),
                       'competition_date' => get_post_meta($postId, 'competition_date', true),
                       'competition_type' => get_post_meta($postId, 'competition_type', true),
                       'mo_match_status' => $status,
                       'organizer_display_match_player_registered_link' => Helper::route("org_dis_player")."&match_id=$postId",
                       'organizer_display_games' => Helper::route("org_display_games")."&match_id=$postId",
                   ];
               }
            }
            wp_reset_postdata();
        }

        // صفحه بندی
        $pagination = $this->paginate($totalMatches, $perPage, $page);

        return ['matches' => $matches, 'pagination' => $pagination];
    }

    public function paginate($totalItems, $perPage, $currentPage)
    {
        $totalPages = (int) ceil($totalItems / $perPage);
        $currentPage = max(1, min($currentPage, $totalPages));

        return [
            'totalPages' => $totalPages,
            'currentPage' => $currentPage,
            'hasPrev' => $currentPage > 1,
            'hasNext' => $currentPage < $totalPages,
            'prevPage' => $currentPage > 1 ? $currentPage - 1 : null,
            'nextPage' => $currentPage < $totalPages ? $currentPage + 1 : null,
        ];
    }

}