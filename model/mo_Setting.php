<?php

namespace App\model;

class mo_Setting
{
    public static $social = [
        'whatsapp_link' => 'وات ساپ',
        'telegram_link' => 'تلگرام',
        'bale_link' => 'بله',
        'instagram_link' => 'اینستاگرام'
    ];

    public static function getSocial()
    {
        $result = [];
        foreach (self::$social as $slug => $item) $result[$slug] = self::get($slug);

        return $result;
    }

    public static function get($input)
    {
        return get_option($input);
    }
}