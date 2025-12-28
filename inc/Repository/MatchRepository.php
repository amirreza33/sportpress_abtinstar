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
            'posts_per_page' => $perPage,
            'paged'          => $page,
            'post_status'    => 'publish',
            'fields'         => 'ids',
            'meta_query'     => [
                [
                    'key'   => $this->statusKey,
                    'value' => $this->match_model->get_match_afther_table_created_status_array(),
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
//        var_dump($post_ids);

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
                'status'    => get_post_meta($post_id,'mo_match_status')[0] ?? ''
            ];
        }


        return [
            'data' => $data,
            'pagination' => [
                'current_page' => $page,
                'total_pages'  => (int) $query->max_num_pages,
                'per_page'     => $perPage,
            ]
        ];
    }
}
