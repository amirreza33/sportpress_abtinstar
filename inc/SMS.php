<?php

namespace App\inc;

use App\inc\Repository\OptionRepository;
use App\model\gatways\sms_gatways\sms_gatway;

class SMS
{
    public function sendSMS($post_id,$match,$templateID = 1)
    {
        $user_id = get_post_meta($post_id, 'user_id', true);
        $user = get_user_by('ID', $user_id);
        $user_mobile = get_user_meta($user_id, 'user_mobile', true);
        $name = $user->display_name;


        $cls = new sms_gatway();

        $data = [
            'mobile' => $user_mobile,
            'pattern' => $templateID, // templateId ملی پیامک
            'textarray' => [$name,$match]
        ];
        $cls->send_sms_auto($data);
    }
}