<?php

namespace App\controller;

use AsInc\Helper;

class rankingController
{
    public function ranking()
    {
        $ranked_users = get_users(array(
            'meta_key' => 'mo_ranking',
            'orderby'  => 'meta_value',
            'order'    => 'ASC',
            'fields'   => array('ID', 'display_name')
        ));

        $page_id                              = get_option('as_player_single_page_id');
        $player_single_page_url              = get_permalink($page_id);

        // ساختن آرایه رنکینگ‌ها
        $saved_rankings = array();
        foreach ($ranked_users as $user) {
            $rank = get_user_meta($user->ID, 'mo_ranking', true);
            $saved_rankings[$rank]['id'] = $user->ID;
            $saved_rankings[$rank]['display_name'] = $user->display_name;
            $avatar = get_user_meta($user->ID, 'avatar_url', true);
            $saved_rankings[$rank]['avatar'] = !empty($avatar) ? $avatar : Helper::getAvatar('default_avatar_attachment_id');
            $player_single_page_url              = add_query_arg('player_id', $user->ID, $player_single_page_url);
            $saved_rankings[$rank]['page_url']       = $player_single_page_url;
        }
        return $saved_rankings;
    }
}