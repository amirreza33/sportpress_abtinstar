<?php
namespace App\controller;

use App\model\mo_match;
use App\model\user;
use AsInc\Helper;

class playerHome extends dashboard
{
    public $title = "خانه بازیکن";
    public $user;
    public $matchModel;

    public function __construct()
    {
        parent::__construct();
        $this->user = user::get_instance();
        $this->matchModel = new mo_match();
    }

    protected function getSearchParams()
    {
        return [
            'sportField' => isset($_GET['sport_fields']) ? sanitize_text_field($_GET['sport_fields']) : '',
            'matchStatus' => isset($_GET['match_status']) ? sanitize_text_field($_GET['match_status']) : '',
            'paged' => isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1,
        ];
    }

    protected function buildMetaQuery($sportField, $matchStatus)
    {
        $metaQuery = [
            'relation' => 'AND',
            [
                'key' => 'mo_match_status',
                'value' => 'accept',
                'compare' => '=',
            ],
        ];

        if (!empty($sportField)) {
            $metaQuery[] = [
                'key' => 'competition_type',
                'value' => $sportField,
                'compare' => '=',
            ];
        }

        // اگر نیاز به فیلتر وضعیت مسابقه بود، اینجا اضافه کنید

        return $metaQuery;
    }

    protected function getMatches(array $searchParams, $perPage = 5)
    {
        $metaQuery = $this->buildMetaQuery($searchParams['sportField'], $searchParams['matchStatus']);

        $args = [
            'post_type' => 'mo_match',
            'post_status' => 'publish',
            'posts_per_page' => $perPage,
            'paged' => $searchParams['paged'],
            'meta_query' => $metaQuery,
            'orderby' => 'meta_value',
            'meta_key' => 'competition_date',
            'order' => 'ASC',
        ];

        $query = new \WP_Query($args);

        $matches = [];
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $postId = get_the_ID();

                $matches[] = [
                    'title' => get_the_title(),
                    'ID' => get_the_ID(),
                    'competition_date' => get_post_meta($postId, 'competition_date', true),
                    'competition_cost' => get_post_meta($postId, 'competition_cost', true),
                    'competition_type' => get_post_meta($postId, 'competition_type', true),
                ];
            }
            wp_reset_postdata();
        }

        return [$matches, $query->max_num_pages];
    }

    /**
     * ساخت داده‌های صفحه‌بندی برای ویو
     * @param int $paged صفحه فعلی
     * @param int $totalPages تعداد کل صفحات
     * @param array $filters آرایه فیلترها برای حفظ در لینک‌ها
     * @return array
     */
    protected function buildPaginationData($paged, $totalPages, $filters)
    {
        $queryParams = [];
        if (!empty($filters['sportField'])) {
            $queryParams['sport_fields'] = $filters['sportField'];
        }
        if (!empty($filters['matchStatus'])) {
            $queryParams['match_status'] = $filters['matchStatus'];
        }

        $pages = [];
        for ($i = 1; $i <= $totalPages; $i++) {
            $queryParams['mehr_panel_param'] = "playerHome";
            $queryParams['page_num'] = $i;


            $pages[] = [
                'number' => $i,
                'url' => '?' . http_build_query($queryParams),
                'isCurrent' => ($i == $paged),
            ];
        }

        $prevPage = $paged > 1 ? $paged - 1 : null;
        $nextPage = $paged < $totalPages ? $paged + 1 : null;

        $prevUrl = $prevPage ? '?' . http_build_query(array_merge($queryParams, ['page_num' => $prevPage])) : null;
        $nextUrl = $nextPage ? '?' . http_build_query(array_merge($queryParams, ['page_num' => $nextPage])) : null;

        return [
            'pages' => $pages,
            'prevUrl' => $prevUrl,
            'nextUrl' => $nextUrl,
            'hasPrev' => $prevPage !== null,
            'hasNext' => $nextPage !== null,
        ];
    }

    public function index()
    {
        $searchParams = $this->getSearchParams();
        list($matches, $totalPages) = $this->getMatches($searchParams);

        $pagination = $this->buildPaginationData($searchParams['paged'], $totalPages, $searchParams);

        $this->render_view("player_home", [
            "display_user_name" => $this->user->get_current_user_display_name(),
            "user_avatar" => $this->user->get_avatar_url() ? $this->user->get_avatar_url() : Helper::getAvatar('default_avatar_attachment_id'),
            "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),
            "matches" => $matches,
            "pagination" => $pagination,
            "sportField" => $searchParams['sportField'],
            "matchStatus" => $searchParams['matchStatus'],
        ]);
    }
}
