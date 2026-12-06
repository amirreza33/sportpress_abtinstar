<?php

namespace App\inc\Repository;

use App\model\mo_match;

class MatchRepository
{
    private string $postType;
    private string $statusKey;

    public $match_model ;

    public function __construct(
        string $postType = 'mo_match',
        string $statusKey = 'mo_match_status'
    ) {
        $this->postType = $postType;
        $this->statusKey = $statusKey;
        $this->match_model = new mo_match() ;
    }

    /**
     * دریافت پست‌های پایان‌یافته به همراه پیجینیشن
     *
     * @return array{
     *     data: array<object>,
     *     pagination: array{current_page:int, total_pages:int, per_page:int}
     * }
     */
    public function getFinishedMatches(
        array $filter = [],
        int $page = 1,
        int $perPage = 10,
        string $imageSize = 'full'
    ): array {

        $args = [
            'post_type'      => $this->postType,
            // مرتب‌سازی و صفحه‌بندی بعد از اعمال همه‌ی فیلترها انجام می‌شود
            // تا تک‌حذفی‌ها در ابتدای کل مجموعه قرار بگیرند، نه فقط صفحه اول.
            'posts_per_page' => -1,
            'paged'          => 1,
            'post_status'    => 'publish',
            'fields'         => 'ids',
            'meta_query'     => [
                [
                    'key'   => $this->statusKey,
                    'value' => $this->match_model->get_active_matches_status_array(),
                    'compare' => 'IN',
                ]
            ]
        ];
        // اگر category در فیلتر بود، آن را با competition_type مقایسه کن .اگر هم مقدارش all بود ک فیلتر لازم نداره.
        if (isset($filter['category']) && !empty($filter['category']) && $filter['category'] != 'all')
        {
            $args['meta_query'][] = [
                'key'   => 'competition_type',
                'value' => $filter['category'],
            ];
        }

        if (!empty($filter['gender'])) {
            $args['tax_query'][] = [
                'taxonomy' => 'gender', // نام taxonomy که term ها در آن هستند
                'field'    => 'id',              // یا 'term_id' اگر id داری
                'terms'    => $filter['gender'],     // می‌تونه آرایه یا یک مقدار باشه
                'operator' => 'IN',                // یا 'AND' بسته به نیاز
            ];
        }

        if (!empty($filter['competition_type'])) {
            $args['tax_query'][] = [
                'taxonomy' => 'competition_type', // نام taxonomy که term ها در آن هستند
                'field'    => 'id',              // یا 'term_id' اگر id داری
                'terms'    => $filter['competition_type'],     // می‌تونه آرایه یا یک مقدار باشه
                'operator' => 'IN',                // یا 'AND' بسته به نیاز
            ];
        }

        $query = new \WP_Query($args);
        $post_ids = $query->posts;

        $typePriority = static function ($postId): int {
            $type = (string) get_post_meta((int) $postId, 'knockout_table_type', true);

            return match ($type) {
                'Knockout' => 0,
                'doubleElimination', 'doubleEliminationGroup' => 1,
                'league', 'leagueTeam' => 2,
                default => 3,
            };
        };

        usort($post_ids, static function ($left, $right) use ($typePriority): int {
            $priorityDifference = $typePriority($left) <=> $typePriority($right);
            return $priorityDifference !== 0
                ? $priorityDifference
                : ((int) $right <=> (int) $left);
        });

        $totalItems = count($post_ids);
        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        $page = min(max(1, $page), $totalPages);
        $post_ids = array_slice($post_ids, ($page - 1) * $perPage, $perPage);

        $data = [];

        foreach ($post_ids as $post_id) {

            $thumbnail_url = '';

            if (has_post_thumbnail($post_id)) {
                $thumb_id    = get_post_thumbnail_id($post_id);
                $thumb_array = wp_get_attachment_image_src($thumb_id, $imageSize);

                if ($thumb_array && is_array($thumb_array)) {
                    $thumbnail_url = $thumb_array[0];
                }
            }

            $data[] = (object)[
                'ID'        => $post_id,
                'title'     => get_the_title($post_id),
                'thumbnail' => $thumbnail_url,
                'status'    => get_post_meta($post_id,'mo_match_status')[0] ?? '',
            ];
        }


        return [
            'data' => $data,
            'pagination' => [
                'current_page' => $page,
                'total_pages'  => $totalPages,
                'per_page'     => $perPage,
            ]
        ];
    }
}
