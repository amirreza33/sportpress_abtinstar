<?php

namespace App\controller;

use App\inc\mo_ManualRanking;
use App\inc\mo_Rankings;
use AsInc\Helper;

class rankingController
{
    public function manual_ranking($sport,$count,$gender)
    {
        $class = new mo_ManualRanking();
        $saved_rankings = $class->get($gender,$sport,$count);

//        $page_id                              = get_option('as_player_single_page_id');
//        $player_single_page_url              = get_permalink($page_id);

        // ساختن آرایه رنکینگ‌ها
//        $saved_rankings = array();
//        foreach ($ranked_users as $user) {
//            $item = [];
//            $rank = get_user_meta($user->ID, 'mo_ranking', true);
//            $item['id'] = $user->ID;
//            $item['name'] = $user->display_name;
//            $avatar = get_user_meta($user->ID, 'avatar_url', true);
//            $item['avatar_url'] = !empty($avatar) ? $avatar : Helper::getAvatar('default_avatar_attachment_id');
//            $player_single_page_url              = add_query_arg('player_id', $user->ID, $player_single_page_url);
//            $item['page_url']       = $player_single_page_url;
//            $saved_rankings[$rank][] = $item;
//        }
        return $saved_rankings;
    }

    public function ranking_db($competition_type,$count,$gender)
    {
        global $wpdb;
        $class = new mo_Rankings($wpdb);
        return $class->get_rankings(0,$competition_type,$count,$gender);
    }
}