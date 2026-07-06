<?php

namespace App\controller;

use App\inc\Component;
use App\inc\mo_ManualRanking;
use App\inc\mo_Rankings;

class rankingController
{
    public function manual_ranking($sport,$count,$gender)
    {
        $class = new mo_ManualRanking();
        $saved_rankings = $class->get($gender,$sport,$count);
        return $saved_rankings;
    }

    public function get_manual_ranking_all($gender, $count)
    {
        $genderFa = ($gender === 'female') ? 'بانوان' : 'آقایان';

        $competition_type = [
            'sportSnooker'  => 'اسنوکر',
            'sportFoosball' => 'فوتبال دستی',
            'hiball'        => 'هیبال',
            'pocket'        => 'پاکت',
            'eightBall'     => 'ایت بال'
        ];

        $component = new Component();
        $sports = ['hiball', 'eightBall', 'sportSnooker'];

        $html_parts = []; // استفاده از آرایه برای جمع‌آوری HTML

        foreach ($sports as $sport) {
            // اگر اسپورت در لیست تعریف نشده بود، رد شو
            if (!isset($competition_type[$sport])) {
                continue;
            }

            $sportFa = $competition_type[$sport];
            $title = "رتبه‌بندی {$sportFa} فدراسیون مخصوص {$genderFa}";

            // تولید ID
            $id = ($gender === 'female')
                ? "tab-content-2_manual_{$sport}_{$gender}"
                : "tab-content-1_manual_{$sport}_{$gender}";

            // دریافت داده‌ها (تغییر نام متغیر برای جلوگیری از تداخل)
            $sportData = $this->manual_ranking($sport, $count, $gender);

            // اضافه کردن HTML به آرایه
            $html_parts[] = $component->render_player_ranking_card($sportData, $title, $id);
        }

        // ترکیب نهایی
        return implode('', $html_parts);
    }

    public function ranking_db($competition_type,$count,$gender)
    {
        global $wpdb;
        $class = new mo_Rankings($wpdb);
        return $class->get_rankings(0,$competition_type,$count,$gender);
    }

    public function ranking_db_all($count,$gender)
    {
        $genderFa = ($gender === 'female') ? 'خانم' : 'اقا';

        $competition_type = [
            'sportSnooker'  => 'اسنوکر',
            'sportFoosball' => 'فوتبال دستی',
            'sportHibal'        => 'هیبال',
            'pocket'        => 'پاکت',
            'eightBall'     => 'ایت بال'
        ];

        $component = new Component();
        $sports = ['sportHibal', 'pocket', 'sportSnooker'];

        $html_parts = []; // استفاده از آرایه برای جمع‌آوری HTML

        foreach ($sports as $sport) {
            // اگر اسپورت در لیست تعریف نشده بود، رد شو
            if (!isset($competition_type[$sport])) {
                continue;
            }

            $sportFa = $competition_type[$sport];
            $title = "رتبه‌بندی {$sportFa}  مخصوص {$genderFa}";

            // تولید ID
            $id = ($gender === 'female')
                ? "tab-content-2_{$sport}_{$gender}"
                : "tab-content-1_{$sport}_{$gender}";

            // دریافت داده‌ها (تغییر نام متغیر برای جلوگیری از تداخل)
            $sportData = $this->ranking_db($sport, $count, $genderFa);

            // اضافه کردن HTML به آرایه
            $html_parts[] = $component->render_player_ranking_card($sportData, $title, $id);
        }

        // ترکیب نهایی
        return implode('', $html_parts);
    }
}