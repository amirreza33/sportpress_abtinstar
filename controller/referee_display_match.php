<?php
namespace App\controller;

use App\model\mo_match;
use App\model\user;
use AsInc\Helper;
use WP_Query;

class referee_display_match extends dashboard
{


    public $model_mo_match ;
    public function __construct()
    {
        parent::__construct() ;
        $this->user = user::get_instance();
        $this->model_mo_match = new mo_match() ;
    }

    /**
     * متد اصلی برای نمایش صفحه مسابقات داور
     * @param int $page شماره صفحه برای صفحه بندی
     */
    public function index($page = 1)
    {


        // دریافت داده‌ها
        $data = $this->getMatchesByReferee($this->user->user_id(), $page);

        // رندر ویو با داده‌ها
        $this->render_view('referee_display_match',  array(
            "display_user_name" => $this->user->get_current_user_display_name(),
            "user_avatar" => $this->user->get_avatar_url() ? $this->user->get_avatar_url() : Helper::getAvatar('default_avatar_attachment_id'),

            "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),
            "matches" => $data["matches"],
            "pagination" => $data["pagination"],
            "search" => (isset($this->inputs["search"]) ) ? $this->inputs["search"] : ""


        ));
    }

    /**
     * دریافت مسابقات داور با صفحه بندی
     * @param int $userId شناسه کاربر داور
     * @param int $page شماره صفحه
     * @param int $perPage تعداد آیتم در هر صفحه
     * @return array داده‌های مسابقات و صفحه بندی
     */
    private function getMatchesByReferee($userId, $page = 1, $perPage = 5)
    {
        $search="" ;
        if(isset($this->inputs["search"])){
            $search = $this->inputs["search"] ;
        }

        if(isset($this->inputs["page_num"])){
            $page = $this->inputs["page_num"] ;
        }
        $offset = ($page - 1) * $perPage;

        // کوئری گرفتن مسابقات
        $args = [
            'post_type' => 'mo_match',
            'posts_per_page' => $perPage,
            'offset' => $offset,
            'meta_query' => [
                [
                    'key' => 'head_referee_id',
                    'value' => $userId,
                    'compare' => '=',
                    'type' => 'NUMERIC',
                ],
            ],
            'orderby' => 'date',
            'order' => 'DESC',
        ];

        if (!empty($search)) {
            $args['s'] = $search;
        }

        $query = new WP_Query($args);

        $matches = [];
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $postId = get_the_ID();
                $match_afther_start = $this->model_mo_match->is_match_after_start($postId) ;
                $match_ended = $this->model_mo_match->is_match_ended($postId) ;
                $matches[] = [
                    'ID' => $postId,
                    'title' => get_the_title(),
                    'competition_date' => get_post_meta($postId, 'competition_date', true),
                    'competition_type' => get_post_meta($postId, 'competition_type', true),
                    'mo_match_status' => get_post_meta($postId, 'mo_match_status', true),
                    'match_after_start' => $match_afther_start,
                    'is_match_ended' => $match_ended,
                    "rfe_display_game" =>Helper::route("rfe_display_games")."&match_id=$postId",
                ];
            }
            wp_reset_postdata();
        }

        // گرفتن کل تعداد مسابقات برای صفحه بندی
        $totalMatchesQuery = new WP_Query([
            'post_type' => 'mo_match',
            'posts_per_page' => -1,
            'fields' => 'ids',
            'meta_query' => [
                [
                    'key' => 'head_referee_id',
                    'value' => $userId,
                    'compare' => '=',
                    'type' => 'NUMERIC',
                ],
            ],
        ]);
        if (!empty($search)) {
            $totalMatchesArgs['s'] = $search;
        }
        $totalMatches = count($totalMatchesQuery->posts);

        $pagination = $this->paginate($totalMatches, $perPage, $page);

        return [
            'matches' => $matches,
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
