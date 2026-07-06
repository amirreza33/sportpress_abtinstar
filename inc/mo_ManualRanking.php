<?php

namespace App\inc;

use AsInc\Helper;

class mo_ManualRanking
{
    public function get($gender,$sport,$count)
    {
        $page_id                              = get_option('as_player_single_page_id');
        $player_single_page_url              = get_permalink($page_id);

        // کلید متا که در هنگام ذخیره استفاده کردیم
        $meta_key = "mo_ranking_{$sport}_{$gender}";
        // پیدا کردن تمام کاربرانی که برای این ورزش و جنسیت رنک دارند
        $meta_query = [
            [
                'key'     => $meta_key,
                'compare' => 'EXISTS',
            ],
        ];
        $users_with_rank = get_users([
            'meta_query' => $meta_query,
            'fields'     => ['ID','display_name'],
            'number'     => $count,
            'order'      => 'DESC',
        ]);

            // ساختار ردیف‌ها برای این دسته
        $saved_rankings = [];

        foreach ($users_with_rank as $user) {
            $avatar = get_user_meta($user->ID, 'avatar_url', true);
            $item['avatar_url'] = !empty($avatar) ? $avatar : Helper::getAvatar('default_avatar_attachment_id');
            $player_single_page_url              = add_query_arg('player_id', $user->ID, $player_single_page_url);
            $item['page_url']       = $player_single_page_url;
            $item['name'] = $user->display_name;
            $rank = (int) get_user_meta($user->ID, $meta_key, true);
            $item['id'] = $user->ID;
            if ($rank > 0) {
                $saved_rankings[$rank][] = $item;
            }
        }
        return $saved_rankings;
    }

    public function getAll($gender,$count)
    {
        $result = [];
        $sports = ['hiball','eightBall','sportSnooker'];
        foreach ($sports as $sport)
        {
            $result[$sport] = $this->get($gender,$sport,$count);
        }

        return $result;
    }
}