<?php

namespace App\controller;

use App\model\mo_automatic_match_time;

class automatic_match_time_client
{
    public function getGameScheduleById($game_id , $match_id)
    {
        $schedule = null;
        $post = get_post($game_id);
        if ($post && $post->post_type === 'mo_game') {
            // پست وجود داره و از نوع mo_game هست
            $gameInfo = $this->get_game_details($game_id);
            $model = new mo_automatic_match_time();
            $results = $model->getAll($match_id, [
                'round_number' => $gameInfo['round_number'],
                'game_type'   => $gameInfo['table_type'],
                'player_1_position' => $gameInfo['position_1'],
                'player_2_position' => $gameInfo['position_2']
            ]);
            $schedule = $results[0] ?? null;
        }

        return $schedule;
    }

    function get_game_details($id) {
        return [
            'round_number' => get_post_meta($id, 'round_number', true),
            'position_1'   => get_post_meta($id, 'position_1', true),
            'position_2'   => get_post_meta($id, 'position_2', true),
            'table_type'   => get_post_meta($id, 'table_type', true),
        ];
    }
}