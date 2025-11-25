<?php

namespace App\inc;

use App\inc\Repository\OptionRepository;
use App\model\gatways\sms_gatways\sms_gatway;

class SMS
{
    public function sendSMS(array $info,$templateID = 1)
    {
        $textarray = [];
        $user_mobile = '';
        if (isset($info['player']))
        {
            $user_id = get_post_meta((int) $info['player']['value'], 'user_id', true);
            $user    = get_user_by('ID', $user_id);
            $user_mobile = get_user_meta($user_id, 'user_mobile', true);
            $name = $user->display_name;
            $textarray[$info['player']['order']] = $name;
        }
        if (isset($info['match_id']))
        {
            $post = get_post($info['match_id']['value']);
            if ($post && $post->post_type === 'mo_match') $textarray[$info['match_id']['order']] = $post->post_title;
        }
        if (isset($info['time']))
        {
            $textarray[$info['time']['order']] = jdate('Y/m/d H:i:s',$info['time']['value']);
        }


        $cls = new sms_gatway();

        $data = [
            'mobile' => $user_mobile,
            'pattern' => $templateID, // templateId ملی پیامک
            'textarray' => $textarray
        ];
        $cls->send_sms_auto($data);
    }
}