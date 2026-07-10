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

    public static $contactUs = [
        'office_phone' => 'شماره تلفن محل کار',
        'mobile'       => 'شماره همراه',
    ];

    public static $footerLogo = [
        'title' => 'نام برند یا عنوان سایت',
        'description' => 'توضیح مختصری درباره حوزه فعالیت'
    ];

    public static function getSocial()
    {
        $result = [];
        foreach (self::$social as $slug => $item) $result[$slug] = self::get($slug);

        return $result;
    }

    public static function getFooterLogo()
    {
        $result = [];
        foreach (self::$footerLogo as $slug => $item) $result[$slug] = self::get($slug);

        return $result;
    }

    public static function getContactUs()
    {
        $result = [];
        foreach (self::$contactUs as $slug => $item) $result[$slug] = self::get($slug);

        return $result;
    }

    public static function get($input)
    {
        return get_option($input);
    }
}