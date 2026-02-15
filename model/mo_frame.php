<?php

namespace App\model;

class mo_frame
{
    public function getFramesByMeta(array $metaQuery): array
    {
        $args = [
            'post_type' => 'mo_frame',
            'posts_per_page' => -1,
            'meta_query' => $metaQuery,
            'orderby' => 'meta_value_num',
            'meta_key' => 'frame_number',
            'order' => 'ASC',
        ];

        $query = new \WP_Query($args);
        $existing_frames = [];

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $frame_id = get_the_ID();
                $frame_number = (int) get_post_meta($frame_id, 'frame_number', true);
                $frame_status = get_post_meta($frame_id, 'mo_frame_status', true) ?: 'pending';

                $existing_frames[$frame_number] = [
                    'ID' => $frame_id,
                    'frame_number' => $frame_number,
                    'mo_frame_status' => $frame_status,
                ];
            }
            wp_reset_postdata();
        }
        return $existing_frames;
    }

    /**
     * ایجاد یک فریم جدید برای یک بازی
     */
    public function createFrame(int $gameId, int $frameNumber, string $status = 'pending'): int|false
    {
        $post_id = wp_insert_post([
            'post_title'          => "فریم شماره $frameNumber بازی شماره {$gameId}",
            'post_type'           => 'mo_frame',
            'post_status'         => 'publish',
            'meta_input'          => [
                'game_id'         => $gameId,
                'frame_number'    => $frameNumber,
                'mo_frame_status' => $status,
            ],
        ]);
        return $post_id;
    }
}