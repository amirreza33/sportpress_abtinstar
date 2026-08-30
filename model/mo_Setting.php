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

    public static $pusher = [
        'cluster'      => 'cluster',
        'useTLS'       => 'useTLS',
        'auth_key'     => 'auth_key',
        'secret'       => 'secret',
        'app_id'       => 'app_id'
    ];

    public static $footerLogo = [
        'title' => 'نام برند یا عنوان سایت',
        'description' => 'توضیح مختصری درباره حوزه فعالیت'
    ];

    public static $homepage_sections = [
        [
        'key'   => 'featured_news',
        'title' => '📰 بخش خبرهای ویژه',
        ],
        [
        'key'   => 'upcoming_games',
        'title' => '🎮 بخش بازی‌های پیش‌رو',
        ],
        [
        'key'   => 'important_news',
        'title' => '📌 بخش خبرهای مهم',
        ],
        [
        'key'   => 'shop_section',
        'title' => '🛒 بخش فروشگاه',
        ],
        [
        'key'   => 'videos',
        'title' => '🎬 بخش ویدیوها',
        ],
        [
        'key'   => 'player_comparison',
        'title' => '⚖️ بخش مقایسه بازیکنان',
        ],
        [
        'key'   => 'player_ranking',
        'title' => '🏆 بخش رتبه‌بندی بازیکنان',
        ],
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

    public static function getPusher()
    {
        $result = [];
        foreach (self::$pusher as $slug => $item) $result[$slug] = self::get($slug);

        return $result;
    }

    public static function existPusher($pusherSetting)
    {

        $isAllValid = true;

// شروع حلقه برای چک کردن تک تک کلیدهای مورد نیاز
        foreach (self::$pusher as $key => $value) {

            // 1. چک کردن اینکه آیا کلید وجود دارد و خالی نیست
            if (!isset($pusherSetting[$key]) || empty($pusherSetting[$key])) {
                $isAllValid = false;
                break; // اگر یکی پیدا نشد، دیگر نیازی به چک کردن بقیه نیست
            }

            if ($key === 'useTLS') {
                // اگر مقدار useTLS برابر false یا رشته '0' بود، آن را نامعتبر در نظر می‌گیریم
                if ($pusherSetting[$key] === false || $pusherSetting[$key] === '0' || $pusherSetting[$key] === 0) {
                    $isAllValid = false;
                    break;
                }
            }
        }

        return $isAllValid;
    }
    public static function get($input)
    {
        return get_option($input);
    }
}